
@extends('layouts.app')

@section('title', 'Manage Orders - ShopSphere')

@section('content')
@if(session('success'))
    <p style="color: green;">
        {{ session('success') }}
    </p>
@endif

@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color: red;">
            {{ $error }}
        </p>
    @endforeach
@endif

    <h2>Manage Customer Orders</h2>

    @forelse($orders as $order)

        <div>
            <h3>Order #{{ $order->id }}</h3>

            <p>
                Customer: {{ $order->user->name ?? 'Customer unavailable' }}
            </p>

            <p>
                Email: {{ $order->user->email ?? 'N/A' }}
            </p>

            <p>
                Total Amount: ₹{{ $order->total_amount }}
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
            <h4>Ordered Products</h4>

            @foreach($order->items as $item)
                <div>
                    <p>Product: {{ $item->product->name ?? 'Product unavailable' }}</p>
                    <p>Quantity: {{ $item->quantity }}</p>
                    <p>Price: ₹{{ $item->price }}</p>
                    <p>Subtotal: ₹{{ $item->price * $item->quantity }}</p>
                    <p>Seller Product Status: {{ ucfirst($item->status) }}</p>
                </div>
            @endforeach

            {{-- Update Order Status --}}
            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">

                @csrf
                @method('PUT')

                <label>Update Status:</label>

                <select name="status">
                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                </select>

                <button type="submit">Update Status</button>

            </form>

        </div>

        <hr>

    @empty

        <p>No customer orders found.</p>

    @endforelse

    {{ $orders->links() }}

@endsection
