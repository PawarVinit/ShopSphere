@extends('layouts.app')

@section('title', 'Order Details - ShopSphere')

@section('content')

    <h2>Order Details</h2>

    <h3>Order #{{ $order->id }}</h3>
    <p>
        Order Date:
        {{ $order->created_at->format('d M Y, h:i A') }}
    </p>
    <h3>Order Tracking</h3>

<p>
    Current Status:
    <strong>{{ ucfirst($order->status) }}</strong>
</p>

<div>
    @if($order->status === 'pending')
        <p>🟡 Order Placed – Waiting for confirmation</p>

    @elseif($order->status === 'processing')
        <p>🟢 Order Confirmed – Preparing your order</p>

    @elseif($order->status === 'shipped')
        <p>🚚 Order Shipped – Your order is on the way</p>

    @elseif($order->status === 'delivered')
        <p>✅ Order Delivered – Enjoy your purchase!</p>

    @elseif($order->status === 'cancelled')
        <p>❌ Order Cancelled</p>
    @endif
</div>
    <p>
        Payment Status:
        {{ ucfirst($order->payment_status) }}
    </p>

    <p>
        Shipping Address:
        {{ $order->shipping_address }}
    </p>

    <hr>

    <h3>Purchased Products</h3>

    @foreach($order->items as $item)

        <div>
            <h4>{{ $item->product->name ?? 'Product unavailable' }}</h4>

            <p>Price: ₹{{ $item->price }}</p>

            <p>Quantity: {{ $item->quantity }}</p>

            <p>
                Subtotal:
                ₹{{ $item->price * $item->quantity }}
            </p>
        </div>

        <hr>

    @endforeach

    <h3>Grand Total: ₹{{ $order->total_amount }}</h3>

    <a href="{{ route('orders.index') }}">Back to My Orders</a>

@endsection