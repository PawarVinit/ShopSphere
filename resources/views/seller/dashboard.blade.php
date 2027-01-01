@extends('layouts.app')

@section('title', 'Seller Dashboard - ShopSphere')

@section('content')

    <h2>Seller Dashboard</h2>

    <hr>

    <h3>My Product Statistics</h3>

    <div>
        <h4>Total Products</h4>
        <p>{{ $totalProducts }}</p>
    </div>

    <div>
        <h4>Active Products</h4>
        <p>{{ $activeProducts }}</p>
    </div>

    <div>
        <h4>Inactive Products</h4>
        <p>{{ $inactiveProducts }}</p>
    </div>

    <div>
        <h4>Pending Approval Products</h4>
        <p>{{ $pendingApprovalProducts }}</p>
    </div>

    <div>
        <h4>Approved Products</h4>
        <p>{{ $approvedProducts }}</p>
    </div>

    <div>
        <h4>Rejected Products</h4>
        <p>{{ $rejectedProducts }}</p>
    </div>

    <hr>

    <h3>My Recent Products</h3>
    <hr>
<hr>

<h3>Product Stock Alerts</h3>

<h4>Low Stock Products (1–5 items)</h4>

@forelse($lowStockProducts as $product)
    <p>
        {{ $product->name }} -
        Only {{ $product->stock }} left!
    </p>
@empty
    <p>No low-stock products.</p>
@endforelse

<h4>Out of Stock Products</h4>

@forelse($outOfStockProducts as $product)
    <p>
        {{ $product->name }} - Out of Stock
    </p>
@empty
    <p>No out-of-stock products.</p>
@endforelse

<hr>
<h3>My Sales Statistics</h3>

<div>
    <h4>Total Revenue</h4>
    <p>₹{{ number_format($totalRevenue, 2) }}</p>
</div>

<div>
    <h4>Total Orders</h4>
    <p>{{ $totalOrders }}</p>
</div>

<div>
    <h4>Total Products Sold</h4>
    <p>{{ $totalProductsSold }}</p>
</div>

<hr>

<h3>My Order Status Statistics</h3>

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
    @forelse($recentProducts as $product)

        <div>
            <h4>{{ $product->name }}</h4>
            <p>Price: ₹{{ $product->price }}</p>
            <p>Status: {{ ucfirst($product->status) }}</p>
            <p>Stock: {{ $product->stock }}</p>
        </div>

        <hr>

    @empty

        <p>You have not added any products yet.</p>

    @endforelse

    
<hr>

<h3>Quick Actions</h3>

<div>
    <a href="{{ route('seller.products.create') }}">
        Add New Product
    </a>
</div>

<div>
    <a href="{{ route('seller.products.index') }}">
        Manage My Products
    </a>
</div>

<div>
    <a href="{{ route('seller.orders.index') }}">
        Manage My Orders
    </a>
</div>

<div>
    <a href="{{ route('seller.profile.edit') }}">
        Edit Store Profile
    </a>
</div>

<div>
    <a href="{{ route('storefront.show', auth()->user()->sellerProfile->id) }}">
        View Public Store
    </a>
</div>

<hr>


<hr>

<h3>My Public Store</h3>

<a href="{{ route('storefront.show', auth()->user()->sellerProfile->id) }}">
    View My Public Store
</a>    

@endsection