@extends('layouts.app')

@section('title', 'My Store Profile - ShopSphere')

@section('content')

    <h2>My Store Profile</h2>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <form action="{{ route('seller.profile.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Store Name:</label>
            <input
                type="text"
                name="store_name"
                value="{{ old('store_name', $profile->store_name) }}"
                required
            >
            @error('store_name')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Phone:</label>
            <input
                type="text"
                name="phone"
                value="{{ old('phone', $profile->phone) }}"
            >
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

        <button type="submit">Update Profile</button>
    </form>

@endsection