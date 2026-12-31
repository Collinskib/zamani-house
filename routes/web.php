<?php

use App\Http\Controllers\BookingInquiryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        'rooms' => config('zamani.rooms'),
    ]);
})->name('home');

Route::post('/availability', [BookingInquiryController::class, 'availability'])
    ->middleware('throttle:20,1')
    ->name('availability.check');

Route::post('/booking-inquiries', [BookingInquiryController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('booking-inquiries.store');
