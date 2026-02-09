<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Create Vehicles Table
 * Stores transport vehicle information
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            
            // Vehicle details
            $table->string('vehicle_number', 50)->unique(); // e.g., KBZ 123A
            $table->unsignedInteger('total_seats'); // Total capacity
            $table->string('vehicle_type', 50); // Bus, Van, Minibus
            $table->boolean('is_active')->default(true); // Operational status
            
            // Timestamps
            $table->timestamps();
            
            // Index for filtering active vehicles
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
