<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\SendBookingApprovedEmail;
use App\Jobs\SendBookingRejectedEmail;
use App\Models\Booking;
use App\Models\Schedule;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Admin Controller
 * Handles admin-specific operations: approval, rejection, dashboard
 */
class AdminController extends Controller
{
    /**
     * Get all bookings (admin dashboard)
     * GET /api/admin/bookings?status=pending&trip_date=2024-03-15
     */
    public function getBookings(Request $request)
    {
        // Validate query parameters
        $validated = $request->validate([
            'status' => 'nullable|in:pending,approved,rejected,cancelled',
            'trip_date' => 'nullable|date',
            'schedule_id' => 'nullable|exists:schedules,id',
        ]);

        // Build query
        $query = Booking::with(['user', 'schedule.vehicle', 'seat']);

        // Apply filters
        if (isset($validated['status'])) {
            $query->withStatus($validated['status']);
        }

        if (isset($validated['trip_date'])) {
            $query->whereHas('schedule', function ($q) use ($validated) {
                $q->where('trip_date', $validated['trip_date']);
            });
        }

        if (isset($validated['schedule_id'])) {
            $query->where('schedule_id', $validated['schedule_id']);
        }

        $bookings = $query->orderBy('created_at', 'desc')->get();

        // Format response
        $data = $bookings->map(function ($booking) {
            return [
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
                ],
                'seat_number' => $booking->seat->seat_number,
                'pickup_location' => $booking->pickup_location,
                'status' => $booking->status,
                'created_at' => $booking->created_at->toDateTimeString(),
            ];
        });

