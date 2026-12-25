@extends('layouts.app')
@section('title', 'My Customer Orders - ShopSphere')
@section('content')
@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color: red;">{{ $error }}</p>
    @endforeach
@endif

    <h2>Orders Containing My Products</h2>
    <hr>

<h3>My Order Summary</h3>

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
                    <p>My Product Status: {{ ucfirst($item->status) }}</p>

                <form action="{{ route('seller.orders.items.updateStatus', $item->id) }}" method="POST">
                 @csrf
                 @method('PUT')

                <label>Update Status:</label>

                <select name="status" required>
                    <option value="processing" {{ $item->status == 'processing' ? 'selected' : '' }}>
                        Processing
                    </option>

                    <option value="shipped" {{ $item->status == 'shipped' ? 'selected' : '' }}>
                         Shipped
                    </option>

                    <option value="delivered" {{ $item->status == 'delivered' ? 'selected' : '' }}>
                        Delivered
                    </option>
                </select>

                    <button type="submit">Update Status</button>
                </form>
                </div>
            @endforeach
        </div>
        <hr>
    @empty
        <p>No orders found for your products.</p>
    @endforelse
    {{ $orders->links() }}
@endsection