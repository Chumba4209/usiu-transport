<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Schedule;
use App\Models\Seat;
use Carbon\Carbon;

/**
 * Database Seeder
 * Populates database with sample data for testing
 * Run: php artisan db:seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================================
        // CREATE ADMIN USER
        // ============================================================
        $admin = User::create([
            'student_id' => null,
            'email' => 'admin@usiu.ac.ke',
            'password' => 'admin123', // Auto-hashed by model
            'full_name' => 'Admin User',
            'phone' => '+254700000000',
            'role' => 'admin',
        ]);

        echo "✅ Created admin user (email: admin@usiu.ac.ke, password: admin123)\n";

        // ============================================================
        // CREATE SAMPLE STUDENTS
        // ============================================================
        $students = [
            [
                'student_id' => 'STU2024001',
                'email' => 'john.doe@usiu.ac.ke',
                'password' => 'student123',
                'full_name' => 'John Doe',
                'phone' => '+254712345678',
                'role' => 'student',
            ],
            [
                'student_id' => 'STU2024002',
                'email' => 'jane.smith@usiu.ac.ke',
                'password' => 'student123',
                'full_name' => 'Jane Smith',
                'phone' => '+254723456789',
                'role' => 'student',
            ],
            [
                'student_id' => 'STU2024003',
                'email' => 'mike.wilson@usiu.ac.ke',
                'password' => 'student123',
                'full_name' => 'Mike Wilson',
                'phone' => '+254734567890',
                'role' => 'student',
            ],
        ];

        foreach ($students as $studentData) {
            User::create($studentData);
        }

        echo "✅ Created 3 sample students (password: student123)\n";

        // ============================================================
        // CREATE VEHICLES
        // ============================================================
        $vehicles = [
            [
                'vehicle_number' => 'KBZ 123A',
                'total_seats' => 45,
                'vehicle_type' => 'Bus',
                'is_active' => true,
            ],
            [
                'vehicle_number' => 'KCA 456B',
                'total_seats' => 14,
                'vehicle_type' => 'Van',
                'is_active' => true,
            ],
            [
                'vehicle_number' => 'KCB 789C',
                'total_seats' => 30,
                'vehicle_type' => 'Minibus',
                'is_active' => true,
            ],
        ];

        foreach ($vehicles as $vehicleData) {
            Vehicle::create($vehicleData);
        }

        echo "✅ Created 3 vehicles\n";

        // ============================================================
        // CREATE SCHEDULES (Next 7 Days)
        // ============================================================
        $locations = [
            'Nairobi CBD',
            'Westlands',
            'Thika Road Mall',
            'Karen',
            'Roysambu',
        ];

        for ($day = 0; $day < 7; $day++) {
            $date = Carbon::today()->addDays($day);

            // Morning trip (to school)
            $schedule1 = Schedule::create([
                'vehicle_id' => 1, // Bus
                'trip_date' => $date,
                'departure_time' => '08:00:00',
                'trip_type' => 'to_school',
                'route_location' => $locations[array_rand($locations)],
                'available_seats' => 45,
                'status' => 'scheduled',
            ]);

            // Create seats for this schedule
            $this->createSeatsForSchedule($schedule1);

            // Afternoon trip (from school)
            $schedule2 = Schedule::create([
                'vehicle_id' => 2, // Van
                'trip_date' => $date,
                'departure_time' => '16:00:00',
                'trip_type' => 'from_school',
                'route_location' => $locations[array_rand($locations)],
                'available_seats' => 14,
                'status' => 'scheduled',
            ]);

            // Create seats for this schedule
            $this->createSeatsForSchedule($schedule2);

            // Evening trip (from school)
            $schedule3 = Schedule::create([
                'vehicle_id' => 3, // Minibus
                'trip_date' => $date,
                'departure_time' => '18:00:00',
                'trip_type' => 'from_school',
                'route_location' => $locations[array_rand($locations)],
                'available_seats' => 30,
                'status' => 'scheduled',
            ]);

            // Create seats for this schedule
            $this->createSeatsForSchedule($schedule3);
        }

        echo "✅ Created schedules for next 7 days with seats\n";
        echo "\n";
        echo "========================================\n";
        echo "DATABASE SEEDING COMPLETED!\n";
        echo "========================================\n";
        echo "Admin Login:\n";
        echo "  Email: admin@usiu.ac.ke\n";
        echo "  Password: admin123\n";
        echo "\n";
        echo "Student Login (example):\n";
        echo "  Email: john.doe@usiu.ac.ke\n";
        echo "  Password: student123\n";
        echo "========================================\n";
    }

    /**
     * Create seat records for a schedule
     */
    private function createSeatsForSchedule(Schedule $schedule): void
    {
        $totalSeats = $schedule->vehicle->total_seats;

        for ($i = 1; $i <= $totalSeats; $i++) {
            Seat::create([
                'schedule_id' => $schedule->id,
                'seat_number' => (string) $i,
                'is_booked' => false,
            ]);
        }
    }
}
