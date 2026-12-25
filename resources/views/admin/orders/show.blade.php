@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Order Details</h2>

    <hr>

    {{-- Order Information --}}
    <h4>Order Information</h4>

    <p><strong>Order ID:</strong> #{{ $order->id }}</p>

    <p>
        <strong>Order Date:</strong>
        {{ $order->created_at->format('d M Y, h:i A') }}
    </p>

    <p>
        <strong>Status:</strong>
        {{ ucfirst($order->status) }}
    </p>

    <p>
        <strong>Total Amount:</strong>
        ₹{{ number_format($order->total_amount, 2) }}
    </p>

    <hr>

    {{-- Customer Information --}}
    <h4>Customer Information</h4>

    <p><strong>Name:</strong> {{ $order->user->name ?? 'N/A' }}</p>

    <p><strong>Email:</strong> {{ $order->user->email ?? 'N/A' }}</p>

    <hr>

    {{-- Ordered Products --}}
    <h4>Ordered Products</h4>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">

        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>

            @foreach($order->items as $item)

                <tr>
                    <td>{{ $item->product->name ?? 'Product unavailable' }}</td>

                    <td>
                        ₹{{ number_format($item->price, 2) }}
                    </td>

                    <td>{{ $item->quantity }}</td>

                    <td>
                        ₹{{ number_format($item->price * $item->quantity, 2) }}
                    </td>
                </tr>

            @endforeach

        </tbody>

    </table>

    <br>

    <a href="{{ route('admin.orders.index') }}">
        Back to Orders
    </a>

</div>

@endsection