@extends('layouts.app')

@section('title', 'Manage Products - ShopSphere')

@section('content')
@if(session('success'))
    <p style="color: green;">
        {{ session('success') }}
    </p>
@endif

    <h2>Manage All Products</h2>

    @forelse($products as $product)

        <div>
            <h3>{{ $product->name }}</h3>

            <p>Price: ₹{{ $product->price }}</p>
            <p>Stock: {{ $product->stock }}</p>
            <p>Category: {{ $product->category->name ?? 'N/A' }}</p>
            <p>Seller: {{ $product->seller->store_name ?? 'N/A' }}</p>
            <p>Owner: {{ $product->seller->user->name ?? 'N/A' }}</p>
            <p>Status: {{ ucfirst($product->status) }}</p>
            <form action="{{ route('admin.products.updateStatus', $product->id) }}" method="POST">
                @csrf
                @method('PUT')

                <button type="submit">
                    {{ $product->status === 'active' ? 'Deactivate' : 'Activate' }}
                </button>
            </form>

        </div>

        <hr>

    @empty
        <p>No products found.</p>
    @endforelse

    {{ $products->links() }}

@endsection