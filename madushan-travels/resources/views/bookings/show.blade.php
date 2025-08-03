@extends('layouts.app')

@section('title', 'Booking Confirmation - Madushan Travels')

@section('additional-styles')
<style>
    body::before {
        content: '';
        position: fixed;
        top: 0; left: 0; width: 100vw; height: 100vh;
        background: linear-gradient(120deg, rgba(46,136,255,0.18) 0%, rgba(35,36,58,0.32) 60%, rgba(6,6,53,0.38) 100%);
        backdrop-filter: blur(12px) saturate(120%);
        z-index: 0;
        pointer-events: none;
    }
    .confirmation-card {
        background: rgba(14, 43, 82, 0.85);
        border-radius: 1.5rem;
        box-shadow: 0 8px 32px rgba(28,102,197,0.13);
        padding: 2.5rem 2rem 2rem 2rem;
        max-width: 600px;
        margin: 150px auto 2rem auto;
        position: relative;
        color: #e3f2fd;
    }
    .success-icon {
        color: #28a745;
        font-size: 4rem;
        margin-bottom: 1rem;
    }
    .booking-details {
        background: rgba(10,26,47,0.85);
        border-radius: 1rem;
        padding: 1.5rem;
        margin-top: 2rem;
        box-shadow: 0 2px 12px #1976d233;
    }
    .detail-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
        padding: 0.5rem 0;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    .detail-label {
        color: #7cbbee;
        font-weight: 500;
    }
    .detail-value {
        color: #e3f2fd;
        font-weight: 600;
    }
    .btn-print {
        background: linear-gradient(90deg, #1976d2 0%, #0a1a2f 100%);
        border: none;
        color: #e3f2fd;
        font-weight: bold;
        border-radius: 2rem;
        padding: 0.75rem 2rem;
        transition: background 0.2s;
    }
    .btn-print:hover {
        background: linear-gradient(90deg, #0a1a2f 0%, #1976d2 100%);
        color: #e3f2fd;
    }
</style>
@endsection

@section('content')
    <div class="confirmation-card text-center">
        <div class="success-icon">✅</div>
        <h1 class="fw-bold mb-3" style="color: #28a745;">Booking Confirmed!</h1>
        <p class="lead mb-4">Thank you for choosing Madushan Travels. Your bus seat has been successfully reserved.</p>
        
        <div class="booking-details text-start">
            <h4 class="fw-bold mb-3" style="color: #7cbbee;">Booking Details</h4>
            
            <div class="detail-row">
                <span class="detail-label">Booking Reference:</span>
                <span class="detail-value">{{ $booking->booking_reference }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Passenger Name:</span>
                <span class="detail-value">{{ $booking->customer_name }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Route:</span>
                <span class="detail-value">{{ $booking->busRoute->route }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Bus Number:</span>
                <span class="detail-value">{{ $booking->busRoute->bus_number }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Travel Date:</span>
                <span class="detail-value">{{ $booking->travel_date->format('F j, Y') }}</span>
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
                <span class="detail-label">Number of Seats:</span>
                <span class="detail-value">{{ $booking->seats_booked }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Total Amount:</span>
                <span class="detail-value">LKR {{ number_format($booking->total_amount, 2) }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Payment Status:</span>
                <span class="detail-value text-success">{{ ucfirst($booking->payment_status) }}</span>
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
        </div>
        
        <div class="mt-4">
            <button onclick="window.print()" class="btn btn-print me-3">Print Ticket</button>
            <a href="{{ route('bookings.index') }}" class="btn btn-outline-light">Book Another</a>
        </div>
        
        <div class="mt-4 p-3" style="background: rgba(255,193,7,0.1); border-radius: 0.5rem; border-left: 4px solid #ffc107;">
            <h6 class="fw-bold text-warning mb-2">Important Information:</h6>
            <ul class="text-start mb-0" style="font-size: 0.9rem;">
                <li>Please arrive at the departure point at least 15 minutes before departure time.</li>
                <li>Keep this booking reference for your records.</li>
                <li>Present this confirmation or your booking reference to the conductor.</li>
                <li>For any changes or cancellations, contact us at +94 71 350 6062.</li>
            </ul>
        </div>
    </div>
@endsection

@section('scripts')
<style media="print">
    body * {
        visibility: hidden;
    }
    .confirmation-card, .confirmation-card * {
        visibility: visible;
    }
    .confirmation-card {
        position: absolute;
        left: 0;
        top: 0;
        background: white !important;
        color: black !important;
        box-shadow: none !important;
    }
    .booking-details {
        background: #f8f9fa !important;
        color: black !important;
    }
    .detail-label, .detail-value {
        color: black !important;
    }
    .btn-print, .btn-outline-light {
        display: none !important;
    }
</style>
@endsection
