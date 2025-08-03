@extends('layouts.app')

@section('title', 'Contact Us - Madushan Travels')

@section('additional-styles')
<style>
    body {
        position: relative;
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
    .contact-card {
        background: rgba(14, 43, 82, 0.85);
        border-radius: 1.5rem;
        box-shadow: 0 8px 32px rgba(28,102,197,0.13);
        padding: 2.5rem 2rem 2rem 2rem;
        max-width: 540px;
        margin: 60px auto 2rem auto;
        position: relative;
        color: #e3f2fd;
    }
    .contact-header {
        text-align: center;
        margin-bottom: 2rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .contact-header img {
        width: 300px;
        height: 300px;
        margin-bottom: 1rem;
        margin-top: -28px;
        margin-bottom: -28px;
        padding: 0;
        display: block;
        margin-left: auto;
        margin-right: auto;
    }
    .form-label {
        font-weight: 500;
        color: #7cbbee;
    }
    .btn-send {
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
    .btn-send:hover {
        background: linear-gradient(90deg, #0a1a2f 0%, #1976d2 100%);
        color: #e3f2fd;
    }
    .contact-info {
        background: rgba(10,26,47,0.85);
        border-radius: 1rem;
        padding: 1.2rem 1.5rem;
        margin-top: 2rem;
        box-shadow: 0 2px 12px #1976d233;
    }
    .contact-info h5 {
        color: #7cbbee;
        font-weight: bold;
    }
    .contact-info p, .contact-info a {
        color: #e3f2fd;
        margin-bottom: 0.5rem;
    }
</style>
@endsection

@section('content')
    <div class="contact-card" style="margin-top: 200px;">
        <div class="contact-header">
            <img src="{{ asset('images/logo.png') }}" alt="Madushan Travels Logo">
            <h2 class="fw-bold mb-1" style="color: #7cbbee;">Contact Us</h2>
            <p class="text-secondary mb-2">We'd love to hear from you! Please fill out the form below and our team will get back to you soon.</p>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form action="{{ route('contact.store') }}" method="POST" id="contactForm" autocomplete="off">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Your Name</label>
                <input type="text" class="form-control" id="name" name="name" placeholder="Enter your name" value="{{ old('name') }}" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" value="{{ old('email') }}" required>
            </div>
            <div class="mb-3">
                <label for="subject" class="form-label">Subject</label>
                <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject" value="{{ old('subject') }}" required>
            </div>
            <div class="mb-4">
                <label for="message" class="form-label">Message</label>
                <textarea class="form-control" id="message" name="message" rows="4" placeholder="Type your message here..." required>{{ old('message') }}</textarea>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-send btn-lg">Send Message</button>
            </div>
        </form>
        
        <div class="contact-info mt-4">
            <h5>Contact Information</h5>
            <p><strong>Email:</strong> <a href="mailto:info@madushantravels.lk">info@madushantravels.lk</a></p>
            <p><strong>Phone:</strong> <a href="tel:+94713506062">+94 71 350 6062</a></p>
            <p><strong>Address:</strong> Veyangoda, Western Province, Sri Lanka</p>
            <p><strong>Hours:</strong> Mon - Sun: 6:00 AM - 10:00 PM</p>
        </div>
    </div>
@endsection
