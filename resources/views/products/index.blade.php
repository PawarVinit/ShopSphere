
@extends('layouts.app')

@section('title', 'My Products')

@section('content')

<h2>My Products</h2>

{{-- Success Message --}}
@if(session('success'))
    <p style="color: green;">
        {{ session('success') }}
    </p>
@endif

{{-- Validation Errors --}}
@if($errors->any())
    <div style="color: red;">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

{{-- Search and Filter Form --}}
<form action="{{ route('seller.products.index') }}" method="GET">

    {{-- Search --}}
    <input
        type="text"
        name="search"
        placeholder="Search product..."
        value="{{ request('search') }}"
    >

    {{-- Category Filter --}}
    <select name="category_id">
        <option value="">All Categories</option>

        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ request('category_id') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    {{-- Stock Filter --}}
    <select name="stock_status">
        <option value="">All Stock Levels</option>

        <option value="in_stock"
            {{ request('stock_status') == 'in_stock' ? 'selected' : '' }}>
            In Stock
        </option>

        <option value="low_stock"
            {{ request('stock_status') == 'low_stock' ? 'selected' : '' }}>
            Low Stock
        </option>

        <option value="out_of_stock"
            {{ request('stock_status') == 'out_of_stock' ? 'selected' : '' }}>
            Out of Stock
        </option>
    </select>

    {{-- Approval Status Filter --}}
    <select name="approval_status">
        <option value="">All Approval Status</option>

        <option value="pending"
            {{ request('approval_status') == 'pending' ? 'selected' : '' }}>
            Pending Approval
        </option>

        <option value="approved"
            {{ request('approval_status') == 'approved' ? 'selected' : '' }}>
            Approved
        </option>

        <option value="rejected"
            {{ request('approval_status') == 'rejected' ? 'selected' : '' }}>
            Rejected
        </option>
    </select>

    {{-- Sorting --}}
    <select name="sort">
        <option value="latest"
            {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>
            Latest Products
        </option>

        <option value="name"
            {{ request('sort') == 'name' ? 'selected' : '' }}>
            Name (A-Z)
        </option>

        <option value="price_low"
            {{ request('sort') == 'price_low' ? 'selected' : '' }}>
            Price (Low to High)
        </option>

        <option value="price_high"
            {{ request('sort') == 'price_high' ? 'selected' : '' }}>
            Price (High to Low)
        </option>
    </select>

    <button type="submit">Search / Filter</button>

    <a href="{{ route('seller.products.index') }}">Reset</a>

</form>

<hr>

{{-- Bulk Product Status Form --}}
<form
    id="bulkStatusForm"
    action="{{ route('seller.products.bulkStatus') }}"
    method="POST"
    onsubmit="return confirm('Update status of selected products?')"
>

    @csrf
    @method('PUT')

    <label>
        <input type="radio" name="status" value="active" required>
        Activate Selected
    </label>

    <label>
        <input type="radio" name="status" value="inactive" required>
        Deactivate Selected
    </label>

    <button type="submit">Update Selected Products</button>

</form>

<hr>

{{-- Product Listing --}}
@forelse($products as $product)

    <div>

        {{-- Product Selection --}}
        <label>
            <input
                type="checkbox"
                name="product_ids[]"
                value="{{ $product->id }}"
                form="bulkStatusForm"
            >
            Select Product
        </label>

        <h3>{{ $product->name }}</h3>

        {{-- Product Status --}}
        <p>
            Status:

            @if($product->status == 'active')
                <span style="color: green;">Active</span>
            @else
                <span style="color: red;">Inactive</span>
            @endif
        </p>

        {{-- Approval Status --}}
        <p>
            Approval:

            @if($product->approval_status == 'approved')
                <span style="color: green;">Approved</span>
            @elseif($product->approval_status == 'pending')
                <span style="color: orange;">Pending</span>
            @elseif($product->approval_status == 'rejected')
                <span style="color: red;">Rejected</span>
            @else
                <span>Unknown</span>
            @endif
        </p>

        {{-- Product Image --}}
        @if($product->image)
            <img
                src="{{ asset('storage/' . $product->image) }}"
                alt="{{ $product->name }}"
                width="150"
            >
        @else
            <p>No image Uploaded</p>
        @endif

        <p>Price: ₹{{ $product->price }}</p>

        <p>
            Category: {{ $product->category->name ?? 'N/A' }}
        </p>

        {{-- Edit Product --}}
        @can('update', $product)
            <a href="{{ route('seller.products.edit', $product->id) }}">
                Edit
            </a>
        @endcan

        {{-- Delete Product --}}
        @can('delete', $product)

            <form
                action="{{ route('seller.products.destroy', $product->id) }}"
                method="POST"
                onsubmit="return confirm('Are you sure you want to delete this product?')"
            >

                @csrf
                @method('DELETE')

                <button type="submit">Delete</button>

            </form>

        @endcan

    </div>

    <hr>

@empty

    <p>No products found matching your filters.</p>

@endforelse

{{-- Pagination --}}
{{ $products->appends(request()->query())->links() }}

@endsection
