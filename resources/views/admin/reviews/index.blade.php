
@extends('layouts.app')

@section('title', 'Manage Customer Reviews')

@section('content')

    <h2>Customer Reviews Management</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @forelse($reviews as $review)

        <div style="border: 1px solid #ccc; padding: 15px; margin-bottom: 15px;">

            <h3>{{ $review->product->name }}</h3>

            <p>
                Customer:
                {{ $review->user->name }}
            </p>

            <p>
                Rating:
                {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
            </p>

            <p>
                Comment:
                {{ $review->comment ?? 'No comment provided' }}
            </p>

            <small>
                {{ $review->created_at->format('d M Y') }}
            </small>

            <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this review?')">
                @csrf
                @method('DELETE')

                <button type="submit">Delete Review</button>
            </form>

        </div>

    @empty

        <p>No customer reviews found.</p>

    @endforelse

    {{ $reviews->links() }}

@endsection
