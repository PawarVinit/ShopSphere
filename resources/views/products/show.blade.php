@extends('layouts.app')

@section('title', $product->name . ' - ShopSphere')

@section('content')
@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

@if(session('error'))
    <p style="color: red;">{{ session('error') }}</p>
@endif

    <h2>{{ $product->name }}</h2>
    @if(auth()->check() && auth()->user()->role === 'customer')

        <form action="{{ route('wishlist.store', $product->id) }}" method="POST">
             @csrf

            <button type="submit">Add to Wishlist</button>
        </form>

    @endif
    <p>
        Average Rating:
        @if($product->reviewCount() > 0)
            {{ $product->averageRating() }} / 5
            ({{ $product->reviewCount() }} reviews)
        @else
            No ratings yet
        @endif
    </p>

    <p><strong>Price:</strong> ₹{{ $product->price }}</p>

    <p><strong>Description:</strong></p>
    <p>{{ $product->description }}</p>

    <p><strong>Available Stock:</strong> {{ $product->stock }}</p>
    {{-- Add to Cart --}}
    @if(auth()->check() && auth()->user()->role === 'customer')

        @if($product->stock > 0)

            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf

                <button type="submit">Add to Cart</button>
            </form>

        @else
            <p style="color: red;">Out of Stock</p>
        @endif

    @endif
        @if($product->image)
        <img src="{{ asset('storage/' . $product->image) }}"
             alt="{{ $product->name }}"
             width="250">
    @endif

    {{-- Add to Cart --}}
    @auth
    @if(auth()->user()->role === 'customer' && $canReview)

        <h3>Write Your Review</h3>

        <form action="{{ route('reviews.store', $product->id) }}" method="POST">
            @csrf

            @error('rating')
                <p style="color: red;">{{ $message }}</p>
            @enderror

            @error('comment')
                <p style="color: red;">{{ $message }}</p>
            @enderror

            <label>Give Your Rating:</label>

            <div class="star-rating">
                @for($i = 5; $i >= 1; $i--)
                    <input
                        type="radio"
                        id="star{{ $i }}"
                        name="rating"
                        value="{{ $i }}"
                        required
                    >
                    <label for="star{{ $i }}">★</label>
                @endfor
            </div>

            <br><br>

            <label>Comment:</label>
            <textarea name="comment"></textarea>

            <br><br>

            <button type="submit">Submit Review</button>
        </form>

    @elseif(auth()->user()->role === 'customer' && $existingReview)

        <p>You have already reviewed this product.</p>

    @elseif(auth()->user()->role === 'customer')

        <p>You can review this product after it is delivered and paid.</p>

    @endif
@endauth

    <br>
    <a href="{{ route('home') }}">Back to Home</a>
    <hr>

<h3>Customer Reviews</h3>

@forelse($reviews as $review)
    <div>
        <strong>{{ $review->user->name }}</strong>

        <p>
            Rating:
            {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
        </p>

        <p>{{ $review->comment }}</p>

        <small>{{ $review->created_at->format('d M Y') }}</small>
    </div>
    <hr>
@empty
    <p>No reviews yet. Be the first to review this product!</p>
@endforelse

@auth
    @if(auth()->user()->role === 'customer' && $canReview)

        <h3>Write Your Review</h3>

        <form action="{{ route('reviews.store', $product->id) }}" method="POST">
            @csrf

            <label>Give Your Rating:</label>

            <div class="star-rating">
                @for($i = 5; $i >= 1; $i--)
                <input
                    type="radio"
                    id="star{{ $i }}"
                    name="rating"
                    value="{{ $i }}"
                    required
                >
            <label for="star{{ $i }}">★</label>
    @endfor
</div>

            <br><br>

            <label>Comment:</label>
            <textarea name="comment"></textarea>

            <br><br>

            <button type="submit">Submit Review</button>
        </form>


    <h3>Edit Your Review</h3>

    <form action="{{ route('reviews.update', $existingReview->id) }}" method="POST">
        @csrf
        @error('rating')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        @error('comment')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        @method('PUT')

        <label>Rating:</label>
        <select name="rating" required>
            @for($i = 1; $i <= 5; $i++)
                <option value="{{ $i }}"
                    {{ $existingReview->rating == $i ? 'selected' : '' }}>
                    {{ $i }} Stars
                </option>
            @endfor
        </select>

        <br><br>

        <label>Comment:</label>
        <textarea name="comment">{{ $existingReview->comment }}</textarea>

        <br><br>

        <button type="submit">Update Review</button>
    </form>

    @elseif(auth()->user()->role === 'customer')
        <p>You can review this product after it is delivered and paid.</p>
    @endif
@endauth
@endsection