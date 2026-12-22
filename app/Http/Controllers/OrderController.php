<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;


class OrderController extends Controller
{
    public function checkout()
    {
        $carts = Cart::where('user_id', auth()->id())
            ->with('product')
            ->get();

        if ($carts->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your cart is empty!');
        }

        $total = 0;

        foreach ($carts as $cart) {
            $total += $cart->product->price * $cart->quantity;
        }

        return view('orders.checkout', compact('carts', 'total'));
    }

    // Display customer's order history
    public function myOrders()
{
    $orders = Order::where('user_id', auth()->id())
        ->with('items.product')
        ->latest()
        ->paginate(10);

    return view('orders.index', compact('orders'));
}

// Display individual order details
public function show(Order $order)
{
    // Ensure customer can view only their own order
    if ($order->user_id !== auth()->id()) {
        abort(403);
    }

    $order->load('items.product');

    return view('orders.show', compact('order'));
}

    public function placeOrder(Request $request)
{
    $validated = $request->validate([
        'shipping_address' => 'required|string|min:10|max:1000',
    ]);

    $carts = Cart::where('user_id', auth()->id())
        ->with('product')
        ->get();

    if ($carts->isEmpty()) {
        return redirect()
            ->route('cart.index')
            ->with('error', 'Your cart is empty!');
    }

    DB::transaction(function () use ($carts, $validated) {

        $total = 0;

        foreach ($carts as $cart) {
            $product = Product::where('id', $cart->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($product->status !== 'active') {
                throw new \Exception('A product in your cart is unavailable.');
            }

            if ($product->stock < $cart->quantity) {
                throw new \Exception('Insufficient stock for ' . $product->name);
            }

            $total += $product->price * $cart->quantity;
        }

        $order = Order::create([
            'user_id' => auth()->id(),
            'total_amount' => $total,
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'shipping_address' => $validated['shipping_address'],
        ]);

        foreach ($carts as $cart) {
            $product = Product::where('id', $cart->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $cart->quantity,
                'price' => $product->price,
            ]);

            $product->decrement('stock', $cart->quantity);
        }

        Cart::where('user_id', auth()->id())->delete();
    });

    return redirect()
        ->route('cart.index')
        ->with('success', 'Order placed successfully!');
}
}