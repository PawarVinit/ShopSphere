@extends('layouts.app')

@section('title', $product->name . ' - ShopSphere')

@section('content')

    <h2>{{ $product->name }}</h2>

    <p><strong>Price:</strong> ₹{{ $product->price }}</p>

    <p><strong>Description:</strong></p>
    <p>{{ $product->description }}</p>

    <p><strong>Available Stock:</strong> {{ $product->stock }}</p>

        @if($product->image)
        <img src="{{ asset('storage/' . $product->image) }}"
             alt="{{ $product->name }}"
             width="250">
    @endif

    {{-- Add to Cart --}}
    @auth
        @if(auth()->user()->role === 'customer')
            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                <button type="submit">Add to Cart</button>
            </form>
        @endif
    @else
        <a href="{{ route('login') }}">Login to Add to Cart</a>
    @endauth

    <br>
    <a href="{{ route('home') }}">Back to Home</a>

@endsection