@extends('layouts.app')

@section('title', 'Bus Booking - Madushan Travels')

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
    .hero-section {
        background-size: cover;
        background-position: center;
        transition: background-image 0.7s cubic-bezier(.4,0,.2,1);
        min-height: 100vh;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .hero-section .overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(10,26,47,0.55);
        backdrop-filter: blur(6px) saturate(120%);
        z-index: 1;
    }
    .booking-hero-content {
        position: relative;
        z-index: 2;
        color: #fff;
        text-align: center;
    }
    .booking-form-card {
        background: rgba(14, 43, 82, 0.85);
        border-radius: 1.5rem;
        box-shadow: 0 6px 32px rgba(28,102,197,0.13);
        padding: 2.5rem 2rem 2rem 2rem;
        max-width: 540px;
        margin: -100px auto 2rem auto;
        position: relative;
        color: #e3f2fd;
    }
    .form-label {
        font-weight: 500;
        color: #7cbbee;
    }
    .btn-book {
        background: linear-gradient(90deg, #1976d2 0%, #0a1a2f 100%);
        border: none;
        color: #e3f2fd;
        font-weight: bold;
        border-radius: 2rem;
        padding-left: 2rem;
        padding-right: 2rem;
        box-shadow: 0 2px 8px #1976d233;
        transition: background 0.2s;
    }
    .btn-book:hover {
        background: linear-gradient(90deg, #0a1a2f 0%, #1976d2 100%);
        color: #e3f2fd;
    }
    main.container {
        min-height: 60vh;
    }
    .table {
        background: rgba(10,26,47,0.18);
        color: #e3f2fd;
        border-radius: 1.2rem;
        overflow: hidden;
        backdrop-filter: blur(8px) saturate(120%);
        box-shadow: 0 4px 24px rgba(28,102,197,0.10);
    }
    .table thead {
        background: linear-gradient(90deg, rgba(25,118,210,0.32) 0%, rgba(10,26,47,0.32) 100%);
        color: #fff;
        backdrop-filter: blur(4px) saturate(120%);
    }
    .table-bordered th, .table-bordered td {
        border-color: #1976d2;
        background: transparent !important;
    }
    .table-hover tbody tr:hover {
        background: rgba(28,102,197,0.13) !important;
    }
</style>
@endsection

@section('content')
    <section class="hero-section position-relative d-flex align-items-center justify-content-center text-white" style="background-image: url('{{ asset('images/bus.jpg') }}');">
        <div class="overlay"></div>
        <div class="booking-hero-content">
            <h1 class="display-4 fw-bold mb-2 text-warning text-uppercase" style="text-shadow: 0 2px 12px #000; letter-spacing: 2px;">Book Your Bus</h1>
            <p class="lead mb-2" style="text-shadow: 0 1px 8px #000;">
                Fast, safe, and comfortable travel across Sri Lanka
            </p>
        </div>
    </section>
    
    <section class="container mt-5">
        <div class="mx-auto mt-3 p-3 p-md-4 bg-white bg-opacity-75 rounded-4 shadow-sm" style="max-width: 600px;">
            <h5 class="fw-bold text-dark mb-2">How to use this page:</h5>
            <ol class="text-dark text-start mb-0" style="font-size: 1.08rem;">
                <li>Browse the table below to view all available highway bus routes, departure/arrival times, and highways used.</li>
                <li>Click the <span class="badge bg-warning text-dark">Book</span> button next to your preferred route and time.</li>
                <li>The booking form will appear below the table, pre-filled with your selected route and time.</li>
                <li>Fill in your journey date, number of seats, bus type, and your contact details.</li>
                <li>Click <span class="badge bg-warning text-dark">Book Now</span> to complete your reservation.</li>
            </ol>
            <div class="text-dark mt-2" style="font-size: 0.98rem;">
                <span class="fw-semibold">Tip:</span> You can only book one route at a time. For another booking, simply select a different route from the table.
            </div>
        </div>
    </section>
    
    <main class="container">
        <div class="my-5">
            <h2 class="fw-bold text-center text-dark mb-4">Available Highway Bus Routes & Times</h2>
            
            <!-- Date Filter -->
            <div class="mb-3">
                <label class="form-label text-white">Select Date to View Availability:</label> 
                <input type="date" id="busDateFilter" class="form-control" style="max-width:220px;display:inline-block;margin-left:10px;" min="{{ date('Y-m-d') }}">
            </div>
            
            <div class="table-responsive mb-5">
                <table class="table table-bordered table-hover align-middle shadow-sm rounded-4">
                    <thead class="table-warning text-dark">
                        <tr>
                            <th>Bus No</th>
                            <th>Route</th>
                            <th>Departure</th>
                            <th>Arrival</th>
                            <th>Highway</th>
                            <th>Frequency</th>
                            <th>Price</th>
                            <th>Available Seats</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="bus-table-body">
                        @foreach($busRoutes as $route)
                        <tr>
                            <td>{{ $route->bus_number }}</td>
                            <td>{{ $route->route }}</td>
                            <td>{{ $route->departure_time }}</td>
                            <td>{{ $route->arrival_time }}</td>
                            <td>{{ $route->highway }}</td>
                            <td>{{ $route->frequency }}</td>
                            <td>LKR {{ number_format($route->price_per_seat, 2) }}</td>
                            <td id="seats-{{ $route->id }}">{{ $route->total_seats }}</td>
                            <td><button class="btn btn-sm btn-warning rounded-pill px-3 fw-semibold" onclick="showBookingForm({{ $route->id }}, '{{ $route->bus_number }}', '{{ $route->route }}', {{ $route->price_per_seat }})">Book</button></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div id="bookingFormSection"></div>
    </main>
@endsection

@section('scripts')
<script>
// Update available seats when date changes
document.getElementById('busDateFilter').addEventListener('change', function() {
    const selectedDate = this.value;
    if (!selectedDate) {
        // Reset to default seats if no date selected
        @foreach($busRoutes as $route)
        document.getElementById('seats-{{ $route->id }}').textContent = '{{ $route->total_seats }}';
        @endforeach
        return;
    }

    // Update seats for each route
    @foreach($busRoutes as $route)
    fetch(`{{ route('api.available-seats') }}?bus_route_id={{ $route->id }}&date=${selectedDate}`)
        .then(response => response.json())
        .then(data => {
            const seatsElement = document.getElementById('seats-{{ $route->id }}');
            seatsElement.textContent = data.available_seats;

            // Change color based on availability
            if (data.available_seats === 0) {
                seatsElement.className = 'text-danger fw-bold';
                seatsElement.textContent = 'Sold Out';
            } else if (data.available_seats <= 5) {
                seatsElement.className = 'text-warning fw-bold';
            } else {
                seatsElement.className = 'text-success fw-bold';
            }
        })
        .catch(error => console.error('Error:', error));
    @endforeach
});

// Show booking form
function showBookingForm(routeId, busNumber, route, pricePerSeat) {
    const selectedDate = document.getElementById('busDateFilter').value;

    if (!selectedDate) {
        alert('Please select a travel date first.');
        document.getElementById('busDateFilter').focus();
        return;
    }

    document.getElementById('bookingFormSection').innerHTML = `
        <div class="booking-form-card shadow-lg">
            <h2 class="fw-bold mb-4 text-center text-white">Bus Booking & Payment</h2>
            <form action="{{ route('bookings.store') }}" method="POST" id="busBookingForm">
                @csrf
                <input type="hidden" name="bus_route_id" value="${routeId}">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Route</label>
                        <input type="text" class="form-control" value="${route}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Bus Number</label>
                        <input type="text" class="form-control" value="${busNumber}" readonly>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Date of Journey</label>
                        <input type="date" class="form-control" name="travel_date" value="${selectedDate}" min="{{ date('Y-m-d') }}" required onchange="updateTotalAmount()">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Number of Seats</label>
                        <input type="number" class="form-control" name="seats_booked" min="1" max="10" value="1" required onchange="updateTotalAmount()">
                    </div>
                </div>
                <div class="mb-3">
                    <div class="alert alert-info">
                        <strong>Price per seat:</strong> LKR ${pricePerSeat.toFixed(2)}<br>
                        <strong>Total amount:</strong> <span id="totalAmount">LKR ${pricePerSeat.toFixed(2)}</span>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" class="form-control" name="customer_name" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Email (Optional)</label>
                        <input type="email" class="form-control" name="customer_email">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone (Optional)</label>
                        <input type="tel" class="form-control" name="customer_phone">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Card Number</label>
                    <input type="text" class="form-control" name="card_number" required maxlength="19" placeholder="1234 5678 9012 3456" oninput="formatCardNumber(this)">
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Expiry Date</label>
                        <input type="text" class="form-control" name="expiry_date" placeholder="MM/YY" required maxlength="5" oninput="formatExpiryDate(this)">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">CVV</label>
                        <input type="password" class="form-control" name="cvv" required maxlength="4" placeholder="CVV">
                    </div>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-book btn-lg">Pay & Book</button>
                </div>
            </form>
        </div>`;

    // Set up the price calculation
    window.currentPricePerSeat = pricePerSeat;

    document.getElementById('bookingFormSection').scrollIntoView({behavior: 'smooth'});
}

// Update total amount calculation
function updateTotalAmount() {
    const seatsInput = document.querySelector('input[name="seats_booked"]');
    if (seatsInput && window.currentPricePerSeat) {
        const seats = parseInt(seatsInput.value) || 1;
        const total = seats * window.currentPricePerSeat;
        document.getElementById('totalAmount').textContent = `LKR ${total.toFixed(2)}`;
    }
}

// Card number formatting
function formatCardNumber(input) {
    let value = input.value.replace(/\D/g, '');
    value = value.substring(0, 16);
    input.value = value.replace(/(\d{4})(?=\d)/g, '$1 ').trim();
}

// Expiry date formatting
function formatExpiryDate(input) {
    let value = input.value.replace(/\D/g, '');
    if (value.length >= 2) {
        value = value.substring(0, 2) + '/' + value.substring(2, 4);
    }
    input.value = value;
}
</script>
@endsection
