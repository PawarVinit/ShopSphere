@extends('layouts.app')

@section('title', 'Home - ShopSphere')

@section('content')

    <h2>Welcome to ShopSphere</h2>
    @auth
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
@endauth
    
    <x-card title="Customer Dashboard">
    <p>Explore products and manage your orders.</p>
</x-card>

   <x-card title="Seller Dashboard">
    <p>Manage your products and orders.</p>
</x-card>

<x-card title="Admin Dashboard">
    <p>Manage categories and sellers.</p>
</x-card>
<hr>

<h2>Available Products</h2>

@forelse($products as $product)
    <div>
        <h3>{{ $product->name }}</h3>
        <p>Price: ₹{{ $product->price }}</p>
        <p>{{ $product->description }}</p>

        <a href="{{ route('products.show', $product->id) }}">
            View Details
        </a>
    </div>
    <hr>
@empty

    <p>No active products available.</p>

@endforelse

@endsection