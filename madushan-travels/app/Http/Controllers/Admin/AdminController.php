<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\VehicleRental;
use App\Models\Vehicle;
use App\Models\BusRoute;

class AdminController extends Controller
{
    /**
     * Show all bookings (bus bookings)
     */
    public function bookings(Request $request)
    {
        $query = Booking::with('busRoute')->latest();

        // Filter by payment status
        if ($request->has('status') && $request->status) {
            $query->where('payment_status', $request->status);
        }

        // Search by customer name or booking reference
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('booking_reference', 'like', "%{$search}%");
            });
        }

        $bookings = $query->paginate(20);

        return view('admin.bookings', compact('bookings'));
    }

    /**
     * Show all vehicle rentals
     */
    public function rentals(Request $request)
    {
        $query = VehicleRental::with('vehicle')->latest();

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Search by customer name or rental reference
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('rental_reference', 'like', "%{$search}%");
            });
        }

        $rentals = $query->paginate(20);

        return view('admin.rentals', compact('rentals'));
    }

    /**
     * Update rental status
     */
    public function updateRentalStatus(Request $request, VehicleRental $vehicleRental)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,active,completed,cancelled'
        ]);

        $vehicleRental->update(['status' => $request->status]);

        return back()->with('success', 'Rental status updated successfully!');
    }

    /**
     * Show rental details
     */
    public function showRental(VehicleRental $vehicleRental)
    {
        $vehicleRental->load('vehicle');
        return view('admin.rental-details', compact('vehicleRental'));
    }

    /**
     * Show booking details
     */
    public function showBooking(Booking $booking)
    {
        $booking->load('busRoute');
        return view('admin.booking-details', compact('booking'));
    }
}
