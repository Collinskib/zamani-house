<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingInquiry extends Model
{
    protected $fillable = [
        'reference',
        'idempotency_key',
        'room_type',
        'check_in',
        'check_out',
        'rooms',
        'adults',
        'children',
        'rate_type',
        'total_amount',
        'currency',
        'guest_name',
        'guest_email',
        'guest_phone',
        'special_requests',
    ];

    protected function casts(): array
    {
        return [
            'check_in' => 'date',
            'check_out' => 'date',
            'rooms' => 'integer',
            'adults' => 'integer',
            'children' => 'integer',
            'total_amount' => 'integer',
        ];
    }
}
