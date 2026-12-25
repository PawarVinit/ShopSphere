<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index(Request $request)
{
    $query = Product::where('status', 'active')
    ->where('approval_status', 'approved');

    // Search by product name
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // Filter by category
    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }

    // Product sorting
    $sort = $request->get('sort', 'latest');

    switch ($sort) {
        case 'name':
            $query->orderBy('name', 'asc');
            break;

        case 'price_low':
            $query->orderBy('price', 'asc');
            break;

        case 'price_high':
            $query->orderBy('price', 'desc');
            break;

        default:
            $query->latest();
            break;
    }

    $products = $query->paginate(10)->withQueryString();

    $categories = Category::all();

    return view('home', compact('products', 'categories'));
}

  public function show(Product $product)
{
    if (
        $product->status !== 'active' ||
        $product->approval_status !== 'approved'
    ) {
        abort(404);
    }

    // Get product reviews with customer names
    $reviews = $product->reviews()
        ->with('user')
        ->latest()
        ->get();

    $existingReview = null;
    $canReview = false;

    if (
        auth()->check() &&
        auth()->user()->role === 'customer'
    ) {
        // Check whether customer already reviewed
        $existingReview = $product->reviews()
            ->where('user_id', auth()->id())
            ->first();

        // Check completed purchase
        $hasPurchased = \App\Models\Order::where('user_id', auth()->id())
            ->where('status', 'delivered')
            ->where('payment_status', 'paid')
            ->whereHas('items', function ($query) use ($product) {
                $query->where('product_id', $product->id);
            })
            ->exists();

        $canReview = $hasPurchased && !$existingReview;
    }

    return view('products.show', compact(
        'product',
        'reviews',
        'existingReview',
        'canReview'
    ));
}
}