<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'bus_route_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'travel_date',
        'seats_booked',
        'total_amount',
        'payment_status',
        'booking_reference',
        'payment_details'
    ];

    protected $casts = [
        'travel_date' => 'date',
        'total_amount' => 'decimal:2',
        'payment_details' => 'array'
    ];

    // Relationship with BusRoute
    public function busRoute(): BelongsTo
    {
        return $this->belongsTo(BusRoute::class);
    }

    // Generate unique booking reference
    public static function generateBookingReference()
    {
        do {
            $reference = 'MT' . strtoupper(uniqid());
        } while (self::where('booking_reference', $reference)->exists());

        return $reference;
    }

    // Scope for completed bookings
    public function scopeCompleted($query)
    {
        return $query->where('payment_status', 'completed');
    }
}
