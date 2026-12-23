<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Display all customer orders
    public function index()
{
    $sellerId = auth()->id();

    $orders = Order::whereHas('items.product', function ($query) use ($sellerId) {
        $query->where('seller_id', $sellerId);
    })
    ->with([
        'user',
        'items' => function ($query) use ($sellerId) {
            $query->whereHas('product', function ($productQuery) use ($sellerId) {
                $productQuery->where('seller_id', $sellerId);
            })->with('product');
        }
    ])
    ->latest()
    ->paginate(10);

    return view('seller.orders.index', compact('orders'));
}
    // Update customer order status
public function updateStatus(Request $request, Order $order)
{
    $validated = $request->validate([
        'status' => 'required|in:pending,processing,shipped,delivered',
    ]);

    $order->update([
        'status' => $validated['status'],
    ]);

    return redirect()
        ->route('admin.orders.index')
        ->with('success', 'Order status updated successfully!');
}
}