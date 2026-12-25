<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Display all customer orders
 // Display all customer orders with status filter and search
public function index(Request $request)
{
    $query = Order::with([
        'user',
        'items.product'
    ]);

    // Filter by status
    if ($request->filled('status')) {
        $request->validate([
            'status' => 'in:pending,processing,shipped,delivered,cancelled',
        ]);

        $query->where('status', $request->status);
    }

    // Search by order ID, customer name or email
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('id', $search)
                ->orWhereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
        });
    }

    $orders = $query->latest()
        ->paginate(10)
        ->withQueryString();

    return view('admin.orders.index', compact('orders'));
}

// Display complete details of a customer order
public function show(Order $order)
{
    $order->load([
        'user',
        'items.product'
    ]);

    return view('admin.orders.show', compact('order'));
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

    // Cancel order and restore product stock
    public function cancel(Order $order)
    {
        if (!in_array($order->status, ['pending', 'processing'])) {
            return back()->with(
                'error',
                'Only pending or processing orders can be cancelled.'
            );
        }

        DB::transaction(function () use ($order) {

            $order = Order::where('id', $order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($order->status, ['pending', 'processing'])) {
                throw new \Exception('This order cannot be cancelled.');
            }

            foreach ($order->items as $item) {
                $product = Product::where('id', $item->product_id)
                    ->lockForUpdate()
                    ->first();

                if ($product) {
                    $product->increment('stock', $item->quantity);
                }
            }

            $order->update([
                'status' => 'cancelled',
            ]);
        });

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Order cancelled and product stock restored!');
    }
}