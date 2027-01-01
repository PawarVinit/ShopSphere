<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class ProductController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
{
    $sellerProfile = auth()->user()->sellerProfile;

    $query = $sellerProfile
        ->products()
        ->with('category');

    // Search products by name
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // Filter products by category
    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }

    // Filter products by stock level
    if ($request->stock_status === 'in_stock') {
        $query->where('stock', '>', 5);
    }

    if ($request->stock_status === 'low_stock') {
        $query->whereBetween('stock', [1, 5]);
    }

    if ($request->stock_status === 'out_of_stock') {
        $query->where('stock', 0);
    }

    // Filter products by approval status
    if ($request->filled('approval_status')) {
        $query->where('approval_status', $request->approval_status);
    }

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
    $categories = Category::where('status', 'active')->get();

    return view('products.index', compact('products', 'categories'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    $categories = Category::where('status', 'active')->get();

    return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
    $validated = $request->validated();

    $sellerProfile=auth()->user()->sellerProfile;

    $validated['slug']=\Illuminate\Support\Str::slug($validated['name']);

    $validated['seller_id']=$sellerProfile->id;

    $validated['approval_status'] = 'pending';

    if($request->hasFile('image')){
        $validated['image']=$request->file('image')
            ->store('products','public');
    }
    Product::create($validated);

    return redirect()
        ->route('seller.products.index')
        ->with('sucess','product added successfully!');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function edit(Product $product)
{
    $this->authorize('update', $product);

    $categories = Category::where('status', 'active')->get();

    return view('products.edit', compact('product', 'categories'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreProductRequest $request, Product $product)
{
    $this->authorize('update', $product);

    $validated = $request->validated();

    $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);

    if ($request->hasFile('image')) {

        // Delete the old image
        if ($product->image) {
            \Illuminate\Support\Facades\Storage::disk('public')
                ->delete($product->image);
        }

        // Store the new image
        $validated['image'] = $request->file('image')
            ->store('products', 'public');
    }

    $product->update($validated);

    return redirect()
        ->route('seller.products.index')
        ->with('success', 'Product updated successfully!');
}

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(Product $product)
{
    $this->authorize('delete', $product);

    if ($product->image) {
        \Illuminate\Support\Facades\Storage::disk('public')
            ->delete($product->image);
    }

    $product->delete();

    return redirect()
        ->route('seller.products.index')
        ->with('success', 'Product deleted successfully!');
}


public function bulkUpdateStatus(Request $request)
{
    $validated = $request->validate([
        'product_ids' => 'required|array|min:1',
        'product_ids.*' => 'required|integer|exists:products,id',
        'status' => 'required|in:active,inactive',
    ]);

    $sellerProfile = auth()->user()->sellerProfile;

    $sellerProfile->products()
        ->whereIn('id', $validated['product_ids'])
        ->update([
            'status' => $validated['status'],
        ]);

    return redirect()
        ->route('seller.products.index')
        ->with('success', 'Selected products updated successfully!');
}


}
