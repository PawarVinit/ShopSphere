<?php

namespace App\Http\Controllers\Seller;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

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

        // Pending Approval Products
        $pendingApprovalProducts = Product::where('seller_id', $sellerId)
            ->where('approval_status', 'pending')
            ->count();

        // Approved Products
        $approvedProducts = Product::where('seller_id', $sellerId)
            ->where('approval_status', 'approved')
            ->count();

        // Rejected Products
        $rejectedProducts = Product::where('seller_id', $sellerId)
            ->where('approval_status', 'rejected')
            ->count();

        // Recent Products
        $recentProducts = Product::where('seller_id', $sellerId)
            ->latest()
            ->take(5)
            ->get();

        // Low Stock Products
        $lowStockProducts = Product::where('seller_id', $sellerId)
            ->where('stock', '<=', 5)
            ->where('stock', '>', 0)
            ->get();

        // Out of Stock Products
        $outOfStockProducts = Product::where('seller_id', $sellerId)
            ->where('stock', 0)
            ->get();

        // Seller's Order Items
        $sellerItems = OrderItem::whereHas('product', function ($query) use ($sellerId) {
            $query->where('seller_id', $sellerId);
        });

        // Total Products Sold
        $totalProductsSold = (clone $sellerItems)->sum('quantity');

        // Best Selling Products
        $bestSellingProducts = (clone $sellerItems)
            ->selectRaw('product_id, SUM(quantity) as total_sold')
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->with('product')
            ->take(5)
            ->get();

        // Top Revenue Products
        $topRevenueProducts = (clone $sellerItems)
            ->selectRaw('product_id, SUM(price * quantity) as total_revenue')
            ->groupBy('product_id')
            ->orderByDesc('total_revenue')
            ->with('product')
            ->take(5)
            ->get();

        // Total Revenue from Paid Orders
        $totalRevenue = (clone $sellerItems)
            ->whereHas('order', function ($query) {
                $query->where('payment_status', 'paid');
            })
            ->selectRaw('COALESCE(SUM(price * quantity), 0) as revenue')
            ->value('revenue');

        // Revenue Today
        $revenueToday = (clone $sellerItems)
            ->whereHas('order', function ($query) {
                $query->where('payment_status', 'paid')
                    ->whereDate('created_at', today());
            })
            ->sum(\DB::raw('price * quantity'));

        // Revenue This Week
        $revenueThisWeek = (clone $sellerItems)
            ->whereHas('order', function ($query) {
                $query->where('payment_status', 'paid')
                    ->whereBetween('created_at', [
                        now()->startOfWeek(),
                        now()->endOfWeek()
                    ]);
            })
            ->sum(\DB::raw('price * quantity'));

        // Revenue This Month
        $revenueThisMonth = (clone $sellerItems)
            ->whereHas('order', function ($query) {
                $query->where('payment_status', 'paid')
                    ->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year);
            })
            ->sum(\DB::raw('price * quantity'));

        // Total Orders Containing Seller Products
        $totalOrders = Order::whereHas('items.product', function ($query) use ($sellerId) {
            $query->where('seller_id', $sellerId);
        })->count();

        // Base query for seller orders
        $sellerOrders = Order::whereHas('items.product', function ($query) use ($sellerId) {
            $query->where('seller_id', $sellerId);
        });

        // Orders Received Today
        $todayOrders = (clone $sellerOrders)
            ->whereDate('created_at', today())
            ->count();

        // Base query for seller customers
        $sellerCustomers = Order::whereHas('items.product', function ($query) use ($sellerId) {
            $query->where('seller_id', $sellerId);
        });

        // Total Unique Customers
        $totalCustomers = (clone $sellerCustomers)
            ->distinct('user_id')
            ->count('user_id');

        // New Customers Today
        $newCustomersToday = (clone $sellerCustomers)
            ->whereDate('created_at', today())
            ->distinct('user_id')
            ->count('user_id');

        // New Customers This Month
        $newCustomersThisMonth = (clone $sellerCustomers)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->distinct('user_id')
            ->count('user_id');

        // Orders Received This Week
        $thisWeekOrders = (clone $sellerOrders)
            ->whereBetween('created_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])
            ->count();

        // Orders Received This Month
        $thisMonthOrders = (clone $sellerOrders)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();


        // Recent Orders
        $recentOrders = Order::whereHas('items.product', function ($query) use ($sellerId) {
            $query->where('seller_id', $sellerId);
        })

            ->with(['items.product', 'user'])
            ->latest()
            ->take(5)
            ->get();



        // Orders Grouped by Status
        $pendingOrders = Order::where('status', 'pending')
            ->whereHas('items.product', function ($query) use ($sellerId) {
                $query->where('seller_id', $sellerId);
            })->count();

        $processingOrders = Order::where('status', 'processing')
            ->whereHas('items.product', function ($query) use ($sellerId) {
                $query->where('seller_id', $sellerId);
            })->count();

        $shippedOrders = Order::where('status', 'shipped')
            ->whereHas('items.product', function ($query) use ($sellerId) {
                $query->where('seller_id', $sellerId);
            })->count();

        $deliveredOrders = Order::where('status', 'delivered')
            ->whereHas('items.product', function ($query) use ($sellerId) {
                $query->where('seller_id', $sellerId);
            })->count();

        $cancelledOrders = Order::where('status', 'cancelled')
            ->whereHas('items.product', function ($query) use ($sellerId) {
                $query->where('seller_id', $sellerId);
            })->count();

        return view('seller.dashboard', compact(
            'totalProducts',
            'activeProducts',
            'inactiveProducts',
            'recentProducts',
            'totalRevenue',
            'totalOrders',
            'totalProductsSold',
            'pendingOrders',
            'processingOrders',
            'shippedOrders',
            'deliveredOrders',
            'cancelledOrders',
            'lowStockProducts',
            'outOfStockProducts',
            'pendingApprovalProducts',
            'approvedProducts',
            'rejectedProducts',
            'recentOrders',
            'todayOrders',
            'thisWeekOrders',
            'thisMonthOrders',
            'revenueToday',
            'revenueThisWeek',
            'revenueThisMonth',
            'totalCustomers',
            'newCustomersToday',
            'newCustomersThisMonth',
            'bestSellingProducts',
            'topRevenueProducts',
        ));
    }
}