@extends('layouts.app')

@section('title', 'Admin Dashboard - Madushan Travels')

@section('additional-styles')
<style>
    body::before {
        content: '';
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        z-index: 0;
        background: rgba(24, 40, 72, 0.35);
        backdrop-filter: blur(8px) saturate(160%);
        -webkit-backdrop-filter: blur(8px) saturate(160%);
        pointer-events: none;
    }
    .dashboard-container {
        margin-top: 150px;
        position: relative;
        z-index: 1;
    }
    .dashboard-card {
        background: rgba(14, 43, 82, 0.85);
        border-radius: 1rem;
        box-shadow: 0 4px 16px rgba(28,102,197,0.13);
        padding: 1.5rem;
        color: #e3f2fd;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .dashboard-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(28,102,197,0.18);
    }
    .stats-number {
        font-size: 2.5rem;
        font-weight: 700;
        color: #a8dc18;
    }
    .stats-label {
        color: #7cbbee;
        font-size: 1rem;
        font-weight: 500;
    }
    .quick-action-btn {
        background: linear-gradient(90deg, #1976d2 0%, #0a1a2f 100%);
        border: none;
        color: #e3f2fd;
        font-weight: bold;
        border-radius: 1rem;
        padding: 1rem;
        transition: background 0.2s, transform 0.2s;
        text-decoration: none;
        display: block;
        text-align: center;
    }
    .quick-action-btn:hover {
        background: linear-gradient(90deg, #0a1a2f 0%, #1976d2 100%);
        color: #e3f2fd;
        transform: translateY(-2px);
    }
</style>
@endsection

@section('content')
    <div class="container dashboard-container">
        <h1 class="mb-4 text-center fw-bold" style="color: #a8dc18;">Admin Dashboard</h1>
        <p class="mb-5 text-center" style="color: #7cbbee;">Welcome back, {{ Auth::user()->name }}! Here's an overview of your travel business.</p>

        <!-- Statistics Cards -->
        <div class="mb-5 row">
            <div class="mb-3 col-md-3">
                <div class="text-center dashboard-card">
                    <div class="stats-number">{{ \App\Models\Vehicle::count() }}</div>
                    <div class="stats-label">Total Vehicles</div>
                </div>
            </div>
            <div class="mb-3 col-md-3">
                <div class="text-center dashboard-card">
                    <div class="stats-number">{{ \App\Models\Vehicle::available()->count() }}</div>
                    <div class="stats-label">Available Vehicles</div>
                </div>
            </div>
            <div class="mb-3 col-md-3">
                <div class="text-center dashboard-card">
                    <div class="stats-number">{{ \App\Models\Booking::where('payment_status', 'completed')->count() }}</div>
                    <div class="stats-label">Total Bookings</div>
                </div>
            </div>
            <div class="mb-3 col-md-3">
                <div class="text-center dashboard-card">
                    <div class="stats-number">{{ \App\Models\Contact::unread()->count() }}</div>
                    <div class="stats-label">Unread Messages</div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mb-5 row">
            <div class="col-12">
                <h3 class="mb-3 fw-bold" style="color: #7cbbee;">Quick Actions</h3>
            </div>
            <div class="mb-3 col-md-3">
                <a href="{{ route('vehicles.create') }}" class="quick-action-btn">
                    <i class="mb-2 bi bi-plus-circle" style="font-size: 2rem;"></i><br>
                    Add New Vehicle
                </a>
            </div>
            <div class="mb-3 col-md-3">
                <a href="{{ route('vehicles.index') }}" class="quick-action-btn">
                    <i class="mb-2 bi bi-car-front" style="font-size: 2rem;"></i><br>
                    Manage Vehicles
                </a>
            </div>
            <div class="mb-3 col-md-3">
                <a href="{{ route('contact.admin') }}" class="quick-action-btn">
                    <i class="mb-2 bi bi-envelope" style="font-size: 2rem;"></i><br>
                    View Messages
                </a>
            </div>
            <div class="mb-3 col-md-3">
                <a href="{{ route('admin.bookings') }}" class="quick-action-btn">
                    <i class="mb-2 bi bi-bus-front" style="font-size: 2rem;"></i><br>
                    Manage Bookings
                </a>
            </div>
        </div>
        <div class="row">
            <div class="mb-3 col-md-3">
                <a href="{{ route('admin.rentals') }}" class="quick-action-btn">
                    <i class="mb-2 bi bi-car-front-fill" style="font-size: 2rem;"></i><br>
                    Manage Rentals
                </a>
            </div>
            <div class="mb-3 col-md-3">
                <a href="{{ route('bookings.index') }}" class="quick-action-btn">
                    <i class="mb-2 bi bi-calendar-check" style="font-size: 2rem;"></i><br>
                    View Bookings
                </a>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="row">
            <div class="mb-4 col-md-4">
                <div class="dashboard-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0 fw-bold" style="color: #a8dc18;">Vehicle Rentals</h5>
                        <a href="{{ route('admin.rentals') }}" class="btn btn-sm btn-outline-light">View All</a>
                    </div>
                    @php
                        $recentRentals = \App\Models\VehicleRental::with('vehicle')->latest()->take(10)->get();
                    @endphp
                    <div style="max-height: 300px; overflow-y: auto; padding-right: 5px;">
                        @forelse($recentRentals as $rental)
                            <div class="pb-2 mb-2 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                                <div>
                                    <strong>{{ $rental->customer_name }}</strong><br>
                                    <small>{{ $rental->vehicle->name }}</small><br>
                                    <span class="badge bg-info">{{ $rental->rental_days }} days</span>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-success">{{ ucfirst($rental->status) }}</span><br>
                                    <small>{{ $rental->created_at->format('M j') }}</small>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted">No rentals found</p>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="mb-4 col-md-4">
                <div class="dashboard-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0 fw-bold" style="color: #a8dc18;">Bus Bookings</h5>
                        <a href="{{ route('admin.bookings') }}" class="btn btn-sm btn-outline-light">View All</a>
                    </div>
                    @php
                        $recentBookings = \App\Models\Booking::with('busRoute')->latest()->take(10)->get();
                    @endphp
                    <div style="max-height: 300px; overflow-y: auto; padding-right: 5px;">
                        @forelse($recentBookings as $booking)
                            <div class="pb-2 mb-2 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                                <div>
                                    <strong>{{ $booking->customer_name }}</strong><br>
                                    <small>{{ $booking->busRoute->route }}</small><br>
                                    <span class="badge bg-info">Seats: {{ $booking->seats_booked ?? '-' }}</span>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-success">{{ ucfirst($booking->payment_status) }}</span><br>
                                    <small>{{ $booking->created_at->format('M j') }}</small>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted">No bookings found</p>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="mb-4 col-md-4">
                <div class="dashboard-card">
                    <h5 class="mb-3 fw-bold" style="color: #a8dc18;">Recent Messages</h5>
                    @php
                        $recentContacts = \App\Models\Contact::latest()->take(5)->get();
                    @endphp
                    @forelse($recentContacts as $contact)
                        <div class="pb-2 mb-2 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                            <div>
                                <strong>{{ $contact->name }}</strong><br>
                                <small>{{ Str::limit($contact->subject, 30) }}</small>
                            </div>
                            <div class="text-end">
                                @if($contact->replied_at)
                                    <span class="badge bg-info">Replied</span>
                                @elseif($contact->is_read)
                                    <span class="badge bg-success">Read</span>
                                @else
                                    <span class="badge bg-warning text-dark">Unread</span>
                                @endif
                                <br>
                                <small>{{ $contact->created_at->format('M j') }}</small>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">No recent messages</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
