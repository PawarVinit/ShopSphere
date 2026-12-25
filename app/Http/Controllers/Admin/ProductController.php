<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Display all products from all sellers
public function index()
{
    $products = Product::with(['seller.user', 'category'])
        ->latest()
        ->paginate(10);

    $categories = \App\Models\Category::all();

    return view('admin.products.index', compact('products', 'categories'));
}

   public function updateApprovalStatus(Request $request, Product $product)
{
    $validated = $request->validate([
        'approval_status' => 'required|in:approved,rejected',
    ]);

    $product->update([
        'approval_status' => $validated['approval_status'],
    ]);

    return redirect()
        ->route('admin.products.index')
        ->with('success', 'Product approval status updated successfully!');
}
}
