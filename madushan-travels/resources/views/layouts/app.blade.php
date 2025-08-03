<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Madushan Travels')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background: linear-gradient(135deg, #1c66c5 0%, #1d1d56 100%);
            min-height: 100vh;
            color: #e3f2fd;
        }
        .navbar {
            font-family: 'Montserrat', 'Segoe UI', Arial, sans-serif;
            font-size: 1.13rem;
            letter-spacing: 0.5px;
            background: linear-gradient(180deg, rgba(9,9,36,0.98) 0%, rgba(24,24,27,0.92) 60%, rgba(24,24,27,0.0) 100%) !important;
            box-shadow: 0 2px 12px rgba(25, 118, 210, 0.12);
        }
        .navbar .nav-link.active, .navbar .nav-link.bg-highlight {
            background: rgba(33, 150, 243, 0.22) !important;
            color: #fff !important;
            border-radius: 2rem;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(32, 73, 106, 0.07);
            letter-spacing: 1px;
        }
        .navbar .nav-link {
            transition: background 0.2s, color 0.2s;
            color: #7cbbee !important;
            font-weight: 600;
            padding-left: 1.2rem;
            padding-right: 1.2rem;
        }
        .navbar .nav-link:hover {
            background: rgba(33, 150, 243, 0.32);
            color: #00e0ff !important;
        }
        .hero-logo {
            box-shadow: 0 4px 24px rgba(25,118,210,0.12);
        }
        .hero-section {
            background-size: cover;
            background-position: center;
            transition: background-image 0.7s cubic-bezier(.4,0,.2,1);
        }
        .btn-primary {
            background: linear-gradient(90deg, #1976d2 0%, #0a1a2f 100%);
            border: none;
            color: #e3f2fd;
            font-weight: bold;
        }
        .btn-primary:hover {
            background: linear-gradient(90deg, #0a1a2f 0%, #1976d2 100%);
            color: #e3f2fd;
        }
        .footer {
            background: linear-gradient(90deg, #18181b 0%, #1976d2 100%);
            color: #e3f2fd;
        }
        .card {
            background: #0b205b;
            backdrop-filter: blur(8px) saturate(160%);
            -webkit-backdrop-filter: blur(8px) saturate(160%);
            border-radius: 1.5rem;
            border: 2px solid rgba(33, 150, 243, 0.35);
            box-shadow: 0 8px 32px 0 rgba(28,102,197,0.18), 0 2px 8px 0 rgba(0,0,0,0.12);
            color: #0b1457;
            transition: box-shadow 0.3s cubic-bezier(.4,0,.2,1), transform 0.3s cubic-bezier(.4,0,.2,1), border 0.3s, background 0.3s;
        }
        .card:hover, .card:focus-within {
            box-shadow: 0 16px 48px 0 rgba(33,150,243,0.28), 0 8px 32px 0 rgba(28,102,197,0.22);
            border: 2.5px solid #1976d2;
            background: rgba(28, 102, 197, 0.28);
            transform: scale(1.07);
            z-index: 3;
        }
        .card .fs-1, .card .text-warning {
            color: #7cbbee !important;
            text-shadow: 0 2px 8px #0a1a2f, 0 1px 0 #1976d2;
        }
        .card .fw-bold, .card .text-dark {
            color: #a8dc18 !important;
        }
        .card .text-secondary {
            color: #7cbbee !important;
        }
        .card .btn-warning, .card .btn-primary {
            background: linear-gradient(90deg, #1976d2 0%, #0a1a2f 100%);
            color: #1976d2 0%;
            border: none;
        }
        .card .btn-warning:hover, .card .btn-primary:hover {
            background: linear-gradient(90deg, #0a1a2f 0%, #1976d2 100%);
            color:#1976d2 0%;
        }
        .btn-glass-login-nav {
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: #ffffff;
            transition: background 0.3s, transform 0.3s;
        }
        .btn-glass-login-nav:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
        .btn-glass-login {
            background: linear-gradient(90deg, #1976d2 0%, #0a1a2f 100%);
            border: none;
            color: #e3f2fd;
            font-weight: bold;
            border-radius: 1.5rem;
            padding: 0.75rem 1.5rem;
            width: 100%;
            transition: background 0.3s, transform 0.3s;
        }
        .btn-glass-login:hover {
            background: linear-gradient(90deg, #0a1a2f 0%, #1976d2 100%);
            transform: translateY(-2px);
        }
        .modal-content {
            background: rgba(14, 43, 82, 0.92);
            border-radius: 1.5rem;
            box-shadow: 0 8px 32px rgba(28,102,197,0.13);
            color: #e3f2fd;
        }
        .modal-header {
            border-bottom: 0;
        }
        .modal-title {
            color: #7cbbee;
        }
        .form-label {
            color: #e3f2fd;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 0.5rem;
            color: #ffffff;
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: #1976d2;
            box-shadow: 0 0 0 0.2rem rgba(25, 118, 210, 0.25);
        }
        .btn-close-white {
            filter: invert(1);
        }
        .dropdown-menu {
            background: rgba(14, 43, 82, 0.95) !important;
            border: 1px solid rgba(255,255,255,0.2) !important;
        }
        .dropdown-item {
            color: #e3f2fd !important;
        }
        .dropdown-item:hover {
            background: rgba(33, 150, 243, 0.22) !important;
            color: #fff !important;
        }
        @yield('additional-styles')
    </style>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-md navbar-light position-absolute w-100 top-0 start-0 z-3" style="background: linear-gradient(90deg, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.2) 100%);">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                    <img src="{{ asset('images/logo.png') }}" alt="Madushan Travels Logo" style="height: 150px; width: 250px; background: none !important; box-shadow: none !important; border: none !important; object-fit: contain; margin-top: -32px; margin-bottom: -32px; padding: 0; display: block;" class="me-2 rounded-circle">
                    <span class="fw-bold text-white">𝕸𝖆𝖉𝖚𝖘𝖍𝖆𝖓 𝖙𝖗𝖆𝖛𝖆𝖑𝖊𝖘</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <ul class="navbar-nav mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'bg-highlight active' : 'text-white' }}" href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('vehicles.*') ? 'bg-highlight active' : 'text-white' }}" href="{{ route('vehicles.index') }}">Rent vehicle</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('bookings.*') ? 'bg-highlight active' : 'text-white' }}" href="{{ route('bookings.index') }}">Highway bus booking</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('contact.*') ? 'bg-highlight active' : 'text-white' }}" href="{{ route('contact.index') }}">Contact Us</a>
                        </li>
                    </ul>
                    @auth
                        <div class="dropdown">
                            <button class="btn btn-glass-login-nav ms-2 px-4 py-2 rounded-pill fw-bold d-flex align-items-center dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="me-2"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16"><path d="M11 10a2 2 0 1 1-4 0 2 2 0 0 1 4 0z"/><path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0 0 14A7 7 0 0 0 8 1zm0 12a5.978 5.978 0 0 1-4.546-2.086c.032-1.986 4.03-3.084 4.546-3.084.516 0 4.514 1.098 4.546 3.084A5.978 5.978 0 0 1 8 13z"/></svg></span>
                                {{ Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('contact.admin') }}">Manage Contacts</a></li>
                                <li><a class="dropdown-item" href="{{ route('vehicles.create') }}">Add Vehicle</a></li>
                                <li><hr class="dropdown-divider" style="border-color: rgba(255,255,255,0.2);"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-glass-login-nav ms-2 px-4 py-2 rounded-pill fw-bold d-flex align-items-center text-decoration-none">
                            <span class="me-2"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16"><path d="M11 10a2 2 0 1 1-4 0 2 2 0 0 1 4 0z"/><path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0 0 14A7 7 0 0 0 8 1zm0 12a5.978 5.978 0 0 1-4.546-2.086c.032-1.986 4.03-3.084 4.546-3.084.516 0 4.514 1.098 4.546 3.084A5.978 5.978 0 0 1 8 13z"/></svg></span>
                            Login
                        </a>
                    @endauth
                </div>
            </div>
        </nav>
    </header>

    @yield('content')

    <footer class="footer text-white py-5" style="background: url('{{ asset('images/indexFooter.jpg') }}') center/cover no-repeat, linear-gradient(90deg, #18181b 0%, #1976d2 100%); position: relative;">
      <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(10,26,47,0.75); z-index: 1;"></div>
      <div class="container text-center position-relative" style="z-index: 2;">
        <div class="row align-items-center mb-3">
          <div class="col-md-4 mb-3 mb-md-0">
            <img src="{{ asset('images/logo.png') }}" alt="Madushan Travels Logo" style="height: 300px; width: 300px; object-fit: contain; background: none; border: none;" class="mb-2">
            <h5 class="fw-bold" style="color: #00e0ff;font-size:x-large;">𝕸𝖆𝖉𝖚𝖘𝖍𝖆𝖓 𝖙𝖗𝖆𝖛𝖆𝖑𝖊𝖘</h5>
          </div>
          <div class="col-md-4 mb-3 mb-md-0">
            <h6 class="fw-bold mb-2" style="color: #7cbbee;">Quick Links</h6>
            <ul class="list-unstyled mb-0">
              <li><a href="{{ route('home') }}" class="text-white text-decoration-none">Home</a></li>
              <li><a href="{{ route('vehicles.index') }}" class="text-white text-decoration-none">Rent Vehicle</a></li>
              <li><a href="{{ route('bookings.index') }}" class="text-white text-decoration-none">Highway Bus Booking</a></li>
              <li><a href="{{ route('contact.index') }}" class="text-white text-decoration-none">Contact Us</a></li>
            </ul>
          </div>
          <div class="col-md-4">
            <h6 class="fw-bold mb-2" style="color: #7cbbee;">Contact</h6>
            <p class="mb-1">Veyangoda, Western Province, Sri Lanka</p>
            <p class="mb-1">Email: <a href="mailto:info@madushantravels.lk" class="text-white text-decoration-none">info@madushantravels.lk</a></p>
            <p class="mb-0">Phone: <a href="tel:+94713506062" class="text-white text-decoration-none">+94 71 350 6062</a></p>
          </div>
        </div>
        <hr class="my-4" style="border-color: #00e0ff; opacity: 0.3;">
        <p class="mb-0" style="font-size: 1.1rem; color: #b3e5fc;">&copy; 2025 Madushan Travels. All rights reserved.</p>
      </div>
    </footer>

    @yield('scripts')
</body>
</html>
