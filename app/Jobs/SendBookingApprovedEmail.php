<?php

namespace App\Jobs;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

/**
 * Email Job: Send Booking Approved Notification
 * This runs in background queue, doesn't block API response
 */
class SendBookingApprovedEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $booking;

    /**
     * Number of times to retry if email fails
     */
    public $tries = 3;

    /**
     * Seconds to wait before retrying
     */
    public $backoff = [60, 300, 900]; // 1min, 5min, 15min

    /**
     * Timeout for this job
     */
    public $timeout = 30;

    /**
     * Create a new job instance
     */
    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    /**
     * Execute the job
     */
    public function handle(): void
    {
        $booking = $this->booking;

        // Prepare email data
        $emailData = [
            'student_name' => $booking->user->full_name,
            'booking_id' => $booking->id,
            'trip_date' => $booking->schedule->trip_date->format('l, F j, Y'),
            'departure_time' => $booking->schedule->departure_time->format('g:i A'),
            'vehicle_number' => $booking->schedule->vehicle->vehicle_number,
            'vehicle_type' => $booking->schedule->vehicle->vehicle_type,
            'seat_number' => $booking->seat->seat_number,
            'trip_type' => $booking->schedule->trip_type,
            'route_location' => $booking->schedule->route_location,
            'pickup_location' => $booking->pickup_location,
            'destination' => $booking->destination,
        ];

        // Send email
        Mail::send('emails.booking-approved', $emailData, function ($message) use ($booking) {
            $message->to($booking->user->email, $booking->user->full_name)
                    ->subject('✅ Booking Confirmed - USIU Transport [' . 
                             $booking->schedule->trip_date->format('M j') . ']');
        });
    }

    /**
     * Handle job failure after all retries exhausted
     */
    public function failed(\Throwable $exception): void
    {
        // Log the error
        \Log::error('Failed to send booking approved email', [
            'booking_id' => $this->booking->id,
            'user_email' => $this->booking->user->email,
            'error' => $exception->getMessage(),
        ]);

        // TODO: Notify admin about failed email
        // Could create in-app notification or send to admin email
    }
}
