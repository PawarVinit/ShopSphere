<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;

class WishlistController extends Controller
{
    // Display customer's wishlist
    public function index()
    {
        $wishlists = auth()->user()
            ->wishlists()
            ->with('product')
            ->latest()
            ->paginate(10);

        return view('wishlist.index', compact('wishlists'));
    }

    // Add product to wishlist
    public function store(Product $product)
    {
        auth()->user()->wishlists()->firstOrCreate([
            'product_id' => $product->id,
        ]);

        return back()->with('success', 'Product added to wishlist!');
    }

    // Remove product from wishlist
    public function destroy(Wishlist $wishlist)
    {
        abort_unless($wishlist->user_id === auth()->id(), 403);

        $wishlist->delete();

        return back()->with('success', 'Product removed from wishlist!');
    }
}
