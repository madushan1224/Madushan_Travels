<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusRoute extends Model
{
    protected $fillable = [
        'bus_number',
        'route',
        'departure_time',
        'arrival_time',
        'highway',
        'frequency',
        'total_seats',
        'price_per_seat',
        'active'
    ];

    protected $casts = [
        'active' => 'boolean',
        'price_per_seat' => 'decimal:2'
    ];

    // Relationship with Bookings
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // Scope for active routes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    // Get available seats for a specific date
    public function getAvailableSeats($date)
    {
        $bookedSeats = $this->bookings()
            ->where('travel_date', $date)
            ->where('payment_status', 'completed')
            ->sum('seats_booked');

        return $this->total_seats - $bookedSeats;
    }

    // Check if seats are available for booking
    public function hasAvailableSeats($date, $requestedSeats)
    {
        return $this->getAvailableSeats($date) >= $requestedSeats;
    }
}
