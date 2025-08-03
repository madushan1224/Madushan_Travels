@extends('layouts.app')

@section('title', 'Booking Details')

@section('styles')
<style>
    .detail-card {
        background: linear-gradient(135deg, rgba(28, 141, 221, 0.1) 0%, rgba(168, 220, 24, 0.1) 100%);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 1rem;
        padding: 2rem;
        margin: 1rem 0;
        backdrop-filter: blur(10px);
    }
    
    .info-section {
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
    
    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 1rem;
        font-weight: 600;
    }
    
    .status-completed {
        background: rgba(40, 167, 69, 0.2);
        color: #28a745;
        border: 1px solid #28a745;
    }
    
    .status-pending {
        background: rgba(255, 193, 7, 0.2);
        color: #ffc107;
        border: 1px solid #ffc107;
    }
    
    .status-failed {
        background: rgba(220, 53, 69, 0.2);
        color: #dc3545;
        border: 1px solid #dc3545;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="detail-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold" style="color: #a8dc18;">Booking Details</h1>
            <a href="{{ route('admin.bookings') }}" class="btn btn-outline-light">Back to Bookings</a>
        </div>

        <div class="row">
            <div class="col-lg-6">
                <h3 class="fw-bold mb-3" style="color: #7cbbee;">Booking Information</h3>
                <div class="info-section">
                    <div class="detail-row">
                        <span class="detail-label">Booking Reference:</span>
                        <span class="detail-value">{{ $booking->booking_reference }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Customer Name:</span>
                        <span class="detail-value">{{ $booking->customer_name }}</span>
                    </div>
                    @if($booking->customer_email)
                    <div class="detail-row">
                        <span class="detail-label">Email:</span>
                        <span class="detail-value">{{ $booking->customer_email }}</span>
                    </div>
                    @endif
                    @if($booking->customer_phone)
                    <div class="detail-row">
                        <span class="detail-label">Phone:</span>
                        <span class="detail-value">{{ $booking->customer_phone }}</span>
                    </div>
                    @endif
                    <div class="detail-row">
                        <span class="detail-label">Travel Date:</span>
                        <span class="detail-value">{{ $booking->travel_date->format('M j, Y') }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Seats Booked:</span>
                        <span class="detail-value">
                            <span class="badge bg-info">{{ $booking->seats_booked }}</span>
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Total Amount:</span>
                        <span class="detail-value">LKR {{ number_format($booking->total_amount, 2) }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Payment Status:</span>
                        <span class="detail-value">
                            <span class="status-badge status-{{ $booking->payment_status }}">
                                {{ ucfirst($booking->payment_status) }}
                            </span>
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Booking Date:</span>
                        <span class="detail-value">{{ $booking->created_at->format('M j, Y g:i A') }}</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <h3 class="fw-bold mb-3" style="color: #7cbbee;">Route Information</h3>
                <div class="info-section">
                    <div class="detail-row">
                        <span class="detail-label">Bus Number:</span>
                        <span class="detail-value">{{ $booking->busRoute->bus_number }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Route:</span>
                        <span class="detail-value">{{ $booking->busRoute->route }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Departure Time:</span>
                        <span class="detail-value">{{ $booking->busRoute->departure_time }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Arrival Time:</span>
                        <span class="detail-value">{{ $booking->busRoute->arrival_time }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Highway:</span>
                        <span class="detail-value">{{ $booking->busRoute->highway }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Frequency:</span>
                        <span class="detail-value">{{ $booking->busRoute->frequency }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Price per Seat:</span>
                        <span class="detail-value">LKR {{ number_format($booking->busRoute->price_per_seat, 2) }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Total Seats:</span>
                        <span class="detail-value">{{ $booking->busRoute->total_seats }}</span>
                    </div>
                </div>

                @if($booking->payment_details)
                <h3 class="fw-bold mb-3 mt-4" style="color: #7cbbee;">Payment Information</h3>
                <div class="info-section">
                    @if(isset($booking->payment_details['card_last_four']))
                    <div class="detail-row">
                        <span class="detail-label">Card (Last 4):</span>
                        <span class="detail-value">**** **** **** {{ $booking->payment_details['card_last_four'] }}</span>
                    </div>
                    @endif
                    @if(isset($booking->payment_details['payment_method']))
                    <div class="detail-row">
                        <span class="detail-label">Payment Method:</span>
                        <span class="detail-value">{{ ucfirst(str_replace('_', ' ', $booking->payment_details['payment_method'])) }}</span>
                    </div>
                    @endif
                    @if(isset($booking->payment_details['processed_at']))
                    <div class="detail-row">
                        <span class="detail-label">Processed At:</span>
                        <span class="detail-value">{{ \Carbon\Carbon::parse($booking->payment_details['processed_at'])->format('M j, Y g:i A') }}</span>
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>

        <div class="text-center mt-4">
            <div class="p-3" style="background: rgba(168, 220, 24, 0.1); border-radius: 0.5rem; border-left: 4px solid #a8dc18;">
                <h5 class="fw-bold mb-2" style="color: #a8dc18;">Booking Summary</h5>
                <div class="row">
                    <div class="col-md-3">
                        <strong>Reference:</strong><br>
                        {{ $booking->booking_reference }}
                    </div>
                    <div class="col-md-3">
                        <strong>Customer:</strong><br>
                        {{ $booking->customer_name }}
                    </div>
                    <div class="col-md-3">
                        <strong>Route:</strong><br>
                        {{ $booking->busRoute->route }}
                    </div>
                    <div class="col-md-3">
                        <strong>Total:</strong><br>
                        LKR {{ number_format($booking->total_amount, 2) }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