        // Calculate statistics
        $meta = [
            'total' => $bookings->count(),
            'pending' => $bookings->where('status', 'pending')->count(),
            'approved' => $bookings->where('status', 'approved')->count(),
            'rejected' => $bookings->where('status', 'rejected')->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $data,
            'meta' => $meta,
        ]);
    }

    /**
     * Approve booking
     * PATCH /api/admin/bookings/{id}/approve
     */
    public function approveBooking(Request $request, Booking $booking)
    {
        $admin = $request->user();

        // Check if already approved
        if ($booking->isApproved()) {
            return response()->json([
                'success' => false,
                'message' => 'Booking already approved',
            ], 400);
        }

        // Check if rejected (can't approve after rejection)
        if ($booking->isRejected()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot approve rejected booking',
            ], 400);
        }

        // Update booking status
        $booking->update([
            'status' => 'approved',
            'approved_by_admin_id' => $admin->id,
            'approved_at' => now(),
        ]);

        // Load relationships for email
        $booking->load(['user', 'schedule.vehicle', 'seat']);

        // Dispatch email job to queue (non-blocking)
        SendBookingApprovedEmail::dispatch($booking);

        return response()->json([
            'success' => true,
            'message' => 'Booking approved successfully. Email sent to student.',
            'data' => [
                'id' => $booking->id,
                'status' => $booking->status,
                'approved_by' => [
                    'id' => $admin->id,
                    'full_name' => $admin->full_name,
                ],
                'approved_at' => $booking->approved_at->toDateTimeString(),
            ],
        ]);
    }

    /**
     * Reject booking
     * PATCH /api/admin/bookings/{id}/reject
     */
    public function rejectBooking(Request $request, Booking $booking)
    {
        $admin = $request->user();

        // Validate rejection reason
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        // Check if already rejected
        if ($booking->isRejected()) {
            return response()->json([
                'success' => false,
                'message' => 'Booking already rejected',
            ], 400);
        }

        // Check if approved (can't reject after approval)
        if ($booking->isApproved()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot reject approved booking',
            ], 400);
        }

        DB::transaction(function () use ($booking, $validated, $admin) {
            // Update booking status
            $booking->update([
                'status' => 'rejected',
                'rejection_reason' => $validated['rejection_reason'],
                'approved_by_admin_id' => $admin->id,
                'approved_at' => now(),
            ]);

            // Free up the seat
            $booking->seat->update([
                'is_booked' => false,
                'booked_by_user_id' => null,
                'booking_id' => null,
            ]);

            // Increment available seats
            $booking->schedule->increment('available_seats');
        });

        // Load relationships for email
        $booking->load(['user', 'schedule.vehicle', 'seat']);

        // Dispatch email job to queue (non-blocking)
        SendBookingRejectedEmail::dispatch($booking);

        return response()->json([
            'success' => true,
            'message' => 'Booking rejected. Email sent to student.',
            'data' => [
                'id' => $booking->id,
                'status' => $booking->status,
                'rejection_reason' => $booking->rejection_reason,
                'approved_by' => [
                    'id' => $admin->id,
                    'full_name' => $admin->full_name,
                ],
                'approved_at' => $booking->approved_at->toDateTimeString(),
            ],
        ]);
    }

    /**
     * Get dashboard statistics
     * GET /api/admin/dashboard/stats?trip_date=2024-03-15
     */
    public function getDashboardStats(Request $request)
    {
        $validated = $request->validate([
            'trip_date' => 'nullable|date',
        ]);

        $tripDate = $validated['trip_date'] ?? now()->format('Y-m-d');

        // Get booking statistics for the date
        $bookingsQuery = Booking::whereHas('schedule', function ($q) use ($tripDate) {
            $q->where('trip_date', $tripDate);
        });

        $totalBookings = $bookingsQuery->count();
        $pendingBookings = (clone $bookingsQuery)->pending()->count();
        $approvedBookings = (clone $bookingsQuery)->approved()->count();
        $rejectedBookings = (clone $bookingsQuery)->withStatus('rejected')->count();

        // Get schedule details with seat utilization
        $schedules = Schedule::with(['vehicle', 'bookings' => function ($q) {
            $q->whereIn('status', ['pending', 'approved']);
        }])
        ->forDate($tripDate)
        ->scheduled()
        ->get()
        ->map(function ($schedule) {
            return [
                'schedule_id' => $schedule->id,
                'vehicle_number' => $schedule->vehicle->vehicle_number,
                'departure_time' => $schedule->departure_time->format('H:i:s'),
                'route_location' => $schedule->route_location,
                'total_seats' => $schedule->vehicle->total_seats,
                'booked_seats' => $schedule->vehicle->total_seats - $schedule->available_seats,
                'available_seats' => $schedule->available_seats,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'trip_date' => $tripDate,
                'total_bookings' => $totalBookings,
                'pending_bookings' => $pendingBookings,
                'approved_bookings' => $approvedBookings,
                'rejected_bookings' => $rejectedBookings,
                'schedules' => $schedules,
            ],
        ]);
    }

    /**
     * Get seat allocation for specific schedule
     * GET /api/admin/schedules/{id}/seat-allocation
     */
    public function getSeatAllocation(Schedule $schedule)
    {
        // Load relationships
        $schedule->load(['vehicle', 'seats.booking.user']);

        // Format seat allocation
        $seatAllocation = $schedule->seats->map(function ($seat) {
            $data = [
                'seat_number' => $seat->seat_number,
                'is_booked' => $seat->is_booked,
                'booking' => null,
            ];

            if ($seat->is_booked && $seat->booking) {
                $data['booking'] = [
                    'id' => $seat->booking->id,
                    'student_name' => $seat->booking->user->full_name,
                    'student_id' => $seat->booking->user->student_id,
                    'pickup_location' => $seat->booking->pickup_location,
                    'destination' => $seat->booking->destination,
                    'status' => $seat->booking->status,
                ];
            }

            return $data;
        });

        return response()->json([
            'success' => true,
            'data' => [
                'schedule' => [
                    'id' => $schedule->id,
                    'vehicle_number' => $schedule->vehicle->vehicle_number,
                    'trip_date' => $schedule->trip_date->format('Y-m-d'),
                    'departure_time' => $schedule->departure_time->format('H:i:s'),
                    'route_location' => $schedule->route_location,
                    'total_seats' => $schedule->vehicle->total_seats,
                ],
                'seat_allocation' => $seatAllocation,
            ],
        ]);
    }

    /**
     * Get all vehicles
     * GET /api/admin/vehicles
     */
    public function getVehicles()
    {
        $vehicles = Vehicle::all();

        return response()->json([
            'success' => true,
            'data' => $vehicles->map(function ($vehicle) {
                return [
                    'id' => $vehicle->id,
                    'vehicle_number' => $vehicle->vehicle_number,
                    'vehicle_type' => $vehicle->vehicle_type,
                    'total_seats' => $vehicle->total_seats,
                    'is_active' => $vehicle->is_active,
                ];
            }),
        ]);
    }
}
