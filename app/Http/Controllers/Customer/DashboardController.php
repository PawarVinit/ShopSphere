<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $customerId = auth()->id();

        // Total Orders
        $totalOrders = Order::where('user_id', $customerId)
            ->count();

        // Orders by Status
        $pendingOrders = Order::where('user_id', $customerId)
            ->where('status', 'pending')
            ->count();

        $processingOrders = Order::where('user_id', $customerId)
            ->where('status', 'processing')
            ->count();

        $shippedOrders = Order::where('user_id', $customerId)
            ->where('status', 'shipped')
            ->count();

        $deliveredOrders = Order::where('user_id', $customerId)
            ->where('status', 'delivered')
            ->count();

        $cancelledOrders = Order::where('user_id', $customerId)
            ->where('status', 'cancelled')
            ->count();

        // Recent Orders
        $recentOrders = Order::where('user_id', $customerId)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.customer', compact(
            'totalOrders',
            'pendingOrders',
            'processingOrders',
            'shippedOrders',
            'deliveredOrders',
            'cancelledOrders',
            'recentOrders'
        ));
    }
}