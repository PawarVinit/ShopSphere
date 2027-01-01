@extends('layouts.app')

@section('title', 'My Store Profile - ShopSphere')

    @section('content')

        <h2>My Store Profile</h2>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong><i class="bi bi-check-circle-fill"></i> Success!</strong>
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('seller.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div>
                <label>Store Name:</label>
                <input type="text" name="store_name" value="{{ old('store_name', $profile->store_name) }}" required>
                @error('store_name')
                    <p style="color: red;">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label>Phone:</label>
                <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}">
                @error('phone')
                    <p style="color: red;">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label>Store Description:</label>
                <textarea name="description">{{ old('description', $profile->description) }}</textarea>
                @error('description')
                    <p style="color: red;">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label>Monthly Revenue Target (₹):</label>

                <input type="number" name="monthly_revenue_target"
                    value="{{ old('monthly_revenue_target', $profile->monthly_revenue_target) }}" min="1" step="0.01"
                    required>

                @error('monthly_revenue_target')
                    <p style="color: red;">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit">Update Profile</button>
        </form>

    @endsection
