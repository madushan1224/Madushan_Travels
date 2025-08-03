@extends('layouts.app')

@section('title', 'Login - Madushan Travels')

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
    .login-card {
        background: rgba(14, 43, 82, 0.85);
        border-radius: 1.5rem;
        box-shadow: 0 8px 32px rgba(28,102,197,0.13);
        padding: 2.5rem 2rem 2rem 2rem;
        max-width: 400px;
        margin: 200px auto 2rem auto;
        position: relative;
        color: #e3f2fd;
    }
    .form-label {
        color: #7cbbee;
        font-weight: 600;
    }
    .btn-login {
        background: linear-gradient(90deg, #1976d2 0%, #0a1a2f 100%);
        border: none;
        color: #e3f2fd;
        font-weight: bold;
        border-radius: 2rem;
        padding: 0.75rem 2rem;
        width: 100%;
        transition: background 0.2s;
    }
    .btn-login:hover {
        background: linear-gradient(90deg, #0a1a2f 0%, #1976d2 100%);
        color: #e3f2fd;
    }
</style>
@endsection

@section('content')
    <div class="login-card">
        <div class="mb-4 text-center">
            <img src="{{ asset('images/logo.png') }}" alt="Madushan Travels Logo" style="width: 120px; height: 120px; object-fit: contain;" class="mb-3">
            <h2 class="fw-bold" style="color: #a8dc18;">Admin Login</h2>
            <p class="text-secondary">Sign in to access the admin dashboard</p>
        </div>

        @if (session('status'))
            <div class="mb-4 alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                <label class="form-check-label" for="remember_me">
                    Remember me
                </label>
            </div>

            <div class="mb-3 d-grid">
                <button type="submit" class="btn btn-login">Log In</button>
            </div>

            <div class="text-center">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-decoration-none" style="color: #7cbbee;">
                        Forgot your password?
                    </a>
                @endif

                @if (Route::has('register'))
                    <div class="mt-2">
                        <a href="{{ route('register') }}" class="text-decoration-none" style="color: #7cbbee;">
                            Don't have an account? Register here
                        </a>
                    </div>
                @endif
            </div>
        </form>
    </div>
@endsection
