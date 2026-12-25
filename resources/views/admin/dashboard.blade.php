@extends('layouts.app')

@section('title', 'Admin Dashboard - ShopSphere')

@section('content')

    <h2>Admin Dashboard</h2>

    <hr>

    <h3>Dashboard Statistics</h3>

    <div>
        <h4>Total Customers</h4>
        <p>{{ $totalCustomers }}</p>
    </div>

    <div>
        <h4>Total Sellers</h4>
        <p>{{ $totalSellers }}</p>
    </div>

    <div>
        <h4>Total Products</h4>
        <p>{{ $totalProducts }}</p>
    </div>

    <div>
        <h4>Total Orders</h4>
        <p>{{ $totalOrders }}</p>
    </div>

    <hr>

<h3>Order Status Statistics</h3>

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

    <div>
        <h4>Total Sales Revenue</h4>
        <p>₹{{ number_format($totalRevenue, 2) }}</p>
    </div>

    <hr>

    <h3>Recent Orders</h3>

    @forelse($recentOrders as $order)

        <div>
            <h4>Order #{{ $order->id }}</h4>

            <p>Customer: {{ $order->user->name ?? 'Customer unavailable' }}</p>

            <p>Amount: ₹{{ $order->total_amount }}</p>

            <p>Status: {{ ucfirst($order->status) }}</p>

            <p>Payment: {{ ucfirst($order->payment_status) }}</p>
        </div>

        <hr>

    @empty

        <p>No recent orders found.</p>

    @endforelse

    <a href="{{ route('admin.orders.index') }}">Manage All Orders</a>
    <hr>

<h3>Quick Actions</h3>

<ul>
    <li>
        <a href="{{ route('admin.categories.index') }}">
            Manage Categories
        </a>
    </li>

    <li>
        <a href="{{ route('admin.orders.index') }}">
            Manage Orders
        </a>
    </li>
    <li>
    <a href="{{ route('admin.sales-reports.index') }}">
        View Sales Reports
    </a>
    </li>
</ul>

@endsection
