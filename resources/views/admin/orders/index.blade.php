
@extends('layouts.app')

@section('title', 'Manage Orders - ShopSphere')

@section('content')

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
