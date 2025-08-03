@extends('layouts.app')

@section('title', 'Manage Vehicle Rentals')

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
    
    .rental-table {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 0.5rem;
        overflow: hidden;
    }
    
    .rental-table th {
        background: rgba(168, 220, 24, 0.2);
        color: white;
        font-weight: 600;
        border: none;
        padding: 1rem 0.75rem;
    }
    
    .rental-table td {
        background: rgba(255, 255, 255, 0.02);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 0.75rem;
        vertical-align: middle;
    }
    
    .rental-table tbody tr:hover {
        background: rgba(255, 255, 255, 0.1);
    }
    
    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.8rem;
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
</style>
@endsection

@section('content')
<div class="container">
    <div class="admin-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold" style="color: #a8dc18;">Manage Vehicle Rentals</h1>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-light">Back to Dashboard</a>
        </div>

        <!-- Filters -->
        <div class="filter-card">
            <form method="GET" action="{{ route('admin.rentals') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label text-white">Search</label>
                    <input type="text" class="form-control" name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Customer name or rental reference">
                </div>
                <div class="col-md-3">
                    <label class="form-label text-white">Status</label>
                    <select class="form-select" name="status">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filter</button>
                    <a href="{{ route('admin.rentals') }}" class="btn btn-outline-light">Clear</a>
                </div>
            </form>
        </div>

        <!-- Rentals Table -->
        <div class="rental-table">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Customer</th>
                        <th>Vehicle</th>
                        <th>Rental Period</th>
                        <th>Days</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Booked On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rentals as $rental)
                    <tr>
                        <td>
                            <strong>{{ $rental->rental_reference }}</strong>
                        </td>
                        <td>
                            <div>
                                <strong>{{ $rental->customer_name }}</strong><br>
                                @if($rental->customer_email)
                                    <small class="text-muted">{{ $rental->customer_email }}</small><br>
                                @endif
                                @if($rental->customer_phone)
                                    <small class="text-muted">{{ $rental->customer_phone }}</small>
                                @endif
                            </div>
                        </td>
                        <td>
                            <strong>{{ $rental->vehicle->name }}</strong><br>
                            <small class="text-muted">{{ $rental->vehicle->model }}</small>
                        </td>
                        <td>
                            <div>
                                <strong>{{ $rental->rental_start_date->format('M j') }}</strong> - 
                                <strong>{{ $rental->rental_end_date->format('M j, Y') }}</strong>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $rental->rental_days }}</span>
                        </td>
                        <td>LKR {{ number_format($rental->total_amount, 2) }}</td>
                        <td>
                            <span class="status-badge status-{{ $rental->status }}">
                                {{ ucfirst($rental->status) }}
                            </span>
                        </td>
                        <td>{{ $rental->created_at->format('M j, Y g:i A') }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.rental-details', $rental) }}"
                                   class="btn btn-sm btn-outline-light">View</a>
                                
                                @if($rental->status !== 'completed' && $rental->status !== 'cancelled')
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-warning dropdown-toggle" 
                                            type="button" data-bs-toggle="dropdown">
                                        Status
                                    </button>
                                    <ul class="dropdown-menu">
                                        @if($rental->status === 'pending')
                                            <li><a class="dropdown-item" href="#" onclick="updateStatus('{{ $rental->id }}', 'confirmed')">Confirm</a></li>
                                        @endif
                                        @if($rental->status === 'confirmed')
                                            <li><a class="dropdown-item" href="#" onclick="updateStatus('{{ $rental->id }}', 'active')">Mark Active</a></li>
                                        @endif
                                        @if($rental->status === 'active')
                                            <li><a class="dropdown-item" href="#" onclick="updateStatus('{{ $rental->id }}', 'completed')">Complete</a></li>
                                        @endif
                                        <li><a class="dropdown-item text-danger" href="#" onclick="updateStatus('{{ $rental->id }}', 'cancelled')">Cancel</a></li>
                                    </ul>
                                </div>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4">
                            <p class="text-muted mb-0">No rentals found</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($rentals->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $rentals->appends(request()->query())->links() }}
        </div>
        @endif

        <!-- Summary Stats -->
        @php
            $confirmedRentals = \App\Models\VehicleRental::where('status', 'confirmed')->count();
            $activeRentals = \App\Models\VehicleRental::where('status', 'active')->count();
            $totalRevenue = \App\Models\VehicleRental::whereIn('status', ['confirmed', 'active', 'completed'])->sum('total_amount');
            $totalDays = \App\Models\VehicleRental::whereIn('status', ['confirmed', 'active', 'completed'])->sum('rental_days');
        @endphp
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="text-center p-3" style="background: rgba(40, 167, 69, 0.1); border-radius: 0.5rem;">
                    <h4 class="fw-bold text-success">{{ $confirmedRentals }}</h4>
                    <small class="text-white">Confirmed Rentals</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center p-3" style="background: rgba(0, 123, 255, 0.1); border-radius: 0.5rem;">
                    <h4 class="fw-bold text-primary">{{ $activeRentals }}</h4>
                    <small class="text-white">Active Rentals</small>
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
                    <h4 class="fw-bold" style="color: #7cbbee;">{{ $totalDays }}</h4>
                    <small class="text-white">Total Rental Days</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Status Update Form -->
<form id="statusUpdateForm" method="POST" style="display: none;">
    @csrf
    @method('PATCH')
    <input type="hidden" name="status" id="newStatus">
</form>

@endsection

@section('scripts')
<script>
function updateStatus(rentalId, status) {
    if (confirm(`Are you sure you want to change the status to ${status}?`)) {
        const form = document.getElementById('statusUpdateForm');
        form.action = `{{ url('/admin/rentals') }}/${rentalId}/status`;
        document.getElementById('newStatus').value = status;
        form.submit();
    }
}
</script>
@endsection
