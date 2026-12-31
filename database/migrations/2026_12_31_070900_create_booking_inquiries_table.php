<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('booking_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->unique();
            $table->string('idempotency_key')->unique();
            $table->string('room_type');
            $table->date('check_in');
            $table->date('check_out');
            $table->unsignedTinyInteger('rooms');
            $table->unsignedTinyInteger('adults');
            $table->unsignedTinyInteger('children')->default(0);
            $table->string('rate_type');
            $table->unsignedInteger('total_amount');
            $table->string('currency', 3)->default('KES');
            $table->string('guest_name');
            $table->string('guest_email');
            $table->string('guest_phone', 32)->nullable();
            $table->text('special_requests')->nullable();
            $table->timestamps();

            $table->index(['check_in', 'check_out']);
            $table->index('guest_email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_inquiries');
    }
};
