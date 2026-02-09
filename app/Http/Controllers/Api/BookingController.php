<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Seat;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

/**
 * Booking Controller
 * Handles booking creation with concurrency protection
 */
class BookingController extends Controller
{
    /**
     * Create new booking (with seat locking)
     * POST /api/bookings
     */
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'seat_id' => 'required|exists:seats,id',
            'pickup_location' => 'nullable|string|max:255',
            'destination' => 'nullable|string|max:255',
        ]);

        $user = $request->user();

        // Prevent admin from making bookings
        if ($user->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Admins cannot create bookings',
            ], 403);
        }

        try {
            // DATABASE TRANSACTION WITH ROW LOCKING
            // This prevents two users from booking the same seat simultaneously
            $booking = DB::transaction(function () use ($validated, $user) {
                
                // CRITICAL: Lock the seat row for this transaction
                // Other concurrent transactions will wait here until this completes
                $seat = Seat::where('id', $validated['seat_id'])
                           ->where('schedule_id', $validated['schedule_id'])
                           ->lockForUpdate() // Pessimistic lock
                           ->first();

                // Verify seat exists
                if (!$seat) {
                    throw new Exception('SEAT_NOT_FOUND');
                }

                // Check if seat is already booked
                if ($seat->is_booked) {
                    throw new Exception('SEAT_ALREADY_BOOKED');
                }

                // Get schedule and check availability
                $schedule = Schedule::lockForUpdate()->find($validated['schedule_id']);
                
                if ($schedule->available_seats <= 0) {
                    throw new Exception('SCHEDULE_FULL');
                }

                // Create booking record
                $booking = Booking::create([
                    'user_id' => $user->id,
                    'schedule_id' => $validated['schedule_id'],
                    'seat_id' => $seat->id,
                    'pickup_location' => $validated['pickup_location'] ?? null,
                    'destination' => $validated['destination'] ?? null,
                    'status' => 'pending',
                ]);

                // Update seat as booked
                $seat->update([
                    'is_booked' => true,
                    'booked_by_user_id' => $user->id,
                   // 'booking_id' => $booking->id,
                ]);

                // Decrement available seats
                $schedule->decrement('available_seats');

                return $booking;
            });

            // Load relationships for response
            $booking->load(['user', 'schedule.vehicle', 'seat']);

            return response()->json([
                'success' => true,
                'message' => 'Booking created successfully. Awaiting admin approval.',
                'data' => [
                    'id' => $booking->id,
                    'user' => [
                        'id' => $booking->user->id,
                        'full_name' => $booking->user->full_name,
                        'email' => $booking->user->email,
                    ],
                    'schedule' => [
                        'trip_date' => $booking->schedule->trip_date->format('Y-m-d'),
                        'departure_time' => $booking->schedule->departure_time->format('H:i:s'),
                        'route_location' => $booking->schedule->route_location,
                    ],
                    'seat_number' => $booking->seat->seat_number,
                    'pickup_location' => $booking->pickup_location,
                    'destination' => $booking->destination,
                    'status' => $booking->status,
                    'created_at' => $booking->created_at->toDateTimeString(),
                ],
            ], 201);

        } catch (Exception $e) {
            // Handle specific errors
            if ($e->getMessage() === 'SEAT_ALREADY_BOOKED') {
                return response()->json([
                    'success' => false,
                    'message' => 'This seat has already been booked by another user',
                    'error' => 'SEAT_ALREADY_BOOKED',
                ], 409);
            }

            if ($e->getMessage() === 'SCHEDULE_FULL') {
                return response()->json([
                    'success' => false,
                    'message' => 'No available seats on this schedule',
                    'error' => 'SCHEDULE_FULL',
                ], 409);
            }

            if ($e->getMessage() === 'SEAT_NOT_FOUND') {
                return response()->json([
                    'success' => false,
                    'message' => 'Seat not found',
                    'error' => 'SEAT_NOT_FOUND',
                ], 404);
            }

            // Generic error
            return response()->json([
                'success' => false,
                'message' => 'Failed to create booking',
                'error' => 'BOOKING_FAILED',
            ], 500);
        }
    }

    /**
     * Get user's own bookings
     * GET /api/bookings?status=pending
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Validate query parameters
        $validated = $request->validate([
            'status' => 'nullable|in:pending,approved,rejected,cancelled',
        ]);

        // Query user's bookings
        $query = Booking::with(['schedule.vehicle', 'seat'])
                       ->where('user_id', $user->id);

        // Filter by status if provided
        if (isset($validated['status'])) {
            $query->withStatus($validated['status']);
        }

        $bookings = $query->orderBy('created_at', 'desc')->get();

        // Format response
        $data = $bookings->map(function ($booking) {
            return [
                'id' => $booking->id,
                'schedule' => [
                    'trip_date' => $booking->schedule->trip_date->format('Y-m-d'),
                    'departure_time' => $booking->schedule->departure_time->format('H:i:s'),
                    'trip_type' => $booking->schedule->trip_type,
                    'route_location' => $booking->schedule->route_location,
                    'vehicle_number' => $booking->schedule->vehicle->vehicle_number,
                ],
                'seat_number' => $booking->seat->seat_number,
                'pickup_location' => $booking->pickup_location,
                'destination' => $booking->destination,
                'status' => $booking->status,
                'rejection_reason' => $booking->rejection_reason,
                'approved_at' => $booking->approved_at?->toDateTimeString(),
                'created_at' => $booking->created_at->toDateTimeString(),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * Get single booking details
     * GET /api/bookings/{id}
     */
    public function show(Request $request, Booking $booking)
    {
        $user = $request->user();

        // Students can only view their own bookings
        if ($user->isStudent() && $booking->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        // Load relationships
        $booking->load(['user', 'schedule.vehicle', 'seat', 'approvedBy']);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $booking->id,
                'user' => [
                    'id' => $booking->user->id,
                    'student_id' => $booking->user->student_id,
                    'full_name' => $booking->user->full_name,
                    'email' => $booking->user->email,
                    'phone' => $booking->user->phone,
                ],
                'schedule' => [
                    'id' => $booking->schedule->id,
                    'trip_date' => $booking->schedule->trip_date->format('Y-m-d'),
                    'departure_time' => $booking->schedule->departure_time->format('H:i:s'),
                    'trip_type' => $booking->schedule->trip_type,
                    'route_location' => $booking->schedule->route_location,
                    'vehicle_number' => $booking->schedule->vehicle->vehicle_number,
                    'vehicle_type' => $booking->schedule->vehicle->vehicle_type,
                ],
                'seat_number' => $booking->seat->seat_number,
                'pickup_location' => $booking->pickup_location,
                'destination' => $booking->destination,
                'status' => $booking->status,
                'rejection_reason' => $booking->rejection_reason,
                'approved_by' => $booking->approvedBy ? [
                    'id' => $booking->approvedBy->id,
                    'full_name' => $booking->approvedBy->full_name,
                ] : null,
                'approved_at' => $booking->approved_at?->toDateTimeString(),
                'created_at' => $booking->created_at->toDateTimeString(),
            ],
        ]);
    }

    /**
     * Cancel own booking (only if pending)
     * DELETE /api/bookings/{id}
     */
    public function destroy(Request $request, Booking $booking)
    {
        $user = $request->user();

        // Only owner can cancel
        if ($booking->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        // Can only cancel pending bookings
        if (!$booking->isPending()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot cancel ' . $booking->status . ' booking',
            ], 400);
        }

        DB::transaction(function () use ($booking) {
            // Update booking status
            $booking->update(['status' => 'cancelled']);

            // Free up the seat
            $booking->seat->update([
                'is_booked' => false,
                'booked_by_user_id' => null,
                'booking_id' => null,
            ]);

            // Increment available seats
            $booking->schedule->increment('available_seats');
        });

        return response()->json([
            'success' => true,
            'message' => 'Booking cancelled successfully',
        ]);
    }
}
