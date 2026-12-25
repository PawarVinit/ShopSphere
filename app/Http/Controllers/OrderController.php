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
    if (!$cart->product || $cart->product->status !== 'active') {
        return redirect()
            ->route('cart.index')
            ->with('error', 'A product in your cart is no longer available.');
    }

    $total += $cart->product->price * $cart->quantity;
}

        return view('orders.checkout', compact('carts', 'total'));
    }


// Display customer's order history with status filter
public function myOrders(Request $request)
{
    $query = Order::where('user_id', auth()->id())
        ->with('items.product');

    // Filter orders by status
    if ($request->filled('status')) {
        $request->validate([
            'status' => 'in:pending,processing,shipped,delivered,cancelled',
        ]);

        $query->where('status', $request->status);
    }

    $orders = $query->latest()
        ->paginate(10)
        ->withQueryString();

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

    try {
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

} catch (\Exception $e) {
    return redirect()
        ->route('cart.index')
        ->with('error', $e->getMessage());
}
    return redirect()
        ->route('cart.index')
        ->with('success', 'Order placed successfully!');
}


    // Cancel customer's own order and restore stock
    public function cancel(Order $order)
    {
        $cancelled = DB::transaction(function () use ($order) {

            $lockedOrder = Order::where('id', $order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Customer can cancel only their own order
            abort_unless(
                $lockedOrder->user_id === auth()->id(),
                403
            );

            // Only pending or processing orders can be cancelled
            if (!in_array($lockedOrder->status, ['pending', 'processing'])) {
                return false;
            }

            foreach ($lockedOrder->items as $item) {
                $product = Product::where('id', $item->product_id)
                    ->lockForUpdate()
                    ->first();

                if ($product) {
                    $product->increment('stock', $item->quantity);
                }
            }

            $lockedOrder->update([
                'status' => 'cancelled',
            ]);

            return true;
        });

        if (!$cancelled) {
            return back()->with(
                'error',
                'This order can no longer be cancelled.'
            );
        }

        return redirect()
            ->route('orders.index')
            ->with('success', 'Order cancelled and product stock restored!');
    }

}