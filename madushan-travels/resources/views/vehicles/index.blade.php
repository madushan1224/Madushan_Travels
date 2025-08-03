@extends('layouts.app')

@section('title', 'Rent Vehicle - Madushan Travels')

@section('additional-styles')
<style>
    body {
        display: flex;
        flex-direction: column;
    }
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
    main, .container, .hero-section, .card {
        position: relative;
        z-index: 1;
    }
    .card.embossed {
        background: #0b205b;
        backdrop-filter: blur(8px) saturate(160%);
        -webkit-backdrop-filter: blur(8px) saturate(160%);
        border-radius: 1.5rem;
        border: 2px solid rgba(33, 150, 243, 0.35);
        box-shadow: 0 8px 32px 0 rgba(28,102,197,0.18), 0 2px 8px 0 rgba(0,0,0,0.12);
        color: #0b1457;
        transition: box-shadow 0.3s cubic-bezier(.4,0,.2,1), transform 0.3s cubic-bezier(.4,0,.2,1), border 0.3s, background 0.3s;
    }
    .card.embossed:hover, .card.embossed:focus-within {
        box-shadow: 0 16px 48px 0 rgba(33,150,243,0.28), 0 8px 32px 0 rgba(28,102,197,0.22);
        border: 2.5px solid #1976d2;
        background: rgba(28, 102, 197, 0.28);
        transform: scale(1.07);
        z-index: 3;
    }
    .card.embossed .card-title, .card.embossed .fw-bold {
        color: #a8dc18 !important;
    }
    .card.embossed .text-secondary {
        color: #7cbbee !important;
    }
    .card.embossed .btn-danger, .card.embossed .btn-primary {
        background: linear-gradient(90deg, #1976d2 0%, #0a1a2f 100%);
        color: #e3f2fd;
        border: none;
    }
    .card.embossed .btn-danger:hover, .card.embossed .btn-primary:hover {
        background: linear-gradient(90deg, #0a1a2f 0%, #1976d2 100%);
        color: #e3f2fd;
    }
    html, body {
        height: 100%;
    }
    body {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
    main {
        flex: 1 0 auto;
    }
</style>
@endsection

@section('content')
    <main>
    <section id="home" class="p-0 text-white hero-section position-relative min-vh-100 d-flex align-items-center justify-content-center" style="overflow:hidden;">
        <video autoplay loop muted playsinline class="top-0 position-absolute start-0 w-100 h-100 object-fit-cover" style="z-index:0;object-fit:cover;min-width:100vw;min-height:100vh;">
            <source src="{{ asset('images/rentVedio.mp4') }}" type="video/mp4">
        </video>
    </section>
    <div class="container my-5">
        <h1 class="mb-4 text-center text-white display-3 fw-bold text-uppercase letter-spacing-2" style="letter-spacing: 2px; text-shadow: 2px 4px 16px #000, 0 2px 8px #1c8ddd; font-family: 'Montserrat', 'Segoe UI', Arial, sans-serif; font-size: 2.2rem;">Find your vehicle</h1>
        
        @foreach($vehiclesByType as $type => $vehicles)
            <h1 class="mb-4 display-4 fw-bold text-start" style="font-family: 'Pacifico', 'Montserrat', cursive, 'Segoe UI', Arial, sans-serif; font-size: 2.1rem; color: #00e0ff; letter-spacing: 1.5px; text-shadow: 1px 2px 8px #0a1a2f, 0 1px 4px #1976d2;">
                {{ $type }}{{ $type === 'bus' ? 'es' : 's' }}
            </h1>
            <div class="mb-5 row row-cols-1 row-cols-md-3 g-4 justify-content-center">
                @foreach($vehicles as $vehicle)
                    <div class="col d-flex align-items-stretch">
                        <div class="overflow-hidden border-0 shadow card h-100 rounded-4 embossed position-relative">
                            <img src="{{ asset('images/' . $vehicle->image) }}" class="card-img-top position-relative" alt="{{ $vehicle->name }}" style="height:220px;object-fit:cover;z-index:1;">
                            <div class="text-center card-body position-relative" style="z-index:1;">
                                <h3 class="card-title fw-bold">{{ $vehicle->name }}</h3>
                                <h6 style="color: #1976d2;">{{ $vehicle->model }}</h6>
                                <p class="card-text text-secondary">{{ $vehicle->description }}</p>
                                <p class="fw-bold text-warning">LKR {{ number_format($vehicle->price_per_day, 2) }}/day</p>
                                <a href="{{ route('vehicles.show', $vehicle) }}" class="px-4 btn btn-danger rounded-pill">View Details</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
        
        <div class="container my-5 text-center">
            <h2 class="mb-4 text-white fw-bold">Ready to book your vehicle?</h2>
            <p class="mb-4 text-secondary">Contact us today to reserve your ride and enjoy a comfortable journey with Madushan Travels.</p>
            <a href="{{ route('contact.index') }}" class="px-5 btn btn-primary rounded-pill">Contact Us</a>         
        </div>
    </div>
    </main>
@endsection
