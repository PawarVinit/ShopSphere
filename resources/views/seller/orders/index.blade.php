@extends('layouts.app')

@section('title', 'My Customer Orders - ShopSphere')

@section('content')

    <h2>Orders Containing My Products</h2>

    @forelse($orders as $order)

        <div>
            <h3>Order #{{ $order->id }}</h3>

            <p>Customer: {{ $order->user->name ?? 'Customer unavailable' }}</p>

            <p>Order Status: {{ ucfirst($order->status) }}</p>

            <h4>My Products in This Order</h4>

            @foreach($order->items as $item)

                <div>
                    <p>Product: {{ $item->product->name ?? 'Product unavailable' }}</p>
                    <p>Quantity: {{ $item->quantity }}</p>
                    <p>Price: ₹{{ $item->price }}</p>
                    <p>Subtotal: ₹{{ $item->price * $item->quantity }}</p>
                </div>

            @endforeach

        </div>

        <hr>

    @empty

        <p>No orders found for your products.</p>

    @endforelse

    {{ $orders->links() }}

@endsection