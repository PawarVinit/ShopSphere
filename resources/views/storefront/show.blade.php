@extends('layouts.app')

@section('title', $product->name . ' - ShopSphere')

@section('content')
    @if(session('success'))
    <p style="color: green;">
        {{ session('success') }}
    </p>
    @endif

    @if(session('error'))
        <p style="color: red;">
            {{ session('error') }}
        </p>
    @endif
    <h2>{{ $product->name }}</h2>

    <p><strong>Price:</strong> ₹{{ $product->price }}</p>

    <p><strong>Description:</strong></p>
    <p>{{ $product->description }}</p>

    <p><strong>Available Stock:</strong> {{ $product->stock }}</p>

    @if($product->image)
        <img src="{{ asset('storage/' . $product->image) }}"
             alt="{{ $product->name }}"
             width="250">
    @endif

    {{-- Add to Cart --}}
    @auth
        @if(auth()->user()->role === 'customer')
            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                <button type="submit">Add to Cart</button>
            </form>
        @endif
    @else
        <a href="{{ route('login') }}">Login to Add to Cart</a>
    @endauth

    <hr>

    {{-- Customer Reviews --}}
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

            {{-- Edit own review --}}
            @auth
                @if($review->user_id === auth()->id())
                    <form action="{{ route('reviews.update', $review->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <label>Update Rating:</label>

                        <select name="rating" required>
                            @for($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}"
                                    {{ $review->rating == $i ? 'selected' : '' }}>
                                    {{ $i }} Stars
                                </option>
                            @endfor
                        </select>

                        <textarea name="comment">{{ $review->comment }}</textarea>

                        <button type="submit">Update Review</button>
                    </form>
                @endif
            @endauth
        </div>

        <hr>

    @empty
        <p>No reviews yet. Be the first to review this product!</p>
    @endforelse

    {{-- Add Review Form --}}
    @auth
        @if(auth()->user()->role === 'customer' && $canReview)

            <h3>Write Your Review</h3>

            <form action="{{ route('reviews.store', $product->id) }}" method="POST">
                @csrf

                <label>Rating:</label>

                <select name="rating" required>
                    <option value="">Select Rating</option>
                    <option value="1">1 Star</option>
                    <option value="2">2 Stars</option>
                    <option value="3">3 Stars</option>
                    <option value="4">4 Stars</option>
                    <option value="5">5 Stars</option>
                </select>

                @error('rating')
                    <p style="color:red;">{{ $message }}</p>
                @enderror

                <label>Comment:</label>

                <textarea name="comment">{{ old('comment') }}</textarea>

                @error('comment')
                    <p style="color:red;">{{ $message }}</p>
                @enderror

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

            <label>Rating:</label>
            <select name="rating" required>
                <option value="">Select Rating</option>
                @for($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}">{{ $i }} Stars</option>
                @endfor
            </select>

            <label>Comment:</label>
            <textarea name="comment"></textarea>

            <button type="submit">Submit Review</button>
        </form>

    @elseif(auth()->user()->role === 'customer' && $existingReview)
        <p>You have already reviewed this product.</p>

    @elseif(auth()->user()->role === 'customer')
        <p>You can review this product after it is delivered and paid.</p>
    @endif
@endauth
<style>
    .star-rating {
        display: inline-flex;
        flex-direction: row-reverse;
        gap: 5px;
    }

    .star-rating input {
        display: none;
    }

    .star-rating label {
        font-size: 35px;
        color: #ccc;
        cursor: pointer;
        transition: color 0.2s ease;
    }

    .star-rating label:hover,
    .star-rating label:hover ~ label,
    .star-rating input:checked ~ label {
        color: #ffc107;
    }
</style>
@endsection