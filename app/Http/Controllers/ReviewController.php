<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Store a product review
    public function store(Request $request, Product $product)
    {
        $user = auth()->user();

        // Only customers can submit reviews
        if ($user->role !== 'customer') {
            abort(403);
        }

        // Check whether customer purchased and received this product
        $hasPurchased = $user->orders()
            ->where('status', 'delivered')
            ->where('payment_status', 'paid')
            ->whereHas('items', function ($query) use ($product) {
                $query->where('product_id', $product->id);
            })
            ->exists();

        if (!$hasPurchased) {
            return back()->with(
                'error',
                'You can review only products you have purchased and received.'
            );
        }

        // Validate review
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Prevent duplicate reviews
        if (Review::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->exists()) {
            return back()->with(
                'error',
                'You have already reviewed this product.'
            );
        }

        Review::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return back()->with('success', 'Review submitted successfully!');
    }
}