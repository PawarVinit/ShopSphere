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

    // Prevent status updates for cancelled orders
    abort_if(
        !$item->order || $item->order->status === 'cancelled',
        403,
        'Cannot update items from a cancelled order.'
);

    $item->update([
        'status' => $validated['status'],
    ]);

    return back()->with('success', 'Product order status updated successfully.');
}

    public function index()
{
    $sellerId = auth()->user()->sellerProfile->id;

    // Base query: Orders containing this seller's products
    $sellerOrders = Order::whereHas('items.product', function ($query) use ($sellerId) {
        $query->where('seller_id', $sellerId);
    });

    // Total Orders
    $totalOrders = (clone $sellerOrders)->count();

    // Orders by Status
    $pendingOrders = (clone $sellerOrders)
        ->where('status', 'pending')->count();

    $processingOrders = (clone $sellerOrders)
        ->where('status', 'processing')->count();

    $shippedOrders = (clone $sellerOrders)
        ->where('status', 'shipped')->count();

    $deliveredOrders = (clone $sellerOrders)
        ->where('status', 'delivered')->count();

    $cancelledOrders = (clone $sellerOrders)
        ->where('status', 'cancelled')->count();

    // Paginated Orders
    $orders = (clone $sellerOrders)
        ->with(['user', 'items.product'])
        ->latest()
        ->paginate(10);

    return view('seller.orders.index', compact(
        'orders',
        'totalOrders',
        'pendingOrders',
        'processingOrders',
        'shippedOrders',
        'deliveredOrders',
        'cancelledOrders'
    ));
}
}