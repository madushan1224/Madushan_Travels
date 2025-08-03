@extends('layouts.app')

@section('title', 'Manage Bus Bookings')

@section('styles')
<style>
    .admin-card {
        background: linear-gradient(135deg, rgba(28, 141, 221, 0.1) 0%, rgba(168, 220, 24, 0.1) 100%);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 1rem;
        padding: 2rem;
        margin: 1rem 0;
        backdrop-filter: blur(10px);
    }
    
    .filter-card {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 0.5rem;
        padding: 1rem;
        margin-bottom: 1rem;
    }
    
    .booking-table {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 0.5rem;
        overflow: hidden;
    }
    
    .booking-table th {
        background: rgba(168, 220, 24, 0.2);
        color: white;
        font-weight: 600;
        border: none;
        padding: 1rem 0.75rem;
    }
    
    .booking-table td {
        background: rgba(255, 255, 255, 0.02);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 0.75rem;
        vertical-align: middle;
    }
    
    .booking-table tbody tr:hover {
        background: rgba(255, 255, 255, 0.1);
    }
    
    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.8rem;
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
    <div class="admin-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold" style="color: #a8dc18;">Manage Bus Bookings</h1>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-light">Back to Dashboard</a>
        </div>

        <!-- Filters -->
        <div class="filter-card">
            <form method="GET" action="{{ route('admin.bookings') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label text-white">Search</label>
                    <input type="text" class="form-control" name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Customer name or booking reference">
                </div>
                <div class="col-md-3">
                    <label class="form-label text-white">Payment Status</label>
                    <select class="form-select" name="status">
                        <option value="">All Statuses</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filter</button>
                    <a href="{{ route('admin.bookings') }}" class="btn btn-outline-light">Clear</a>
                </div>
            </form>
        </div>

        <!-- Bookings Table -->
        <div class="booking-table">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Customer</th>
                        <th>Route</th>
                        <th>Travel Date</th>
                        <th>Seats</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Booked On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                    <tr>
                        <td>
                            <strong>{{ $booking->booking_reference }}</strong>
                        </td>
                        <td>
                            <div>
                                <strong>{{ $booking->customer_name }}</strong><br>
                                @if($booking->customer_email)
                                    <small class="text-muted">{{ $booking->customer_email }}</small><br>
                                @endif
                                @if($booking->customer_phone)
                                    <small class="text-muted">{{ $booking->customer_phone }}</small>
                                @endif
                            </div>
                        </td>
                        <td>
                            <strong>{{ $booking->busRoute->route }}</strong><br>
                            <small class="text-muted">Bus: {{ $booking->busRoute->bus_number }}</small>
                        </td>
                        <td>{{ $booking->travel_date->format('M j, Y') }}</td>
                        <td>
                            <span class="badge bg-info">{{ $booking->seats_booked }}</span>
                        </td>
                        <td>LKR {{ number_format($booking->total_amount, 2) }}</td>
                        <td>
                            <span class="status-badge status-{{ $booking->payment_status }}">
                                {{ ucfirst($booking->payment_status) }}
                            </span>
                        </td>
                        <td>{{ $booking->created_at->format('M j, Y g:i A') }}</td>
                        <td>
                            <a href="{{ route('admin.booking-details', $booking) }}" 
                               class="btn btn-sm btn-outline-light">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4">
                            <p class="text-muted mb-0">No bookings found</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($bookings->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $bookings->appends(request()->query())->links() }}
        </div>
        @endif

        <!-- Summary Stats -->
        @php
            $completedBookings = \App\Models\Booking::where('payment_status', 'completed')->count();
            $pendingBookings = \App\Models\Booking::where('payment_status', 'pending')->count();
            $totalRevenue = \App\Models\Booking::where('payment_status', 'completed')->sum('total_amount');
            $totalSeats = \App\Models\Booking::sum('seats_booked');
        @endphp
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="text-center p-3" style="background: rgba(40, 167, 69, 0.1); border-radius: 0.5rem;">
                    <h4 class="fw-bold text-success">{{ $completedBookings }}</h4>
                    <small class="text-white">Completed Bookings</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center p-3" style="background: rgba(255, 193, 7, 0.1); border-radius: 0.5rem;">
                    <h4 class="fw-bold text-warning">{{ $pendingBookings }}</h4>
                    <small class="text-white">Pending Bookings</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center p-3" style="background: rgba(168, 220, 24, 0.1); border-radius: 0.5rem;">
                    <h4 class="fw-bold" style="color: #a8dc18;">LKR {{ number_format($totalRevenue, 2) }}</h4>
                    <small class="text-white">Total Revenue</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center p-3" style="background: rgba(28, 141, 221, 0.1); border-radius: 0.5rem;">
                    <h4 class="fw-bold" style="color: #7cbbee;">{{ $totalSeats }}</h4>
                    <small class="text-white">Total Seats Booked</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
