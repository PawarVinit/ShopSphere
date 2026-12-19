<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreProductRequest;
use App\Models\Category;
use App\Models\Product;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $sellerProfile = auth()->user()->sellerProfile;

    $products = $sellerProfile
        ->products()
        ->with('category')
        ->latest()
        ->get();

    return view('products.index', compact('products'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    $categories = Category::all();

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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
