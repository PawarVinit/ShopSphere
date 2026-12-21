@extends('layouts.app')

@section('title', 'My Products')

@section('content')

    <h2>My Products</h2>

    @forelse($products as $product)

        <div>
            <h3>{{ $product->name }}</h3>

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

        <p>No products found.</p>

    @endforelse

@endsection