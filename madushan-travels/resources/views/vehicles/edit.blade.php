@extends('layouts.app')

@section('title', 'Edit Vehicle - Madushan Travels Admin')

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
    .admin-card {
        background: rgba(14, 43, 82, 0.85);
        border-radius: 1.5rem;
        box-shadow: 0 8px 32px rgba(28,102,197,0.13);
        padding: 2rem;
        margin: 150px auto 2rem auto;
        position: relative;
        color: #e3f2fd;
        max-width: 800px;
    }
    .form-label {
        color: #7cbbee;
        font-weight: 600;
    }
    .form-control, .form-select {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 0.5rem;
        color: #ffffff;
    }
    .form-control:focus, .form-select:focus {
        background: rgba(255, 255, 255, 0.2);
        border-color: #1976d2;
        box-shadow: 0 0 0 0.2rem rgba(25, 118, 210, 0.25);
        color: #ffffff;
    }
    .btn-save {
        background: linear-gradient(90deg, #1976d2 0%, #0a1a2f 100%);
        border: none;
        color: #e3f2fd;
        font-weight: bold;
        border-radius: 2rem;
        padding: 0.75rem 2rem;
        transition: background 0.2s;
    }
    .btn-save:hover {
        background: linear-gradient(90deg, #0a1a2f 0%, #1976d2 100%);
        color: #e3f2fd;
    }
    .current-image {
        border-radius: 0.5rem;
        box-shadow: 0 4px 16px rgba(28,102,197,0.18);
    }
</style>
@endsection

@section('content')
    <div class="container">
        <div class="admin-card">
            <h2 class="mb-4 text-center fw-bold" style="color: #a8dc18;">Edit Vehicle: {{ $vehicle->name }}</h2>
            
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ route('vehicles.update', $vehicle) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="mb-3 row">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Vehicle Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $vehicle->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="model" class="form-label">Model</label>
                        <input type="text" class="form-control" id="model" name="model" value="{{ old('model', $vehicle->model) }}" required>
                    </div>
                </div>
                
                <div class="mb-3 row">
                    <div class="col-md-6">
                        <label for="type" class="form-label">Vehicle Type</label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="">Select Type</option>
                            <option value="van" {{ old('type', $vehicle->type) == 'van' ? 'selected' : '' }}>Van</option>
                            <option value="bus" {{ old('type', $vehicle->type) == 'bus' ? 'selected' : '' }}>Bus</option>
                            <option value="suv" {{ old('type', $vehicle->type) == 'suv' ? 'selected' : '' }}>SUV</option>
                            <option value="car" {{ old('type', $vehicle->type) == 'car' ? 'selected' : '' }}>Car</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="category" class="form-label">Category</label>
                        <select class="form-select" id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="luxury" {{ old('category', $vehicle->category) == 'luxury' ? 'selected' : '' }}>Luxury</option>
                            <option value="semi-luxury" {{ old('category', $vehicle->category) == 'semi-luxury' ? 'selected' : '' }}>Semi-Luxury</option>
                            <option value="normal" {{ old('category', $vehicle->category) == 'normal' ? 'selected' : '' }}>Normal</option>
                        </select>
                    </div>
                </div>
                
                <div class="mb-3 row">
                    <div class="col-md-6">
                        <label for="capacity" class="form-label">Capacity (Passengers)</label>
                        <input type="number" class="form-control" id="capacity" name="capacity" min="1" value="{{ old('capacity', $vehicle->capacity) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="price_per_day" class="form-label">Price per Day (LKR)</label>
                        <input type="number" class="form-control" id="price_per_day" name="price_per_day" min="0" step="0.01" value="{{ old('price_per_day', $vehicle->price_per_day) }}" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description', $vehicle->description) }}</textarea>
                </div>
                
                <div class="mb-3 row">
                    <div class="col-md-6">
                        <label for="image" class="form-label">Vehicle Image</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <small class="text-muted">Leave empty to keep current image. Accepted formats: JPEG, PNG, JPG, GIF. Max size: 2MB</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Current Image</label>
                        <div>
                            <img src="{{ asset('images/' . $vehicle->image) }}" alt="{{ $vehicle->name }}" class="current-image" style="max-width: 200px; height: auto;">
                        </div>
                    </div>
                </div>
                
                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="available" name="available" value="1" {{ old('available', $vehicle->available) ? 'checked' : '' }}>
                        <label class="form-check-label" for="available">
                            Available for Rent
                        </label>
                    </div>
                </div>
                
                <div class="gap-2 d-grid d-md-flex justify-content-md-end">
                    <a href="{{ route('vehicles.index') }}" class="btn btn-outline-light me-md-2">Cancel</a>
                    <button type="submit" class="btn btn-save">Update Vehicle</button>
                </div>
            </form>
        </div>
    </div>
@endsection
