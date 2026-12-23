<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\OrderItem;


class OrderController extends Controller
{
    public function updateItemStatus(Request $request, OrderItem $item)
{
    $validated = $request->validate([
        'status' => 'required|in:processing,shipped,delivered',
    ]);

    $sellerId = auth()->user()->sellerProfile->id;

    // Ensure this product belongs to the logged-in seller
    abort_unless(
        $item->product && $item->product->seller_id == $sellerId,
        403
    );

    $item->update([
        'status' => $validated['status'],
    ]);

    return back()->with('success', 'Product order status updated successfully.');
}

    public function index()
    {
        $sellerId = auth()->user()->sellerProfile->id;

        $orders = Order::whereHas('items.product', function ($query) use ($sellerId) {
            $query->where('seller_id', $sellerId);
        })
        ->with(['user', 'items.product'])
        ->latest()
        ->paginate(10);

        return view('seller.orders.index', compact('orders'));
    }
}