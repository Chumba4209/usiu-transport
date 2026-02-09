<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;

/**
 * Schedule Controller
 * Handles viewing available schedules and seat availability
 */
class ScheduleController extends Controller
{
    /**
     * Get available schedules (trip listings)
     * GET /api/schedules?trip_date=2024-03-15&trip_type=from_school
     */
    public function index(Request $request)
    {
        // Validate query parameters
        $validated = $request->validate([
            'trip_date' => 'required|date',
            'trip_type' => 'nullable|in:from_school,to_school',
            'status' => 'nullable|in:scheduled,completed,cancelled',
        ]);

        // Build query with filters
        $query = Schedule::with('vehicle') // Eager load vehicle data
                         ->forDate($validated['trip_date']);

        // Optional filters
        if (isset($validated['trip_type'])) {
            $query->ofType($validated['trip_type']);
        }

        if (isset($validated['status'])) {
            $query->where('status', $validated['status']);
        } else {
            $query->scheduled(); // Default to scheduled only
        }

        // Execute query
        $schedules = $query->orderBy('departure_time', 'asc')->get();

        // Format response
        $data = $schedules->map(function ($schedule) {
            return [
                'id' => $schedule->id,
                'vehicle' => [
                    'id' => $schedule->vehicle->id,
                    'vehicle_number' => $schedule->vehicle->vehicle_number,
                    'vehicle_type' => $schedule->vehicle->vehicle_type,
                    'total_seats' => $schedule->vehicle->total_seats,
                ],
                'trip_date' => $schedule->trip_date->format('Y-m-d'),
                'departure_time' => $schedule->departure_time->format('H:i:s'),
                'trip_type' => $schedule->trip_type,
                'route_location' => $schedule->route_location,
                'available_seats' => $schedule->available_seats,
                'status' => $schedule->status,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * Get seat availability for specific schedule
     * GET /api/schedules/{id}/seats
     */
    public function getSeats(Schedule $schedule)
    {
        // Eager load vehicle and seats
        $schedule->load(['vehicle', 'seats']);

        // Format seat data
        $seats = $schedule->seats->map(function ($seat) {
            return [
                'id' => $seat->id,
                'seat_number' => $seat->seat_number,
                'is_booked' => $seat->is_booked,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'schedule' => [
                    'id' => $schedule->id,
                    'trip_date' => $schedule->trip_date->format('Y-m-d'),
                    'departure_time' => $schedule->departure_time->format('H:i:s'),
                    'trip_type' => $schedule->trip_type,
                    'route_location' => $schedule->route_location,
                    'vehicle_number' => $schedule->vehicle->vehicle_number,
                    'total_seats' => $schedule->vehicle->total_seats,
                    'available_seats' => $schedule->available_seats,
                ],
                'seats' => $seats,
            ],
        ]);
    }
}
