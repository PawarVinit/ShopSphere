@extends('layouts.app')

@section('title', 'Seller Dashboard - ShopSphere')

@section('content')

    <h2>Seller Dashboard</h2>

    <hr>

    <h3>My Product Statistics</h3>

    <div>
        <h4>Total Products</h4>
        <p>{{ $totalProducts }}</p>
    </div>

    <div>
        <h4>Active Products</h4>
        <p>{{ $activeProducts }}</p>
    </div>

    <div>
        <h4>Inactive Products</h4>
        <p>{{ $inactiveProducts }}</p>
    </div>

    <hr>

    <h3>My Recent Products</h3>

    @forelse($recentProducts as $product)

        <div>
            <h4>{{ $product->name }}</h4>
            <p>Price: ₹{{ $product->price }}</p>
            <p>Status: {{ ucfirst($product->status) }}</p>
            <p>Stock: {{ $product->stock }}</p>
        </div>

        <hr>

    @empty

        <p>You have not added any products yet.</p>

    @endforelse

    <a href="{{ route('seller.products.index') }}">Manage My Products</a>

<hr>

<h3>My Public Store</h3>

<a href="{{ route('storefront.show', auth()->user()->sellerProfile->id) }}">
    View My Public Store
</a>

@endsection