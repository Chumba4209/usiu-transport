<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Create Schedules Table
 * Stores trip schedules with date, time, and route
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            
            // Foreign key to vehicles
            $table->foreignId('vehicle_id')
                  ->constrained('vehicles')
                  ->onDelete('cascade'); // Delete schedules if vehicle deleted
            
            // Trip timing
            $table->date('trip_date');
            $table->time('departure_time');
            
            // Trip direction and route
            $table->enum('trip_type', ['from_school', 'to_school']);
            $table->string('route_location', 255); // Pickup or destination
            
            // Availability tracking
            $table->unsignedInteger('available_seats'); // Decrements on booking
            
            // Trip status
            $table->enum('status', ['scheduled', 'completed', 'cancelled'])
                  ->default('scheduled');
            
            // Timestamps
            $table->timestamps();
            
            // CRITICAL: Prevent double-booking same vehicle at same time
            $table->unique(['vehicle_id', 'trip_date', 'departure_time']);
            
            // Indexes for common queries
            $table->index(['trip_date', 'departure_time']); // Search trips
            $table->index('status'); // Filter by status
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
