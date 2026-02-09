<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Vehicle Model
 * Represents transport vehicles
 */
class Vehicle extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'vehicle_number',
        'total_seats',
        'vehicle_type',
        'is_active',
    ];

    /**
     * Attribute casting
     */
    protected $casts = [
        'is_active' => 'boolean',
        'total_seats' => 'integer',
    ];

    /**
     * Relationship: Vehicle has many schedules
     */
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    /**
     * Scope: Only active vehicles
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
