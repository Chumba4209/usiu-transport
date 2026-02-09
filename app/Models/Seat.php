<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Seat Model
 * Individual seats for each schedule
 */
class Seat extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'schedule_id',
        'seat_number',
        'is_booked',
        'booked_by_user_id',
        'booking_id',
    ];

    /**
     * Attribute casting
     */
    protected $casts = [
        'is_booked' => 'boolean',
    ];

    /**
     * Relationship: Seat belongs to schedule
     */
    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    /**
     * Relationship: Seat booked by user
     */
    public function bookedBy()
    {
        return $this->belongsTo(User::class, 'booked_by_user_id');
    }

    /**
     * Relationship: Seat linked to booking
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Scope: Only available seats
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_booked', false);
    }

    /**
     * Scope: Only booked seats
     */
    public function scopeBooked($query)
    {
        return $query->where('is_booked', true);
    }
}
