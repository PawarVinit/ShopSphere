<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    // Display all products from all sellers
    public function index()
    {
        $products = Product::with(['seller.user', 'category'])
            ->latest()
            ->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    public function updateStatus(Product $product)
{
    $newStatus = $product->status === 'active'
        ? 'inactive'
        : 'active';

    $product->update([
        'status' => $newStatus,
    ]);

    return redirect()
        ->route('admin.products.index')
        ->with('success', 'Product status updated successfully!');
}
}
