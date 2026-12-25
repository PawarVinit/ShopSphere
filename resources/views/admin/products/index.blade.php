
@extends('layouts.app')

@section('title', 'Manage Categories - ShopSphere')

@section('content')

    <h2>Manage Categories</h2>

    {{-- Success Message --}}
    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <p style="color: red;">
            {{ session('error') }}
        </p>
    @endif

    {{-- Category Search --}}
    <h3>All Categories</h3>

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

    {{-- Category List --}}
    @forelse($categories as $category)

        <div>
            <p>
                <strong>Name:</strong>
                {{ $category->name }}
            </p>

            <p>
                <strong>Description:</strong>
                {{ $category->description ?? 'N/A' }}
            </p>

            {{-- Category Status --}}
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

            {{-- Delete Category --}}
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



@endsection
