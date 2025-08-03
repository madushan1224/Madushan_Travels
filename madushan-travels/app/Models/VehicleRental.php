<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleRental extends Model
{
    protected $fillable = [
        'vehicle_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'rental_start_date',
        'rental_end_date',
        'rental_days',
        'daily_rate',
        'total_amount',
        'payment_status',
        'rental_reference',
        'payment_details',
        'status',
        'special_requirements'
    ];

    protected $casts = [
        'rental_start_date' => 'date',
        'rental_end_date' => 'date',
        'daily_rate' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'payment_details' => 'array'
    ];

    // Relationship with Vehicle
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    // Generate unique rental reference
    public static function generateRentalReference()
    {
        do {
            $reference = 'VR' . strtoupper(uniqid());
        } while (self::where('rental_reference', $reference)->exists());

        return $reference;
    }

    // Calculate rental days
    public function calculateRentalDays()
    {
        return $this->rental_start_date->diffInDays($this->rental_end_date) + 1;
    }

    // Scope for active rentals
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // Scope for pending rentals
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
