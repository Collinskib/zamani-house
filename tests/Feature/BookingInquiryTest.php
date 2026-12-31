<?php

namespace Tests\Feature;

use App\Models\BookingInquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingInquiryTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Zamani House')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY');
    }

    public function test_availability_returns_priced_rooms(): void
    {
        $response = $this->postJson(route('availability.check'), $this->stayPayload());

        $response->assertOk()
            ->assertJsonPath('nights', 2)
            ->assertJsonCount(3, 'rooms');
    }

    public function test_booking_inquiry_is_created_with_normalized_guest_details(): void
    {
        $response = $this->postJson(route('booking-inquiries.store'), [
            ...$this->stayPayload(),
            'idempotency_key' => '8f14e45f-e2f1-45f1-a001-9f1f8f7d0a11',
            'room_type' => 'deluxe-ocean-room',
            'guest_name' => '  Amina Yusuf  ',
            'guest_email' => '  AMINA@EXAMPLE.COM  ',
            'guest_phone' => '+254 (700) 123-456',
            'special_requests' => '  Upper floor if possible  ',
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('booking_inquiries', [
            'guest_name' => 'Amina Yusuf',
            'guest_email' => 'amina@example.com',
            'guest_phone' => '+254700123456',
            'special_requests' => 'Upper floor if possible',
        ]);
    }

    public function test_same_idempotency_key_does_not_create_duplicate_inquiries(): void
    {
        $payload = [
            ...$this->stayPayload(),
            'idempotency_key' => '8f14e45f-e2f1-45f1-a001-9f1f8f7d0a12',
            'room_type' => 'courtyard-suite',
            'guest_name' => 'Amina Yusuf',
            'guest_email' => 'amina@example.com',
            'guest_phone' => null,
        ];

        $first = $this->postJson(route('booking-inquiries.store'), $payload);
        $second = $this->postJson(route('booking-inquiries.store'), $payload);

        $first->assertCreated();
        $second->assertOk()->assertJsonPath('duplicate', true);
        $this->assertSame(1, BookingInquiry::count());
    }

    public function test_oversized_party_is_marked_unavailable_without_crashing(): void
    {
        $response = $this->postJson(route('availability.check'), [
            ...$this->stayPayload(),
            'adults' => 8,
            'children' => 6,
        ]);

        $response->assertOk();

        foreach ($response->json('rooms') as $room) {
            $this->assertFalse($room['available']);
            $this->assertSame('Needs more rooms for this party', $room['availability_note']);
        }
    }

    public function test_checkout_must_be_after_checkin(): void
    {
        $response = $this->postJson(route('availability.check'), [
            ...$this->stayPayload(),
            'check_out' => now()->addDay()->toDateString(),
        ]);

        $response->assertUnprocessable()->assertJsonValidationErrors('check_out');
    }

    /**
     * @return array<string, mixed>
     */
    private function stayPayload(): array
    {
        return [
            'check_in' => now()->addDays(7)->toDateString(),
            'check_out' => now()->addDays(9)->toDateString(),
            'rooms' => 1,
            'adults' => 2,
            'children' => 0,
            'rate_type' => 'resident',
        ];
    }
}
