
@extends('layouts.app')

@section('title', 'My Cart - ShopSphere')

@section('content')

    <h2>My Shopping Cart</h2>

    @forelse($carts as $cart)

        <div>
            <h3>{{ $cart->product->name }}</h3>

            <p>Price: ₹{{ $cart->product->price }}</p>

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

            <p>
                Subtotal:
                ₹{{ $cart->product->price * $cart->quantity }}
            </p>

            <form
                action="{{ route('cart.destroy', $cart->id) }}"
                method="POST"
                onsubmit="return confirm('Remove this product?')"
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

    @if($carts->count() > 0)

        <h3>Grand Total: ₹{{ $total }}</h3>

        <a href="{{ route('checkout') }}">Proceed to Checkout</a>

    @endif

@endsection
