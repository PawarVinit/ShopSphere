<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Add product to cart
    public function addToCart(Request $request, Product $product)
    {
        if ($product->status !== 'active') {
            abort(404);
        }

        if ($product->stock < 1) {
            return back()->with('error', 'This product is out of stock.');
        }

        $cart = Cart::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        $newQuantity = $cart ? $cart->quantity + 1 : 1;

        if ($newQuantity > $product->stock) {
            return back()->with('error', 'Available stock limit reached.');
        }

        if ($cart) {
            $cart->update(['quantity' => $newQuantity]);
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'quantity' => 1,
            ]);
        }

        return back()->with('success', 'Product added to cart successfully!');
    }

    // Display customer's cart
    public function index()
    {
        $carts = Cart::where('user_id', auth()->id())
            ->with('product')
            ->latest()
            ->get();

        $total = 0;

        foreach ($carts as $cart) {
            if ($cart->product) {
                $total += $cart->product->price * $cart->quantity;
            }
        }

        return view('cart.index', compact('carts', 'total'));
    }

    // Update cart quantity
    public function update(Request $request, Cart $cart)
    {
        if ($cart->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $product = $cart->product;

        if (!$product || $validated['quantity'] > $product->stock) {
            return back()->with('error', 'Requested quantity exceeds available stock.');
        }

        $cart->update([
            'quantity' => $validated['quantity'],
        ]);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Cart quantity updated successfully!');
    }

    // Remove product from cart
    public function destroy(Cart $cart)
    {
        if ($cart->user_id !== auth()->id()) {
            abort(403);
        }

        $cart->delete();

        return redirect()
            ->route('cart.index')
            ->with('success', 'Product removed from cart successfully!');
    }
}