@extends('layouts.app')

@section('title', 'My Wishlist')

@section('content')

    <h2>My Wishlist</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @forelse($wishlists as $wishlist)

        <div style="border: 1px solid #ccc; padding: 15px; margin-bottom: 15px;">

            @if($wishlist->product)

                <h3>{{ $wishlist->product->name }}</h3>

                <p>
                    Price: ₹{{ number_format($wishlist->product->price, 2) }}
                </p>

                <a href="{{ route('products.show', $wishlist->product->id) }}">
                    View Product
                </a>

                <form action="{{ route('wishlist.destroy', $wishlist->id) }}"
                      method="POST"
                      onsubmit="return confirm('Remove this product from wishlist?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit">Remove from Wishlist</button>

                </form>

            @else
                <p>This product is no longer available.</p>
            @endif

        </div>

    @empty

        <p>Your wishlist is empty.</p>

    @endforelse

    {{ $wishlists->links() }}

@endsection