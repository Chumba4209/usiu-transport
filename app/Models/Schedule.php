<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Schedule Model
 * Represents trip schedules
 */
class Schedule extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'vehicle_id',
        'trip_date',
        'departure_time',
        'trip_type',
        'route_location',
        'available_seats',
        'status',
    ];

    /**
     * Attribute casting
     */
    protected $casts = [
        'trip_date' => 'date',
        'departure_time' => 'datetime:H:i:s',
        'available_seats' => 'integer',
    ];

    /**
     * Relationship: Schedule belongs to vehicle
     */
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Relationship: Schedule has many seats
     */
    public function seats()
    {
        return $this->hasMany(Seat::class);
    }

    /**
     * Relationship: Schedule has many bookings
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Scope: Filter by trip type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('trip_type', $type);
    }

    /**
     * Scope: Filter by date
     */
    public function scopeForDate($query, $date)
    {
        return $query->where('trip_date', $date);
    }

    /**
     * Scope: Only scheduled trips
     */
    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    /**
     * Check if schedule has available seats
     */
    public function hasAvailableSeats(): bool
    {
        return $this->available_seats > 0;
    }
}
