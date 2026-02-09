<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vehicle;
use App\Models\Schedule;
use App\Models\Seat;
use Carbon\Carbon;

/**
 * Smart Transport Seeder
 * Updates existing or creates new vehicles, schedules and seats
 * Safe to run multiple times
 * 
 * To run: php artisan db:seed --class=SmartTransportSeeder
 */
class SmartTransportSeeder extends Seeder
{
    public function run(): void
    {
        // Define 8 buses with their details
        $vehiclesData = [
            ['vehicle_number' => 'KBZ 123A', 'vehicle_type' => 'Bus', 'total_seats' => 45, 'route' => 'Karen', 'to_school_time' => '06:00', 'from_school_time' => '15:00'],
            ['vehicle_number' => 'KBZ 456B', 'vehicle_type' => 'Bus', 'total_seats' => 56, 'route' => 'Langata', 'to_school_time' => '07:00', 'from_school_time' => '16:00'],
            ['vehicle_number' => 'KBZ 789C', 'vehicle_type' => 'Van', 'total_seats' => 14, 'route' => 'Pangani', 'to_school_time' => '06:30', 'from_school_time' => '15:30'],
            ['vehicle_number' => 'KBZ 012D', 'vehicle_type' => 'Bus', 'total_seats' => 45, 'route' => 'Parklands', 'to_school_time' => '07:30', 'from_school_time' => '16:30'],
            ['vehicle_number' => 'KBZ 345E', 'vehicle_type' => 'Bus', 'total_seats' => 56, 'route' => 'Juja', 'to_school_time' => '08:00', 'from_school_time' => '17:00'],
            ['vehicle_number' => 'KBZ 678F', 'vehicle_type' => 'Van', 'total_seats' => 14, 'route' => 'CBD', 'to_school_time' => '06:00', 'from_school_time' => '15:00'],
            ['vehicle_number' => 'KBZ 901G', 'vehicle_type' => 'Bus', 'total_seats' => 45, 'route' => 'Karen', 'to_school_time' => '07:00', 'from_school_time' => '16:00'],
            ['vehicle_number' => 'KBZ 234H', 'vehicle_type' => 'Bus', 'total_seats' => 56, 'route' => 'Langata', 'to_school_time' => '08:00', 'from_school_time' => '17:00'],
        ];

        // Get today and tomorrow
        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();
        $dates = [$today, $tomorrow];

        echo "🚌 Smart Transport Seeder - Creating/Updating vehicles and schedules\n";
        echo "=" . str_repeat("=", 70) . "\n\n";

        // Create or update vehicles and their schedules
        foreach ($vehiclesData as $data) {
            echo "Processing vehicle: {$data['vehicle_number']}\n";
            
            // Find or create vehicle
            $vehicle = Vehicle::updateOrCreate(
                ['vehicle_number' => $data['vehicle_number']], // Search by vehicle_number
                [
                    'vehicle_type' => $data['vehicle_type'],
                    'total_seats' => $data['total_seats'],
                    'is_active' => true,
                ]
            );

            echo "  ✅ Vehicle ready: {$vehicle->vehicle_number} ({$vehicle->total_seats} seats)\n";

            // Create schedules for this vehicle (2 days, 2 trips per day)
            foreach ($dates as $date) {
                // Check if schedules already exist for this date
                $existingSchedules = Schedule::where('vehicle_id', $vehicle->id)
                    ->where('trip_date', $date)
                    ->count();

                if ($existingSchedules > 0) {
                    echo "  ⏭️  Schedules already exist for {$date->format('Y-m-d')}, skipping...\n";
                    continue;
                }

                // Morning trip (to school)
                $toSchoolSchedule = Schedule::create([
                    'vehicle_id' => $vehicle->id,
                    'trip_date' => $date,
                    'departure_time' => $data['to_school_time'],
                    'trip_type' => 'to_school',
                    'route_location' => $data['route'],
                    'available_seats' => $vehicle->total_seats,
                    'status' => 'scheduled',
                ]);

                echo "  📅 Created: {$date->format('Y-m-d')} {$data['to_school_time']} → To School\n";
                $this->createSeats($toSchoolSchedule, $vehicle->total_seats);

                // Afternoon trip (from school)
                $fromSchoolSchedule = Schedule::create([
                    'vehicle_id' => $vehicle->id,
                    'trip_date' => $date,
                    'departure_time' => $data['from_school_time'],
                    'trip_type' => 'from_school',
                    'route_location' => $data['route'],
                    'available_seats' => $vehicle->total_seats,
                    'status' => 'scheduled',
                ]);

                echo "  📅 Created: {$date->format('Y-m-d')} {$data['from_school_time']} → From School\n";
                $this->createSeats($fromSchoolSchedule, $vehicle->total_seats);
            }

            echo "\n";
        }

        // Summary
        $vehicleCount = Vehicle::count();
        $scheduleCount = Schedule::whereIn('trip_date', $dates)->count();
        $seatCount = Seat::whereHas('schedule', function($q) use ($dates) {
            $q->whereIn('trip_date', $dates);
        })->count();

        echo "=" . str_repeat("=", 70) . "\n";
        echo "✅ SEEDING COMPLETE!\n";
        echo "   - Vehicles: {$vehicleCount}\n";
        echo "   - Schedules (today + tomorrow): {$scheduleCount}\n";
        echo "   - Total seats: {$seatCount}\n";
        echo "=" . str_repeat("=", 70) . "\n";
    }

    /**
     * Create seats for a schedule
     */
    private function createSeats(Schedule $schedule, int $totalSeats): void
    {
        $seats = [];
        for ($i = 1; $i <= $totalSeats; $i++) {
            $seats[] = [
                'schedule_id' => $schedule->id,
                'seat_number' => (string)$i,
                'is_booked' => false,
                'booked_by_user_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Bulk insert for performance
        Seat::insert($seats);
        echo "     → {$totalSeats} seats created\n";
    }
}
