<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BusRoute;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Show all bus routes for booking
        $busRoutes = BusRoute::active()->get();

        return view('bookings.index', compact('busRoutes'));
    }

    /**
     * Get available seats for a specific route and date
     */
    public function getAvailableSeats(Request $request)
    {
        $request->validate([
            'bus_route_id' => 'required|exists:bus_routes,id',
            'date' => 'required|date|after_or_equal:today'
        ]);

        $busRoute = BusRoute::findOrFail($request->bus_route_id);
        $availableSeats = $busRoute->getAvailableSeats($request->date);

        return response()->json([
            'available_seats' => $availableSeats,
            'total_seats' => $busRoute->total_seats,
            'price_per_seat' => $busRoute->price_per_seat
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'bus_route_id' => 'required|exists:bus_routes,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'travel_date' => 'required|date|after_or_equal:today',
            'seats_booked' => 'required|integer|min:1|max:10',
            'card_number' => 'required|string|size:19', // Including spaces
            'expiry_date' => 'required|string|size:5', // MM/YY format
            'cvv' => 'required|string|min:3|max:4',
        ]);

        $busRoute = BusRoute::findOrFail($validated['bus_route_id']);

        // Check if seats are available
        if (!$busRoute->hasAvailableSeats($validated['travel_date'], $validated['seats_booked'])) {
            return back()->withErrors(['seats_booked' => 'Not enough seats available for the selected date.']);
        }

        // Calculate total amount
        $totalAmount = $busRoute->price_per_seat * $validated['seats_booked'];

        // Create booking
        DB::beginTransaction();
        try {
            $booking = Booking::create([
                'bus_route_id' => $validated['bus_route_id'],
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'travel_date' => $validated['travel_date'],
                'seats_booked' => $validated['seats_booked'],
                'total_amount' => $totalAmount,
                'payment_status' => 'completed', // Simulate successful payment
                'booking_reference' => Booking::generateBookingReference(),
                'payment_details' => [
                    'card_last_four' => substr(str_replace(' ', '', $validated['card_number']), -4),
                    'payment_method' => 'credit_card',
                    'processed_at' => now()
                ]
            ]);

            DB::commit();

            return redirect()->route('bookings.show', $booking)
                ->with('success', 'Booking completed successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Booking failed. Please try again.']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        $booking->load('busRoute');
        return view('bookings.show', compact('booking'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
