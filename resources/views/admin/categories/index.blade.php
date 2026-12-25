
@extends('layouts.app')

@section('title', 'Manage Categories - ShopSphere')

@section('content')

    <h2>Manage Categories</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    <h3>All Categories</h3>
    <h3>Add New Category</h3>

<form action="{{ route('admin.categories.store') }}" method="POST">
    @csrf

    <div>
        <label>Category Name:</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
        @error('name')
            <p style="color: red;">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label>Slug:</label>
        <input type="text" name="slug" value="{{ old('slug') }}" required>
        @error('slug')
            <p style="color: red;">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label>Description:</label>
        <textarea name="description">{{ old('description') }}</textarea>
        @error('description')
            <p style="color: red;">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit">Add Category</button>
</form>

<hr>

    {{-- Search --}}
    <form action="{{ route('admin.categories.index') }}" method="GET">
        <input
            type="text"
            name="search"
            placeholder="Search category..."
            value="{{ request('search') }}"
        >

        <button type="submit">Search</button>
        <a href="{{ route('admin.categories.index') }}">Clear</a>
    </form>

    <hr>

    {{-- Categories --}}
    @forelse($categories as $category)

        <div>
            <p><strong>Name:</strong> {{ $category->name }}</p>

            <p>
                <strong>Description:</strong>
                {{ $category->description ?? 'N/A' }}
            </p>

            {{-- Status --}}
            <p>
                <strong>Status:</strong>
                {{ ucfirst($category->status) }}
            </p>

            {{-- Activate / Deactivate --}}
            <form
                action="{{ route('admin.categories.updateStatus', $category->id) }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                @if($category->status === 'active')
                    <button type="submit" name="status" value="inactive">
                        Deactivate
                    </button>
                @else
                    <button type="submit" name="status" value="active">
                        Activate
                    </button>
                @endif
            </form>

            {{-- Delete --}}
            <form
                action="{{ route('admin.categories.destroy', $category->id) }}"
                method="POST"
                onsubmit="return confirm('Are you sure you want to delete this category?')"
            >
                @csrf
                @method('DELETE')

                <button type="submit">Delete Category</button>
            </form>
        </div>

        <hr>

    @empty
        <p>No categories found.</p>
    @endforelse

    {{ $categories->links() }}

@endsection
