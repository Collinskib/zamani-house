<?php

namespace App\Http\Controllers;

use App\Models\BookingInquiry;
use Carbon\CarbonImmutable;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BookingInquiryController extends Controller
{
    public function availability(Request $request): JsonResponse
    {
        $validated = $request->validate($this->stayRules());
        $rooms = $this->availableRooms($validated);

        return response()->json([
            'nights' => $this->nights($validated['check_in'], $validated['check_out']),
            'rate_type' => $validated['rate_type'],
            'rooms' => $rooms,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->merge([
            'guest_email' => strtolower(trim((string) $request->input('guest_email'))),
            'guest_phone' => $this->normalizedPhone($request->input('guest_phone')),
            'guest_name' => trim((string) $request->input('guest_name')),
            'special_requests' => trim((string) $request->input('special_requests')) ?: null,
        ]);

        $validated = $request->validate([
            ...$this->stayRules(),
            'idempotency_key' => ['required', 'uuid'],
            'room_type' => ['required', Rule::in(array_keys(config('zamani.rooms')))],
            'guest_name' => ['required', 'string', 'min:2', 'max:120'],
            'guest_email' => ['required', 'email:rfc', 'max:160'],
            'guest_phone' => ['nullable', 'string', 'min:7', 'max:20', 'regex:/^\+?[0-9]+$/'],
            'special_requests' => ['nullable', 'string', 'max:1000'],
        ]);

        $room = config("zamani.rooms.{$validated['room_type']}");
        $totalAmount = $this->priceForRoom($room, $validated['rate_type']) * $this->nights($validated['check_in'], $validated['check_out']) * $validated['rooms'];

        $attributes = [
            'reference' => $this->newReference(),
            'room_type' => $validated['room_type'],
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'rooms' => $validated['rooms'],
            'adults' => $validated['adults'],
            'children' => $validated['children'] ?? 0,
            'rate_type' => $validated['rate_type'],
            'total_amount' => $totalAmount,
            'currency' => 'KES',
            'guest_name' => $validated['guest_name'],
            'guest_email' => $validated['guest_email'],
            'guest_phone' => $validated['guest_phone'] ?? null,
            'special_requests' => $validated['special_requests'] ?? null,
        ];

        try {
            $inquiry = BookingInquiry::firstOrCreate(
                ['idempotency_key' => $validated['idempotency_key']],
                $attributes,
            );
        } catch (UniqueConstraintViolationException) {
            $inquiry = BookingInquiry::where('idempotency_key', $validated['idempotency_key'])->firstOrFail();
        }

        return response()->json([
            'reference' => $inquiry->reference,
            'room_name' => $room['name'],
            'total_amount' => $inquiry->total_amount,
            'currency' => $inquiry->currency,
            'duplicate' => ! $inquiry->wasRecentlyCreated,
        ], $inquiry->wasRecentlyCreated ? 201 : 200);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function stayRules(): array
    {
        return [
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'rooms' => ['required', 'integer', 'min:1', 'max:5'],
            'adults' => ['required', 'integer', 'min:1', 'max:8'],
            'children' => ['nullable', 'integer', 'min:0', 'max:6'],
            'rate_type' => ['required', Rule::in(['resident', 'international'])],
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<int, array<string, mixed>>
     */
    private function availableRooms(array $validated): array
    {
        $nights = $this->nights($validated['check_in'], $validated['check_out']);
        $guestCount = (int) $validated['adults'] + (int) ($validated['children'] ?? 0);

        return collect(config('zamani.rooms'))->map(function (array $room, string $slug) use ($validated, $nights, $guestCount): array {
            $capacity = $room['sleeps'] * (int) $validated['rooms'];
            $nightlyRate = $this->priceForRoom($room, $validated['rate_type']);

            return [
                'slug' => $slug,
                'name' => $room['name'],
                'size' => $room['size'],
                'sleeps' => $room['sleeps'],
                'bed' => $room['bed'],
                'view' => $room['view'],
                'image' => asset('media/'.$room['image']),
                'available' => $guestCount <= $capacity,
                'availability_note' => $guestCount <= $capacity ? 'Available for these dates' : 'Needs more rooms for this party',
                'nightly_rate' => $nightlyRate,
                'total' => $nightlyRate * $nights * (int) $validated['rooms'],
                'currency' => 'KES',
            ];
        })->values()->all();
    }

    /**
     * @param  array<string, mixed>  $room
     */
    private function priceForRoom(array $room, string $rateType): int
    {
        return $rateType === 'resident' ? $room['resident_rate_per_night'] : $room['rate_per_night'];
    }

    private function nights(string $checkIn, string $checkOut): int
    {
        return max(1, CarbonImmutable::parse($checkIn)->diffInDays(CarbonImmutable::parse($checkOut)));
    }

    private function normalizedPhone(mixed $phone): ?string
    {
        if (! is_string($phone) || trim($phone) === '') {
            return null;
        }

        return preg_replace('/[\s().-]+/', '', trim($phone));
    }

    private function newReference(): string
    {
        do {
            $reference = 'ZH-'.strtoupper(Str::random(8));
        } while (BookingInquiry::where('reference', $reference)->exists());

        return $reference;
    }
}
