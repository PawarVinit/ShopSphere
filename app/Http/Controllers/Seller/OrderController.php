<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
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