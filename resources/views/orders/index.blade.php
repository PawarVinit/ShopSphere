
@extends('layouts.app')

@section('title', 'My Orders - ShopSphere')

@section('content')

    <h2>My Orders</h2>
    {{-- Order Status Filter --}}
    <form action="{{ route('orders.index') }}" method="GET">

    <label>Filter by Status:</label>

    <select name="status">
        <option value="">All Orders</option>
        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
        <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
        <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
    </select>

    <button type="submit">Apply Filter</button>

    <a href="{{ route('orders.index') }}">Clear Filter</a>

</form>
    @forelse($orders as $order)

        <div>
            <h3>Order #{{ $order->id }}</h3>
            <p>
            Order Date: {{ $order->created_at->format('d M Y, h:i A') }}
            </p>
            <a href="{{ route('orders.show', $order->id) }}">
            View Order Details
            </a>

            <p>
                Total: ₹{{ $order->total_amount }}
            </p>

            <p>
                Order Status: {{ ucfirst($order->status) }}
            </p>
            {{-- Cancel Order --}}
            @if(in_array($order->status, ['pending', 'processing']))
                <form action="{{ route('orders.cancel', $order->id) }}"
                method="POST"
                onsubmit="return confirm('Are you sure you want to cancel this order?')">

            @csrf

        <button type="submit">Cancel Order</button>
    </form>
@endif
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
