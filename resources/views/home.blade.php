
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

    {{-- Search, Category Filter and Sorting --}}
    <form action="{{ route('home') }}" method="GET">

        {{-- Search --}}
        <input
            type="text"
            name="search"
            placeholder="Search products..."
            value="{{ request('search') }}"
        >

        {{-- Category Filter --}}
        <select name="category_id">
            <option value="">All Categories</option>

            @foreach($categories as $category)
                <option
                    value="{{ $category->id }}"
                    {{ request('category_id') == $category->id ? 'selected' : '' }}
                >
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        {{-- Sorting --}}
        <select name="sort">
            <option value="latest"
                {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>
                Latest Products
            </option>

            <option value="name"
                {{ request('sort') == 'name' ? 'selected' : '' }}>
                Name (A-Z)
            </option>

            <option value="price_low"
                {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                Price (Low to High)
            </option>

            <option value="price_high"
                {{ request('sort') == 'price_high' ? 'selected' : '' }}>
                Price (High to Low)
            </option>
        </select>

        <button type="submit">Apply Filters</button>

        <a href="{{ route('home') }}">Reset</a>

    </form>

    <hr>

    {{-- Product Listing --}}
    @forelse($products as $product)

        <div>
            <h3>{{ $product->name }}</h3>

            <p>Price: ₹{{ $product->price }}</p>
            <p>
             Rating:
                @if($product->reviewCount() > 0)
                {{ $product->averageRating() }} / 5
                ({{ $product->reviewCount() }} reviews)
            @else
                No ratings yet
            @endif
            </p>
            <p>{{ $product->description }}</p>

            <a href="{{ route('products.show', $product->id) }}">
                View Details
            </a>
        </div>

        <hr>

    @empty

        <p>No active products found matching your search.</p>

    @endforelse

    {{-- Pagination --}}
    {{ $products->links() }}

@endsection
