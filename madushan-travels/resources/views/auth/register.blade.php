@extends('layouts.app')

@section('title', 'Register - Madushan Travels')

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
    .register-card {
        background: rgba(14, 43, 82, 0.85);
        border-radius: 1.5rem;
        box-shadow: 0 8px 32px rgba(28,102,197,0.13);
        padding: 2.5rem 2rem 2rem 2rem;
        max-width: 450px;
        margin: 180px auto 2rem auto;
        position: relative;
        color: #e3f2fd;
    }
    .form-label {
        color: #7cbbee;
        font-weight: 600;
    }
    .btn-register {
        background: linear-gradient(90deg, #1976d2 0%, #0a1a2f 100%);
        border: none;
        color: #e3f2fd;
        font-weight: bold;
        border-radius: 2rem;
        padding: 0.75rem 2rem;
        width: 100%;
        transition: background 0.2s;
    }
    .btn-register:hover {
        background: linear-gradient(90deg, #0a1a2f 0%, #1976d2 100%);
        color: #e3f2fd;
    }
</style>
@endsection

@section('content')
    <div class="register-card">
        <div class="text-center mb-4">
            <img src="{{ asset('images/logo.png') }}" alt="Madushan Travels Logo" style="width: 100px; height: 100px; object-fit: contain;" class="mb-3">
            <h2 class="fw-bold" style="color: #a8dc18;">Create Admin Account</h2>
            <p class="text-secondary">Register to access the admin dashboard</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autocomplete="username">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required autocomplete="new-password">
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
            </div>

            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-register">Register</button>
            </div>

            <div class="text-center">
                <a href="{{ route('login') }}" class="text-decoration-none" style="color: #7cbbee;">
                    Already have an account? Sign in here
                </a>
            </div>
        </form>
    </div>
@endsection
