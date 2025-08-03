<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\VehicleRentalController;
use App\Http\Controllers\ProfileController;

// Home route
Route::get('/', [HomeController::class, 'index'])->name('home');

// Vehicle routes
Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
Route::get('/vehicles/{vehicle}', [VehicleController::class, 'show'])->name('vehicles.show');

// Booking routes
Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
Route::get('/api/available-seats', [BookingController::class, 'getAvailableSeats'])->name('api.available-seats');

// Contact routes
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Vehicle rental routes
Route::resource('vehicle-rentals', VehicleRentalController::class);
Route::get('/api/vehicle-availability', [VehicleRentalController::class, 'checkAvailability'])->name('api.vehicle-availability');

// Authentication routes
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes (protected by authentication)
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::resource('vehicles', VehicleController::class)->except(['index', 'show']);
    Route::get('/contacts', [ContactController::class, 'admin'])->name('contact.admin');
    Route::patch('/contacts/{contact}/read', [ContactController::class, 'markAsRead'])->name('contact.read');
    Route::patch('/contacts/{contact}/replied', [ContactController::class, 'markAsReplied'])->name('contact.replied');

    // Booking and rental management
    Route::get('/bookings', [App\Http\Controllers\Admin\AdminController::class, 'bookings'])->name('admin.bookings');
    Route::get('/bookings/{booking}', [App\Http\Controllers\Admin\AdminController::class, 'showBooking'])->name('admin.booking-details');
    Route::get('/rentals', [App\Http\Controllers\Admin\AdminController::class, 'rentals'])->name('admin.rentals');
    Route::get('/rentals/{vehicleRental}', [App\Http\Controllers\Admin\AdminController::class, 'showRental'])->name('admin.rental-details');
    Route::patch('/rentals/{vehicleRental}/status', [App\Http\Controllers\Admin\AdminController::class, 'updateRentalStatus'])->name('admin.rental-status');
});

require __DIR__.'/auth.php';
