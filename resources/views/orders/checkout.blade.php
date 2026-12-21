
@extends('layouts.app')

@section('title', 'Checkout - ShopSphere')

@section('content')

    <h2>Checkout</h2>

    <h3>Order Summary</h3>

    @foreach($carts as $cart)

        <div>
            <p>Product: {{ $cart->product->name }}</p>

            <p>Price: ₹{{ $cart->product->price }}</p>

            <p>Quantity: {{ $cart->quantity }}</p>

            <p>
                Subtotal:
                ₹{{ $cart->product->price * $cart->quantity }}
            </p>
        </div>

        <hr>

    @endforeach

    <h3>Grand Total: ₹{{ $total }}</h3>

    <hr>

    <h3>Shipping Address</h3>

    <form action="{{ route('checkout.place') }}" method="POST">
        @csrf

        <label>Enter Shipping Address:</label>

        <textarea
            name="shipping_address"
            rows="4"
            required
        >{{ old('shipping_address') }}</textarea>

        @error('shipping_address')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Place Order</button>
    </form>

@endsection
