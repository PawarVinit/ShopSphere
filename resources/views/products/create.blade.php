
@extends('layouts.app')

@section('title', 'Add Product')

@section('content')

    <h2>Add New Product</h2>

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('seller.products.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div>
            <label>Product Name</label>
            <input type="text" name="name"
                   value="{{ old('name') }}" required>
        </div>

        <br>

        <div>
            <label>Category</label>
            <select name="category_id" required>
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label>Description</label>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>

        <br>

        <div>
            <label>Price</label>
            <input type="number" name="price" step="0.01"
                   value="{{ old('price') }}" required>
        </div>

        <br>

        <div>
            <label>Stock</label>
            <input type="number" name="stock"
                   value="{{ old('stock') }}" required>
        </div>
        <div>
    <label for="status">Product Status</label>

    <select name="status" id="status">
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
    </select>
    </div>

        <br>

        <div>
            <label>Product Image</label>
            <input type="file" name="image" accept="image/*">
        </div>

        <br>

        <button type="submit">Save Product</button>

    </form>

@endsection
