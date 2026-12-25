@extends('layouts.app')

@section('title', 'Customer Dashboard')

@section('content')

    <h2>Customer Dashboard</h2>
    <p>Welcome! Explore products and manage your orders.</p>

    <hr>

    <h3>My Order Statistics</h3>

    <div>
        <h4>Total Orders</h4>
        <p>{{ $totalOrders }}</p>
    </div>

    <div>
        <h4>Pending Orders</h4>
        <p>{{ $pendingOrders }}</p>
    </div>

    <div>
        <h4>Processing Orders</h4>
        <p>{{ $processingOrders }}</p>
    </div>

    <div>
        <h4>Shipped Orders</h4>
        <p>{{ $shippedOrders }}</p>
    </div>

    <div>
        <h4>Delivered Orders</h4>
        <p>{{ $deliveredOrders }}</p>
    </div>

    <div>
        <h4>Cancelled Orders</h4>
        <p>{{ $cancelledOrders }}</p>
    </div>

    <hr>

    <h3>Quick Links</h3>

    <ul>
        <li>
            <a href="{{ route('orders.index') }}">My Orders</a>
        </li>
        <li>
            <a href="{{ route('wishlist.index') }}">My Wishlist</a>
        </li>
        <li>
            <a href="{{ route('home') }}">Browse Products</a>
        </li>
    </ul>

    <hr>

    <h3>Recent Orders</h3>

    @forelse($recentOrders as $order)

        <div>
            <h4>Order #{{ $order->id }}</h4>

            <p>
                Date:
                {{ $order->created_at->format('d M Y') }}
            </p>

            <p>
                Total:
                ₹{{ number_format($order->total_amount, 2) }}
            </p>

            <p>
                Order Status:
                {{ ucfirst($order->status) }}
            </p>

            <p>
                Payment Status:
                {{ ucfirst($order->payment_status) }}
            </p>

            <a href="{{ route('orders.show', $order) }}">
                View Order
            </a>
        </div>

        <hr>

    @empty
        <p>You have not placed any orders yet.</p>
    @endforelse

@endsection