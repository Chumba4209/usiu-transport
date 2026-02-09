<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Create Seats Table
 * Individual seat records for each schedule
 * Pre-populated when schedule is created
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seats', function (Blueprint $table) {
            $table->id();
            
            // Foreign key to schedules
            $table->foreignId('schedule_id')
                  ->constrained('schedules')
                  ->onDelete('cascade'); // Delete seats if schedule deleted
            
            // Seat identification
            $table->string('seat_number', 10); // e.g., "1", "2", "A1", "B2"
            
            // Booking status
            $table->boolean('is_booked')->default(false);
            
            // Track who booked (nullable until booked)
            $table->foreignId('booked_by_user_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null'); // Keep seat record if user deleted
            
            //Link to booking record  (may need to comment this out if we want to create seats before bookings)
            // $table->foreignId('booking_id')
            //       ->nullable()
            //       ->constrained('bookings')
            //       ->onDelete('set null');
            
            // Timestamps
            $table->timestamps();
            
            // CRITICAL: Prevent duplicate seat numbers for same schedule
            // This is the main defense against double-booking
            $table->unique(['schedule_id', 'seat_number']);
            
            // Index for fast availability checks
            $table->index('is_booked');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};
