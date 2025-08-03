<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    protected $fillable = [
        'name',
        'type',
        'category',
        'model',
        'capacity',
        'description',
        'image',
        'price_per_day',
        'available'
    ];

    protected $casts = [
        'available' => 'boolean',
        'price_per_day' => 'decimal:2'
    ];

    // Scope for available vehicles
    public function scopeAvailable($query)
    {
        return $query->where('available', true);
    }

    // Scope for vehicle type
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    // Relationship with VehicleRentals
    public function rentals(): HasMany
    {
        return $this->hasMany(VehicleRental::class);
    }

    // Check if vehicle is available for rental on specific dates
    public function isAvailableForRental($startDate, $endDate)
    {
        if (!$this->available) {
            return false;
        }

        $conflictingRentals = $this->rentals()
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('rental_start_date', [$startDate, $endDate])
                    ->orWhereBetween('rental_end_date', [$startDate, $endDate])
                    ->orWhere(function ($q) use ($startDate, $endDate) {
                        $q->where('rental_start_date', '<=', $startDate)
                          ->where('rental_end_date', '>=', $endDate);
                    });
            })
            ->exists();

        return !$conflictingRentals;
    }
}
