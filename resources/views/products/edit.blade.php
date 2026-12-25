@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')

    <h2>Edit Product</h2>
        @if($errors->any())
            <div style="color: red;">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
    <form action="{{ route('seller.products.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')  

        <label>Product Name</label>
        <input type="text" name="name"
               value="{{ old('name', $product->name) }}">

        @error('name')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <label>Category</label>
        <select name="category_id">
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Description</label>
        <textarea name="description">{{ old('description', $product->description) }}</textarea>

        <br><br>

        <label>Price</label>
        <input type="number" step="0.01" name="price"
               value="{{ old('price', $product->price) }}">

        @error('price')
        <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label>Stock</label>
        @error('stock')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <input type="number" name="stock"
               value="{{ old('stock', $product->stock) }}">


        <label for="status">Product Status</label>

    <select name="status" id="status">
    <option value="active"
        {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>
        Active
    </option>

    <option value="inactive"
        {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>
        Inactive
    </option>
    </select>

    <br><br>

        <label>Current Image</label>

        @if($product->image)
            <br>
            <img src="{{ asset('storage/' . $product->image) }}"
                 width="150"
                 alt="{{ $product->name }}">
        @else
            <p>No image uploaded</p>
        @endif

        <br><br>

        <label>Change Image</label>
        <input type="file" name="image">

        <br><br>

        <button type="submit">Update Product</button>

    </form>

@endsection