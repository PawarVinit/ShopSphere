<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::where('status', 'active')
            ->latest()
            ->get();

        return view('home', compact('products'));
    }

    public function show(Product $product)
{
    if ($product->status !== 'active') {
        abort(404);
    }

    return view('products.show', compact('product'));
}
}