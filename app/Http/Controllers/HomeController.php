<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index(Request $request)
{
    $query = Product::where('status', 'active');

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
    if ($product->status !== 'active') {
        abort(404);
    }

    return view('products.show', compact('product'));
}
}