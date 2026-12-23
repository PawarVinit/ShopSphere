<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $sellerId = auth()->user()->sellerProfile->id;

        // Total Products
        $totalProducts = Product::where('seller_id', $sellerId)
            ->count();

        // Active Products
        $activeProducts = Product::where('seller_id', $sellerId)
            ->where('status', 'active')
            ->count();

        // Inactive Products
        $inactiveProducts = Product::where('seller_id', $sellerId)
            ->where('status', 'inactive')
            ->count();

        // Recent Products
        $recentProducts = Product::where('seller_id', $sellerId)
            ->latest()
            ->take(5)
            ->get();

        return view('seller.dashboard', compact(
            'totalProducts',
            'activeProducts',
            'inactiveProducts',
            'recentProducts'
        ));
    }
}