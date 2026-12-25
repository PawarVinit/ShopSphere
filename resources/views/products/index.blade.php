@extends('layouts.app')

@section('title', 'My Products')

@section('content')

    <h2>My Products</h2>
    @if(session('success'))
        <p style="color: green;">
        {{ session('success') }}
    </p>
    @endif
    @if($errors->any())
        <div style="color: red;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
   <form action="{{ route('seller.products.index') }}" method="GET">

    <input
        type="text"
        name="search"
        placeholder="Search product..."
        value="{{ request('search') }}"
    >
<select name="category_id">
    <option value="">All Categories</option>

    @foreach($categories as $category)
        <option value="{{ $category->id }}"
            {{ request('category_id') == $category->id ? 'selected' : '' }}>
            {{ $category->name }}
        </option>
    @endforeach
</select>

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
        
    <button type="submit">Search / Filter</button>
    <select name="sort">
    <option value="latest" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>
        Latest Products
    </option>

    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>
        Name (A-Z)
    </option>

    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>
        Price (Low to High)
    </option>

    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>
        Price (High to Low)
    </option>
</select>

    <a href="{{ route('seller.products.index') }}">Reset</a>

</form>

<hr>
    @forelse($products as $product)

        <div>
            <h3>{{ $product->name }}</h3>
            <p>
             Status:
             @if($product->status == 'active')
             <span style="color: green;">Active</span>
             @else
                <span style="color: red;">Inactive</span>
            @endif
            </p>

            @if($product->image)
                <img src="{{ asset('storage/' .$product->image)}}"
                    alt="{{$product->name}}"
                    width="150">
            @else
                <p>No image Uploaded</p> 

            @endif

            <p>Price: ₹{{ $product->price }}</p>

            <p>Category: {{ $product->category->name ?? 'N/A' }}</p>

            @can('update', $product)
                <a href="{{ route('seller.products.edit', $product->id) }}">
                 Edit
                </a>
            @endcan

           @can('delete', $product)
          <form action="{{ route('seller.products.destroy', $product->id) }}"
          method="POST"
          onsubmit="return confirm('Are you sure you want to delete this product?')">

        @csrf
        @method('DELETE')

        <button type="submit">Delete</button>
        </form>
        @endcan
        </div>

        <hr>
    @empty
    <p>No products found matching your search or category.</p>
    @endforelse
    {{ $products->links() }}

@endsection