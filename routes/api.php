<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ScheduleController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\AdminController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| All routes return JSON responses
| Protected routes use Laravel Sanctum authentication
*/

// ============================================================
// AUTHENTICATION ROUTES (Public)
// ============================================================
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    
    // Protected auth routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });
});

// ============================================================
// SCHEDULE ROUTES (Authenticated Users - Student & Admin)
// ============================================================
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/schedules', [ScheduleController::class, 'index']);
    Route::get('/schedules/{schedule}/seats', [ScheduleController::class, 'getSeats']);
});

// ============================================================
// BOOKING ROUTES (Students Only)
// ============================================================
Route::middleware(['auth:sanctum', 'role:student'])->group(function () {
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::get('/bookings/{booking}', [BookingController::class, 'show']);
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy']);
});

// ============================================================
// ADMIN ROUTES (Admins Only)
// ============================================================
Route::prefix('admin')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    
    // Booking management
    Route::get('/bookings', [AdminController::class, 'getBookings']);
    Route::patch('/bookings/{booking}/approve', [AdminController::class, 'approveBooking']);
    Route::patch('/bookings/{booking}/reject', [AdminController::class, 'rejectBooking']);
    
    // Dashboard & analytics
    Route::get('/dashboard/stats', [AdminController::class, 'getDashboardStats']);
    Route::get('/schedules/{schedule}/seat-allocation', [AdminController::class, 'getSeatAllocation']);
    
    // Vehicle management
    Route::get('/vehicles', [AdminController::class, 'getVehicles']);
});

// ============================================================
// RATE LIMITING (Optional but Recommended)
// ============================================================
// Add to specific routes to prevent abuse:
// Route::middleware('throttle:5,1')->group(function () {
//     Route::post('/bookings', [BookingController::class, 'store']);
// });
