@extends('layouts.app')

@section('title', $vehicle->name . ' - Madushan Travels')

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
    .vehicle-detail-card {
        background: rgba(14, 43, 82, 0.85);
        border-radius: 1.5rem;
        box-shadow: 0 8px 32px rgba(28,102,197,0.13);
        padding: 2rem;
        margin: 150px auto 2rem auto;
        position: relative;
        color: #e3f2fd;
    }
    .vehicle-image {
        border-radius: 1rem;
        box-shadow: 0 8px 32px rgba(28,102,197,0.18);
    }
    .spec-item {
        background: rgba(10,26,47,0.85);
        border-radius: 0.5rem;
        padding: 1rem;
        margin-bottom: 1rem;
        border-left: 4px solid #1976d2;
    }
    .spec-label {
        color: #7cbbee;
        font-weight: 600;
        font-size: 0.9rem;
    }
    .spec-value {
        color: #e3f2fd;
        font-weight: 700;
        font-size: 1.1rem;
    }
    .btn-book-vehicle {
        background: linear-gradient(90deg, #1976d2 0%, #0a1a2f 100%);
        border: none;
        color: #e3f2fd;
        font-weight: bold;
        border-radius: 2rem;
        padding: 1rem 2rem;
        font-size: 1.1rem;
        transition: background 0.2s, transform 0.2s;
    }
    .btn-book-vehicle:hover {
        background: linear-gradient(90deg, #0a1a2f 0%, #1976d2 100%);
        color: #e3f2fd;
        transform: translateY(-2px);
    }
    .price-highlight {
        background: linear-gradient(90deg, #ffc107 0%, #ff8f00 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 2rem;
        font-weight: 800;
    }
</style>
@endsection

@section('content')
    <div class="container">
        <div class="vehicle-detail-card">
            <div class="row">
                <div class="mb-4 col-lg-6">
                    <img src="{{ asset('images/' . $vehicle->image) }}" alt="{{ $vehicle->name }}" class="img-fluid vehicle-image w-100" style="height: 400px; object-fit: cover;">
                </div>
                <div class="col-lg-6">
                    <h1 class="mb-2 fw-bold" style="color: #a8dc18;">{{ $vehicle->name }}</h1>
                    <h3 class="mb-3" style="color: #7cbbee;">{{ $vehicle->model }}</h3>
                    <p class="mb-4 lead">{{ $vehicle->description }}</p>
                    
                    <div class="mb-4 price-highlight">
                        LKR {{ number_format($vehicle->price_per_day, 2) }}/day
                    </div>
                    
                    <div class="mb-4 row">
                        <div class="col-md-6">
                            <div class="spec-item">
                                <div class="spec-label">Vehicle Type</div>
                                <div class="spec-value">{{ ucfirst($vehicle->type) }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="spec-item">
                                <div class="spec-label">Category</div>
                                <div class="spec-value">{{ ucfirst($vehicle->category) }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="spec-item">
                                <div class="spec-label">Capacity</div>
                                <div class="spec-value">{{ $vehicle->capacity }} passengers</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="spec-item">
                                <div class="spec-label">Availability</div>
                                <div class="spec-value">
                                    @if($vehicle->available)
                                        <span class="text-success">Available</span>
                                    @else
                                        <span class="text-danger">Not Available</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="gap-2 d-grid d-md-flex">
                        @if($vehicle->available)
                            <button onclick="showRentalForm()" class="btn btn-book-vehicle flex-fill">Book This Vehicle</button>
                        @else
                            <button class="btn btn-secondary flex-fill" disabled>Currently Unavailable</button>
                        @endif
                        <a href="{{ route('vehicles.index') }}" class="btn btn-outline-light">Back to Vehicles</a>
                    </div>
                </div>
            </div>
            
            <div class="mt-5">
                <h4 class="mb-3 fw-bold" style="color: #7cbbee;">Features & Amenities</h4>
                <div class="row">
                    <div class="col-md-6">
                        <ul class="list-unstyled">
                            <li class="mb-2">✅ Air Conditioning</li>
                            <li class="mb-2">✅ Comfortable Seating</li>
                            <li class="mb-2">✅ Professional Driver</li>
                            <li class="mb-2">✅ GPS Navigation</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-unstyled">
                            <li class="mb-2">✅ Insurance Coverage</li>
                            <li class="mb-2">✅ 24/7 Support</li>
                            <li class="mb-2">✅ Fuel Efficient</li>
                            <li class="mb-2">✅ Safety Equipment</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="p-3 mt-4" style="background: rgba(255,193,7,0.1); border-radius: 0.5rem; border-left: 4px solid #ffc107;">
                <h6 class="mb-2 fw-bold text-warning">Booking Information:</h6>
                <ul class="mb-0" style="font-size: 0.9rem;">
                    <li>Minimum rental period: 1 day</li>
                    <li>Driver included in the price</li>
                    <li>Fuel costs may apply depending on distance</li>
                    <li>Contact us for long-term rental discounts</li>
                    <li>Advance booking recommended</li>
                </ul>
            </div>
        </div>

        <!-- Rental Booking Form -->
        <div id="rentalFormSection" style="display: none;" class="mt-5">
            <div class="vehicle-detail-card">
                <h3 class="mb-4 fw-bold" style="color: #a8dc18;">Book This Vehicle</h3>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('vehicle-rentals.store') }}" method="POST" id="rentalForm">
                    @csrf
                    <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-white">Full Name *</label>
                                <input type="text" class="form-control" name="customer_name" required value="{{ old('customer_name') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-white">Email</label>
                                <input type="email" class="form-control" name="customer_email" value="{{ old('customer_email') }}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-white">Phone Number</label>
                                <input type="tel" class="form-control" name="customer_phone" value="{{ old('customer_phone') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-white">Daily Rate</label>
                                <input type="text" class="form-control" value="LKR {{ number_format($vehicle->price_per_day, 2) }}" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-white">Rental Start Date *</label>
                                <input type="date" class="form-control" name="rental_start_date" required
                                       min="{{ date('Y-m-d') }}" value="{{ old('rental_start_date') }}"
                                       onchange="calculateTotal()">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-white">Rental End Date *</label>
                                <input type="date" class="form-control" name="rental_end_date" required
                                       min="{{ date('Y-m-d') }}" value="{{ old('rental_end_date') }}"
                                       onchange="calculateTotal()">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white">Special Requirements</label>
                        <textarea class="form-control" name="special_requirements" rows="3"
                                  placeholder="Any special requirements or notes...">{{ old('special_requirements') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <div class="p-3" style="background: rgba(168,220,24,0.1); border-radius: 0.5rem; border-left: 4px solid #a8dc18;">
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Rental Days:</strong> <span id="rentalDays">-</span>
                                </div>
                                <div class="col-md-4">
                                    <strong>Daily Rate:</strong> LKR {{ number_format($vehicle->price_per_day, 2) }}
                                </div>
                                <div class="col-md-4">
                                    <strong>Total Amount:</strong> <span id="totalAmount">LKR 0.00</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h5 class="mb-3 fw-bold" style="color: #7cbbee;">Payment Information</h5>
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label text-white">Card Number *</label>
                                <input type="text" class="form-control" name="card_number" required
                                       maxlength="19" placeholder="1234 5678 9012 3456"
                                       oninput="formatCardNumber(this)">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label text-white">CVV *</label>
                                <input type="password" class="form-control" name="cvv" required
                                       maxlength="4" placeholder="123">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-white">Expiry Date *</label>
                                <input type="text" class="form-control" name="expiry_date" required
                                       maxlength="5" placeholder="MM/YY" oninput="formatExpiryDate(this)">
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex">
                        <button type="submit" class="btn btn-book-vehicle flex-fill">Pay & Book Vehicle</button>
                        <button type="button" onclick="hideRentalForm()" class="btn btn-outline-light">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
let dailyRate = {{ $vehicle->price_per_day }};

function showRentalForm() {
    document.getElementById('rentalFormSection').style.display = 'block';
    document.getElementById('rentalFormSection').scrollIntoView({behavior: 'smooth'});
}

function hideRentalForm() {
    document.getElementById('rentalFormSection').style.display = 'none';
}

function calculateTotal() {
    const startDate = document.querySelector('input[name="rental_start_date"]').value;
    const endDate = document.querySelector('input[name="rental_end_date"]').value;

    if (startDate && endDate) {
        const start = new Date(startDate);
        const end = new Date(endDate);

        if (end > start) {
            const timeDiff = end.getTime() - start.getTime();
            const daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) + 1;
            const total = daysDiff * dailyRate;

            document.getElementById('rentalDays').textContent = daysDiff;
            document.getElementById('totalAmount').textContent = `LKR ${total.toFixed(2)}`;
        } else {
            document.getElementById('rentalDays').textContent = '-';
            document.getElementById('totalAmount').textContent = 'LKR 0.00';
        }
    }
}

function formatCardNumber(input) {
    let value = input.value.replace(/\D/g, '');
    value = value.substring(0, 16);
    input.value = value.replace(/(\d{4})(?=\d)/g, '$1 ').trim();
}

function formatExpiryDate(input) {
    let value = input.value.replace(/\D/g, '');
    if (value.length >= 2) {
        value = value.substring(0, 2) + '/' + value.substring(2, 4);
    }
    input.value = value;
}
</script>
@endsection
