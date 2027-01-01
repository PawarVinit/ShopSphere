
@extends('layouts.app')

@section('title', 'Manage Products - ShopSphere')

@section('content')

    <h2>Manage Products</h2>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <h3>All Products</h3>

    @forelse($products as $product)

        <div>
            <h4>{{ $product->name }}</h4>

            <p>
                <strong>Seller:</strong>
                {{ $product->seller->store_name ?? $product->seller->user->name ?? 'N/A' }}
            </p>

            <p>
                <strong>Category:</strong>
                {{ $product->category->name ?? 'N/A' }}
            </p>

            <p>
                <strong>Price:</strong>
                ₹{{ number_format($product->price, 2) }}
            </p>

            <p>
                <strong>Stock:</strong>
                {{ $product->stock }}
            </p>

            <p>
                <strong>Product Status:</strong>
                {{ ucfirst($product->status) }}
            </p>

            <p>
                <strong>Approval Status:</strong>
                {{ ucfirst($product->approval_status) }}
            </p>

            @if($product->approval_status === 'pending')
                <form
                    action="{{ route('admin.products.updateApprovalStatus', $product->id) }}"
                    method="POST"
                >
                    @csrf
                    @method('PUT')

                    <button type="submit" name="approval_status" value="approved">
                        Approve
                    </button>

                    <button type="submit" name="approval_status" value="rejected">
                        Reject
                    </button>
                </form>
            @endif

            <hr>
        </div>

    @empty
        <p>No products found.</p>
    @endforelse

    {{ $products->links() }}

@endsection
