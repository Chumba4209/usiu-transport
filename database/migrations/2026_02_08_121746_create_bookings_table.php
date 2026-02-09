<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Create Bookings Table
 * Stores all booking requests with approval workflow
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            
            // Foreign keys
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade'); // Delete bookings if user deleted
            
            $table->foreignId('schedule_id')
                  ->constrained('schedules')
                  ->onDelete('cascade'); // Delete bookings if schedule deleted
            
            $table->foreignId('seat_id')
                  ->constrained('seats')
                  ->onDelete('cascade'); // Delete bookings if seat deleted
            
            // Trip details (conditional based on trip_type)
            $table->string('pickup_location', 255)->nullable(); // For to_school trips
            $table->string('destination', 255)->nullable(); // For from_school trips
            
            // Booking status workflow
            $table->enum('status', ['pending', 'approved', 'rejected', 'cancelled'])
                  ->default('pending');
            
            // Rejection details
            $table->text('rejection_reason')->nullable(); // Admin's reason
            
            // Admin action tracking
            $table->foreignId('approved_by_admin_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null'); // Keep record if admin deleted
            
            $table->timestamp('approved_at')->nullable(); // When approved/rejected
            
            // Timestamps
            $table->timestamps();
            
            // Indexes for common queries
            $table->index('status'); // Admin filters by status
            $table->index(['user_id', 'status']); // User views own bookings
            $table->index('created_at'); // Sort by booking time
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
