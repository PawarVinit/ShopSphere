<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function addToCart(Request $request, Product $product)
    {
        if ($product->status !== 'active') {
            abort(404);
        }

        $cart = Cart::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        if ($cart) {
            $cart->increment('quantity');
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'quantity' => 1,
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Product added to cart successfully!');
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
        $total += $cart->product->price * $cart->quantity;
    }

    return view('cart.index', compact('carts', 'total'));
}

// Update cart quantity
public function update(Request $request, Cart $cart)
{
    // Check cart ownership
    if ($cart->user_id !== auth()->id()) {
        abort(403);
    }

    $validated = $request->validate([
        'quantity' => 'required|integer|min:1',
    ]);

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
    // Check cart ownership
    if ($cart->user_id !== auth()->id()) {
        abort(403);
    }

    $cart->delete();

    return redirect()
        ->route('cart.index')
        ->with('success', 'Product removed from cart successfully!');
}
}