@extends('layouts.app')

@section('title', $sellerProfile->store_name . ' - ShopSphere')

@section('content')

    <h2>{{ $sellerProfile->store_name }}</h2>

    <p>
        <strong>Seller:</strong>
        {{ $sellerProfile->user->name }}
    </p>

    <p>
        <strong>Phone:</strong>
        {{ $sellerProfile->phone }}
    </p>

    <h3>About Store</h3>
    <p>{{ $sellerProfile->description }}</p>

    <hr>

    <h3>Available Products</h3>

    @forelse($products as $product)

        <div class="card">

            <h4>{{ $product->name }}</h4>

            <p>
                Price: ₹{{ number_format($product->price, 2) }}
            </p>

            <p>
                Available Stock: {{ $product->stock }}
            </p>

            @if($product->image)
                <img
                    src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                    width="150"
                >
            @endif

            <a href="{{ route('products.show', $product->id) }}">
                View Product
            </a>

        </div>

    @empty

        <p>No approved products available in this store yet.</p>

    @endforelse

    {{ $products->links() }}

    <br>

    <a href="{{ route('home') }}">Back to Home</a>

@endsection