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
    $orders = Order::with([
        'user',
        'items.product'
    ])
    ->latest()
    ->paginate(10);

    return view('admin.orders.index', compact('orders'));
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