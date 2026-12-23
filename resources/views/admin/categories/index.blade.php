@extends('layouts.app')

@section('title', 'Manage Categories - ShopSphere')

@section('content')

    <h2>Manage Categories</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <h3>All Categories</h3>

    @forelse($categories as $category)
        <div>
            <p><strong>Name:</strong> {{ $category->name }}</p>
        </div>
        <hr>
    @empty
        <p>No categories found.</p>
    @endforelse

    {{ $categories->links() }}

@endsection