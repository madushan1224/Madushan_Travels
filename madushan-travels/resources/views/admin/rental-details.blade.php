@extends('layouts.app')

@section('title', 'Rental Details')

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
    
    .status-confirmed {
        background: rgba(40, 167, 69, 0.2);
        color: #28a745;
        border: 1px solid #28a745;
    }
    
    .status-pending {
        background: rgba(255, 193, 7, 0.2);
        color: #ffc107;
        border: 1px solid #ffc107;
    }
    
    .status-active {
        background: rgba(0, 123, 255, 0.2);
        color: #007bff;
        border: 1px solid #007bff;
    }
    
    .status-completed {
        background: rgba(108, 117, 125, 0.2);
        color: #6c757d;
        border: 1px solid #6c757d;
    }
    
    .status-cancelled {
        background: rgba(220, 53, 69, 0.2);
        color: #dc3545;
        border: 1px solid #dc3545;
    }
    
    .vehicle-image {
        border-radius: 0.5rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="detail-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold" style="color: #a8dc18;">Rental Details</h1>
            <div>
                @if($vehicleRental->status !== 'completed' && $vehicleRental->status !== 'cancelled')
                <div class="dropdown d-inline-block me-2">
                    <button class="btn btn-warning dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        Update Status
                    </button>
                    <ul class="dropdown-menu">
                        @if($vehicleRental->status === 'pending')
                            <li><a class="dropdown-item" href="#" onclick="updateStatus('confirmed')">Confirm</a></li>
                        @endif
                        @if($vehicleRental->status === 'confirmed')
                            <li><a class="dropdown-item" href="#" onclick="updateStatus('active')">Mark Active</a></li>
                        @endif
                        @if($vehicleRental->status === 'active')
                            <li><a class="dropdown-item" href="#" onclick="updateStatus('completed')">Complete</a></li>
                        @endif
                        <li><a class="dropdown-item text-danger" href="#" onclick="updateStatus('cancelled')">Cancel</a></li>
                    </ul>
                </div>
                @endif
                <a href="{{ route('admin.rentals') }}" class="btn btn-outline-light">Back to Rentals</a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-6">
                <h3 class="fw-bold mb-3" style="color: #7cbbee;">Rental Information</h3>
                <div class="info-section">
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
                        <span class="detail-value">
                            <span class="badge bg-info">{{ $vehicleRental->rental_days }} days</span>
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Daily Rate:</span>
                        <span class="detail-value">LKR {{ number_format($vehicleRental->daily_rate, 2) }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Total Amount:</span>
                        <span class="detail-value">LKR {{ number_format($vehicleRental->total_amount, 2) }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Status:</span>
                        <span class="detail-value">
                            <span class="status-badge status-{{ $vehicleRental->status }}">
                                {{ ucfirst($vehicleRental->status) }}
                            </span>
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Payment Status:</span>
                        <span class="detail-value">
                            <span class="badge bg-success">{{ ucfirst($vehicleRental->payment_status) }}</span>
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Booking Date:</span>
                        <span class="detail-value">{{ $vehicleRental->created_at->format('M j, Y g:i A') }}</span>
                    </div>
                </div>

                @if($vehicleRental->special_requirements)
                <h3 class="fw-bold mb-3 mt-4" style="color: #7cbbee;">Special Requirements</h3>
                <div class="info-section">
                    <p class="text-white mb-0">{{ $vehicleRental->special_requirements }}</p>
                </div>
                @endif
            </div>

            <div class="col-lg-6">
                <h3 class="fw-bold mb-3" style="color: #7cbbee;">Vehicle Information</h3>
                <div class="info-section">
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
                    <div class="detail-row">
                        <span class="detail-label">Available:</span>
                        <span class="detail-value">
                            <span class="badge {{ $vehicleRental->vehicle->available ? 'bg-success' : 'bg-danger' }}">
                                {{ $vehicleRental->vehicle->available ? 'Yes' : 'No' }}
                            </span>
                        </span>
                    </div>
                </div>

                @if($vehicleRental->payment_details)
                <h3 class="fw-bold mb-3 mt-4" style="color: #7cbbee;">Payment Information</h3>
                <div class="info-section">
                    @if(isset($vehicleRental->payment_details['card_last_four']))
                    <div class="detail-row">
                        <span class="detail-label">Card (Last 4):</span>
                        <span class="detail-value">**** **** **** {{ $vehicleRental->payment_details['card_last_four'] }}</span>
                    </div>
                    @endif
                    @if(isset($vehicleRental->payment_details['payment_method']))
                    <div class="detail-row">
                        <span class="detail-label">Payment Method:</span>
                        <span class="detail-value">{{ ucfirst(str_replace('_', ' ', $vehicleRental->payment_details['payment_method'])) }}</span>
                    </div>
                    @endif
                    @if(isset($vehicleRental->payment_details['processed_at']))
                    <div class="detail-row">
                        <span class="detail-label">Processed At:</span>
                        <span class="detail-value">{{ \Carbon\Carbon::parse($vehicleRental->payment_details['processed_at'])->format('M j, Y g:i A') }}</span>
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>

        <div class="text-center mt-4">
            <div class="p-3" style="background: rgba(168, 220, 24, 0.1); border-radius: 0.5rem; border-left: 4px solid #a8dc18;">
                <h5 class="fw-bold mb-2" style="color: #a8dc18;">Rental Summary</h5>
                <div class="row">
                    <div class="col-md-3">
                        <strong>Reference:</strong><br>
                        {{ $vehicleRental->rental_reference }}
                    </div>
                    <div class="col-md-3">
                        <strong>Customer:</strong><br>
                        {{ $vehicleRental->customer_name }}
                    </div>
                    <div class="col-md-3">
                        <strong>Vehicle:</strong><br>
                        {{ $vehicleRental->vehicle->name }}
                    </div>
                    <div class="col-md-3">
                        <strong>Total:</strong><br>
                        LKR {{ number_format($vehicleRental->total_amount, 2) }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Status Update Form -->
<form id="statusUpdateForm" method="POST" action="{{ route('admin.rental-status', $vehicleRental) }}" style="display: none;">
    @csrf
    @method('PATCH')
    <input type="hidden" name="status" id="newStatus">
</form>

@endsection

@section('scripts')
<script>
function updateStatus(status) {
    if (confirm(`Are you sure you want to change the status to ${status}?`)) {
        document.getElementById('newStatus').value = status;
        document.getElementById('statusUpdateForm').submit();
    }
}
</script>
@endsection
