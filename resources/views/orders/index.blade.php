
@extends('layouts.app')

@section('title', 'My Orders - ShopSphere')

@section('content')

    <h2>My Orders</h2>

    @forelse($orders as $order)

        <div>
            <h3>Order #{{ $order->id }}</h3>
            <a href="{{ route('orders.show', $order->id) }}">
            View Order Details
            </a>

            <p>
                Total: ₹{{ $order->total_amount }}
            </p>

            <p>
                Order Status: {{ ucfirst($order->status) }}
            </p>

            <p>
                Payment Status: {{ ucfirst($order->payment_status) }}
            </p>

            <p>
                Shipping Address: {{ $order->shipping_address }}
            </p>

            <h4>Products:</h4>

            @foreach($order->items as $item)

                <p>
                    {{ $item->product->name ?? 'Product unavailable' }}
                    | Quantity: {{ $item->quantity }}
                    | Price: ₹{{ $item->price }}
                </p>

            @endforeach

        </div>

        <hr>

    @empty

        <p>You have not placed any orders yet.</p>

    @endforelse

    {{ $orders->links() }}

@endsection
