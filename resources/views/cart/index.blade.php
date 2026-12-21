
@extends('layouts.app')

@section('title', 'My Cart - ShopSphere')

@section('content')

    <h2>My Shopping Cart</h2>

    @forelse($carts as $cart)

        <div>
            <h3>{{ $cart->product->name }}</h3>

            <p>Price: ₹{{ $cart->product->price }}</p>

            {{-- Update Quantity --}}
            <form action="{{ route('cart.update', $cart->id) }}" method="POST">
                @csrf
                @method('PUT')

                <label>Quantity:</label>

                <input
                    type="number"
                    name="quantity"
                    value="{{ $cart->quantity }}"
                    min="1"
                    required
                >

                <button type="submit">Update</button>
            </form>

            {{-- Product Subtotal --}}
            <p>
                Subtotal:
                ₹{{ $cart->product->price * $cart->quantity }}
            </p>

            {{-- Remove Product --}}
            <form
                action="{{ route('cart.destroy', $cart->id) }}"
                method="POST"
                onsubmit="return confirm('Are you sure you want to remove this product?')"
            >
                @csrf
                @method('DELETE')

                <button type="submit">Remove</button>
            </form>

        </div>

        <hr>

    @empty

        <p>Your cart is empty.</p>

    @endforelse

    {{-- Grand Total --}}
    @if($carts->count() > 0)

        <hr>

        <h3>Grand Total: ₹{{ $total }}</h3>

    @endif

@endsection
