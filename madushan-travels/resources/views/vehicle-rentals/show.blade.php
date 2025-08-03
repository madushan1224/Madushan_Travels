@extends('layouts.app')

@section('title', 'Rental Confirmation')

@section('styles')
<style>
    .confirmation-card {
        background: linear-gradient(135deg, rgba(28, 141, 221, 0.1) 0%, rgba(168, 220, 24, 0.1) 100%);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 1rem;
        padding: 2rem;
        margin: 2rem 0;
        backdrop-filter: blur(10px);
    }
    
    .confirmation-header {
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .confirmation-icon {
        font-size: 4rem;
        color: #28a745;
        margin-bottom: 1rem;
    }
    
    .rental-details {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 0.5rem;
        padding: 1.5rem;
        margin: 1rem 0;
    }
    
    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .detail-row:last-child {
        border-bottom: none;
    }
    
    .detail-label {
        font-weight: 600;
        color: #7cbbee;
    }
    
    .detail-value {
        color: white;
        font-weight: 500;
    }
    
    .total-amount {
        background: rgba(168, 220, 24, 0.2);
        border-radius: 0.5rem;
        padding: 1rem;
        text-align: center;
        margin: 1rem 0;
    }
    
    .vehicle-image {
        border-radius: 0.5rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="confirmation-card">
        <div class="confirmation-header">
            <div class="confirmation-icon">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <h1 class="fw-bold" style="color: #a8dc18;">Rental Confirmed!</h1>
            <p class="lead text-white">Your vehicle rental has been successfully booked.</p>
        </div>

        <div class="row">
            <div class="col-lg-6">
                <h3 class="fw-bold mb-3" style="color: #7cbbee;">Rental Details</h3>
                <div class="rental-details">
                    <div class="detail-row">
                        <span class="detail-label">Rental Reference:</span>
                        <span class="detail-value">{{ $vehicleRental->rental_reference }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Customer Name:</span>
                        <span class="detail-value">{{ $vehicleRental->customer_name }}</span>
                    </div>
                    @if($vehicleRental->customer_email)
                    <div class="detail-row">
                        <span class="detail-label">Email:</span>
                        <span class="detail-value">{{ $vehicleRental->customer_email }}</span>
                    </div>
                    @endif
                    @if($vehicleRental->customer_phone)
                    <div class="detail-row">
                        <span class="detail-label">Phone:</span>
                        <span class="detail-value">{{ $vehicleRental->customer_phone }}</span>
                    </div>
                    @endif
                    <div class="detail-row">
                        <span class="detail-label">Rental Start:</span>
                        <span class="detail-value">{{ $vehicleRental->rental_start_date->format('M j, Y') }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Rental End:</span>
                        <span class="detail-value">{{ $vehicleRental->rental_end_date->format('M j, Y') }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Rental Days:</span>
                        <span class="detail-value">{{ $vehicleRental->rental_days }} days</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Daily Rate:</span>
                        <span class="detail-value">LKR {{ number_format($vehicleRental->daily_rate, 2) }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Status:</span>
                        <span class="detail-value">
                            <span class="badge bg-success">{{ ucfirst($vehicleRental->status) }}</span>
                        </span>
                    </div>
                </div>

                <div class="total-amount">
                    <h4 class="fw-bold mb-0" style="color: #a8dc18;">
                        Total Amount: LKR {{ number_format($vehicleRental->total_amount, 2) }}
                    </h4>
                    <small class="text-white">Payment Status: 
                        <span class="badge bg-success">{{ ucfirst($vehicleRental->payment_status) }}</span>
                    </small>
                </div>
            </div>

            <div class="col-lg-6">
                <h3 class="fw-bold mb-3" style="color: #7cbbee;">Vehicle Information</h3>
                <div class="rental-details">
                    <img src="{{ asset('images/' . $vehicleRental->vehicle->image) }}" 
                         alt="{{ $vehicleRental->vehicle->name }}" 
                         class="img-fluid vehicle-image mb-3">
                    
                    <div class="detail-row">
                        <span class="detail-label">Vehicle:</span>
                        <span class="detail-value">{{ $vehicleRental->vehicle->name }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Model:</span>
                        <span class="detail-value">{{ $vehicleRental->vehicle->model }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Type:</span>
                        <span class="detail-value">{{ ucfirst($vehicleRental->vehicle->type) }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Category:</span>
                        <span class="detail-value">{{ ucfirst($vehicleRental->vehicle->category) }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Capacity:</span>
                        <span class="detail-value">{{ $vehicleRental->vehicle->capacity }} persons</span>
                    </div>
                </div>

                @if($vehicleRental->special_requirements)
                <div class="mt-3">
                    <h5 class="fw-bold" style="color: #7cbbee;">Special Requirements</h5>
                    <div class="rental-details">
                        <p class="text-white mb-0">{{ $vehicleRental->special_requirements }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <div class="text-center mt-4">
            <div class="p-3 mb-3" style="background: rgba(255,193,7,0.1); border-radius: 0.5rem; border-left: 4px solid #ffc107;">
                <h6 class="mb-2 fw-bold text-warning">Important Information:</h6>
                <ul class="mb-0 text-start" style="font-size: 0.9rem;">
                    <li>Please arrive 30 minutes before your rental start time</li>
                    <li>Bring a valid driver's license and identification</li>
                    <li>Driver is included in the rental price</li>
                    <li>Fuel costs may apply depending on distance traveled</li>
                    <li>Contact us if you need to modify your booking</li>
                </ul>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                <a href="{{ route('vehicles.index') }}" class="btn btn-outline-light">Browse More Vehicles</a>
                <a href="{{ route('home') }}" class="btn btn-primary">Back to Home</a>
            </div>
        </div>
    </div>
</div>
@endsection
