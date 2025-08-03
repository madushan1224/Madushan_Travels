<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\VehicleRental;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class VehicleRentalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rentals = VehicleRental::with('vehicle')->latest()->paginate(20);
        return view('vehicle-rentals.index', compact('rentals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Vehicle $vehicle)
    {
        return view('vehicle-rentals.create', compact('vehicle'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'rental_start_date' => 'required|date|after_or_equal:today',
            'rental_end_date' => 'required|date|after:rental_start_date',
            'special_requirements' => 'nullable|string|max:1000',
            'card_number' => 'required|string|size:19', // Including spaces
            'expiry_date' => 'required|string|size:5', // MM/YY format
            'cvv' => 'required|string|min:3|max:4',
        ]);

        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);

        // Check if vehicle is available for the requested dates
        if (!$vehicle->isAvailableForRental($validated['rental_start_date'], $validated['rental_end_date'])) {
            return back()->withErrors(['rental_dates' => 'Vehicle is not available for the selected dates.']);
        }

        // Calculate rental days and total amount
        $startDate = Carbon::parse($validated['rental_start_date']);
        $endDate = Carbon::parse($validated['rental_end_date']);
        $rentalDays = $startDate->diffInDays($endDate) + 1;
        $totalAmount = $vehicle->price_per_day * $rentalDays;

        // Create rental
        DB::beginTransaction();
        try {
            $rental = VehicleRental::create([
                'vehicle_id' => $validated['vehicle_id'],
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'rental_start_date' => $validated['rental_start_date'],
                'rental_end_date' => $validated['rental_end_date'],
                'rental_days' => $rentalDays,
                'daily_rate' => $vehicle->price_per_day,
                'total_amount' => $totalAmount,
                'payment_status' => 'completed', // Simulate successful payment
                'rental_reference' => VehicleRental::generateRentalReference(),
                'status' => 'confirmed',
                'special_requirements' => $validated['special_requirements'],
                'payment_details' => [
                    'card_last_four' => substr(str_replace(' ', '', $validated['card_number']), -4),
                    'payment_method' => 'credit_card',
                    'processed_at' => now()
                ]
            ]);

            DB::commit();

            return redirect()->route('vehicle-rentals.show', $rental)
                ->with('success', 'Vehicle rental booked successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Rental booking failed. Please try again.']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(VehicleRental $vehicleRental)
    {
        $vehicleRental->load('vehicle');
        return view('vehicle-rentals.show', compact('vehicleRental'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VehicleRental $vehicleRental)
    {
        return view('vehicle-rentals.edit', compact('vehicleRental'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VehicleRental $vehicleRental)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,active,completed,cancelled',
            'special_requirements' => 'nullable|string|max:1000',
        ]);

        $vehicleRental->update($validated);

        return back()->with('success', 'Rental updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VehicleRental $vehicleRental)
    {
        $vehicleRental->delete();
        return redirect()->route('vehicle-rentals.index')
            ->with('success', 'Rental deleted successfully!');
    }

    /**
     * Check vehicle availability for given dates
     */
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date'
        ]);

        $vehicle = Vehicle::findOrFail($request->vehicle_id);
        $available = $vehicle->isAvailableForRental($request->start_date, $request->end_date);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $rentalDays = $startDate->diffInDays($endDate) + 1;
        $totalAmount = $vehicle->price_per_day * $rentalDays;

        return response()->json([
            'available' => $available,
            'rental_days' => $rentalDays,
            'daily_rate' => $vehicle->price_per_day,
            'total_amount' => $totalAmount
        ]);
    }
}
