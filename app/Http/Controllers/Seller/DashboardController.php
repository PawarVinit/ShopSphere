<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $sellerProfile = auth()->user()->sellerProfile;

        $sellerId = $sellerProfile->id;

        // =====================================
        // PRODUCT STATISTICS
        // =====================================

        // Total Products
        $totalProducts = Product::where('seller_id', $sellerId)->count();

        // Active Products
        $activeProducts = Product::where('seller_id', $sellerId)
            ->where('status', 'active')
            ->count();

        // Inactive Products
        $inactiveProducts = Product::where('seller_id', $sellerId)
            ->where('status', 'inactive')
            ->count();

        // Approval Statistics
        $pendingApprovalProducts = Product::where('seller_id', $sellerId)
            ->where('approval_status', 'pending')
            ->count();

        $approvedProducts = Product::where('seller_id', $sellerId)
            ->where('approval_status', 'approved')
            ->count();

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

        // =====================================
        // SELLER ORDER ITEMS
        // =====================================

        $sellerItems = OrderItem::whereHas('product', function ($query) use ($sellerId) {
            $query->where('seller_id', $sellerId);
        });

        // Total Products Sold
        $totalProductsSold = (clone $sellerItems)->sum('quantity');

        // =====================================
        // PRODUCT PERFORMANCE
        // =====================================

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

        // =====================================
        // REVENUE STATISTICS
        // =====================================

        // Total Revenue from Paid Orders
        $totalRevenue = (clone $sellerItems)
            ->whereHas('order', function ($query) {
                $query->where('payment_status', 'paid');
            })
            ->sum(DB::raw('price * quantity'));


        // Paid Sales
        $paidSales = (clone $sellerItems)
            ->whereHas('order', function ($query) {
                $query->where('payment_status', 'paid');
            })
            ->sum(DB::raw('price * quantity'));

        // Unpaid Sales
        $unpaidSales = (clone $sellerItems)
            ->whereHas('order', function ($query) {
                $query->where('payment_status', 'unpaid');
            })
            ->sum(DB::raw('price * quantity'));


        // Revenue Today
        $revenueToday = (clone $sellerItems)
            ->whereHas('order', function ($query) {
                $query->where('payment_status', 'paid')
                    ->whereDate('created_at', today());
            })
            ->sum(DB::raw('price * quantity'));


        // Revenue Yesterday
        $revenueYesterday = (clone $sellerItems)
            ->whereHas('order', function ($query) {
                $query->where('payment_status', 'paid')
                    ->whereDate('created_at', now()->subDay()->toDateString());
            })
            ->sum(DB::raw('price * quantity'));

        // Revenue Last 7 Days (including today)
        $revenueLast7Days = (clone $sellerItems)
            ->whereHas('order', function ($query) {
                $query->where('payment_status', 'paid')
                    ->whereBetween('created_at', [
                        now()->subDays(6)->startOfDay(),
                        now()
                    ]);
            })
            ->sum(DB::raw('price * quantity'));

        // Revenue Last 30 Days (including today)
        $revenueLast30Days = (clone $sellerItems)
            ->whereHas('order', function ($query) {
                $query->where('payment_status', 'paid')
                    ->whereBetween('created_at', [
                        now()->subDays(29)->startOfDay(),
                        now()
                    ]);
            })
            ->sum(DB::raw('price * quantity'));

        // Revenue This Week
        $revenueThisWeek = (clone $sellerItems)
            ->whereHas('order', function ($query) {
                $query->where('payment_status', 'paid')
                    ->whereBetween('created_at', [
                        now()->startOfWeek(),
                        now()->endOfWeek()
                    ]);
            })
            ->sum(DB::raw('price * quantity'));

        // Revenue This Month
        $revenueThisMonth = (clone $sellerItems)
            ->whereHas('order', function ($query) {
                $query->where('payment_status', 'paid')
                    ->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year);
            })
            ->sum(DB::raw('price * quantity'));

        // Revenue Previous Month
        $revenuePreviousMonth = (clone $sellerItems)
            ->whereHas('order', function ($query) {
                $query->where('payment_status', 'paid')
                    ->whereMonth('created_at', now()->subMonth()->month)
                    ->whereYear('created_at', now()->subMonth()->year);
            })
            ->sum(DB::raw('price * quantity'));

        // Monthly Revenue Target
        // Get Monthly Revenue Target from Seller Profile
        $monthlyRevenueTarget = $sellerProfile->monthly_revenue_target;
        // Revenue Target Progress
        $revenueTargetProgress = $monthlyRevenueTarget > 0
            ? ($revenueThisMonth / $monthlyRevenueTarget) * 100
            : 0;

        // Remaining Revenue to Reach Target
        $remainingRevenueTarget = max(
            $monthlyRevenueTarget - $revenueThisMonth,
            0
        );

        // Revenue Target Deadline Tracker

        $today = now();

        $daysInCurrentMonth = $today->daysInMonth;

        $daysRemainingInMonth = $today->copy()->endOfMonth()->day
            - $today->day;

        $daysRemainingInMonth += 1;

        $requiredDailyRevenue = $daysRemainingInMonth > 0
            ? $remainingRevenueTarget / $daysRemainingInMonth
            : $remainingRevenueTarget;

        // Limit progress to 100%
        $revenueTargetProgress = min($revenueTargetProgress, 100);

        // Revenue Performance Status
        if ($revenueTargetProgress >= 75) {
            $revenuePerformanceStatus = 'High';
        } elseif ($revenueTargetProgress >= 40) {
            $revenuePerformanceStatus = 'Moderate';
        } else {
            $revenuePerformanceStatus = 'Low';
        }

        // Revenue Target Achievement Notification
        if ($revenueThisMonth >= $monthlyRevenueTarget) {
            $revenueTargetNotification = 'Congratulations! You have achieved your monthly revenue target.';
        } else {
            $revenueTargetNotification = 'Keep going! You have not achieved your monthly revenue target yet.';
        }

        // Revenue Target Milestone Alerts
        if ($revenueTargetProgress >= 100) {
            $revenueMilestoneNotification = 'Excellent! You have reached 100% of your monthly revenue target.';
        } elseif ($revenueTargetProgress >= 75) {
            $revenueMilestoneNotification = 'Great progress! You have reached 75% of your monthly revenue target.';
        } elseif ($revenueTargetProgress >= 50) {
            $revenueMilestoneNotification = 'Good work! You have reached 50% of your monthly revenue target.';
        } elseif ($revenueTargetProgress >= 25) {
            $revenueMilestoneNotification = 'Keep going! You have reached 25% of your monthly revenue target.';
        } else {
            $revenueMilestoneNotification = 'Your first milestone is 25%. Keep working towards your target!';
        }

        // Revenue Difference
        $revenueDifference = $revenueThisMonth - $revenuePreviousMonth;

        // Revenue Percentage Change
        $revenuePercentageChange = $revenuePreviousMonth > 0
            ? ($revenueDifference / $revenuePreviousMonth) * 100
            : 0;

        // Revenue Growth Status
        if ($revenueDifference > 0) {
            $revenueGrowthStatus = 'Growing';
        } elseif ($revenueDifference < 0) {
            $revenueGrowthStatus = 'Declining';
        } else {
            $revenueGrowthStatus = 'No Change';
        }
        // =====================================
        // ORDER STATISTICS
        // =====================================

        // Base Query for Seller Orders
        $sellerOrders = Order::whereHas('items.product', function ($query) use ($sellerId) {
            $query->where('seller_id', $sellerId);
        });

        // Total Orders
        $totalOrders = (clone $sellerOrders)->count();

        // Average Order Value
        $averageOrderValue = $totalOrders > 0
            ? $totalRevenue / $totalOrders
            : 0;

        // Orders Today
        $todayOrders = (clone $sellerOrders)
            ->whereDate('created_at', today())
            ->count();

        // Orders This Week
        $thisWeekOrders = (clone $sellerOrders)
            ->whereBetween('created_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])
            ->count();

        // Orders This Month
        $thisMonthOrders = (clone $sellerOrders)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Orders Grouped by Status
        $pendingOrders = (clone $sellerOrders)
            ->where('status', 'pending')
            ->count();

        $processingOrders = (clone $sellerOrders)
            ->where('status', 'processing')
            ->count();

        $shippedOrders = (clone $sellerOrders)
            ->where('status', 'shipped')
            ->count();

        $deliveredOrders = (clone $sellerOrders)
            ->where('status', 'delivered')
            ->count();

        $cancelledOrders = (clone $sellerOrders)
            ->where('status', 'cancelled')
            ->count();

        // Recent Orders
        $recentOrders = (clone $sellerOrders)
            ->with(['items.product', 'user'])
            ->latest()
            ->take(5)
            ->get();

        // =====================================
        // CUSTOMER STATISTICS
        // =====================================

        $sellerCustomers = Order::whereHas('items.product', function ($query) use ($sellerId) {
            $query->where('seller_id', $sellerId);
        });

        // Total Unique Customers
        $totalCustomers = (clone $sellerCustomers)
            ->distinct()
            ->count('user_id');

        // Customers Today
        $newCustomersToday = (clone $sellerCustomers)
            ->whereDate('created_at', today())
            ->distinct()
            ->count('user_id');

        // Customers This Month
        $newCustomersThisMonth = (clone $sellerCustomers)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->distinct()
            ->count('user_id');

        // =====================================
        // DAY 67 - DASHBOARD CHART DATA
        // =====================================

        // Last 6 Months Labels
        $monthKeys = [];
        $monthlyLabels = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->copy()->subMonths($i);

            $monthKeys[] = $month->format('Y-m');
            $monthlyLabels[] = $month->format('M Y');
        }

        $startDate = now()->copy()->subMonths(5)->startOfMonth();
        $endDate = now();

        // Monthly Revenue Chart
        $monthlyRevenueResults = (clone $sellerItems)
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.payment_status', 'paid')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->selectRaw("
                DATE_FORMAT(orders.created_at, '%Y-%m') as month_key,
                SUM(order_items.price * order_items.quantity) as total_revenue
            ")
            ->groupBy('month_key')
            ->pluck('total_revenue', 'month_key');

        $monthlyRevenueChart = [];

        foreach ($monthKeys as $key) {
            $monthlyRevenueChart[] = (float) ($monthlyRevenueResults[$key] ?? 0);
        }

        // Monthly Revenue Target Achievement History
        $monthlyRevenueAchievementStatus = [];

        foreach ($monthlyRevenueChart as $revenue) {

            if ($revenue >= $monthlyRevenueTarget) {
                $monthlyRevenueAchievementStatus[] = 'Achieved';
            } else {
                $monthlyRevenueAchievementStatus[] = 'Not Achieved';
            }
        }

        // Monthly Orders Chart
        $monthlyOrderResults = (clone $sellerOrders)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw("
                DATE_FORMAT(created_at, '%Y-%m') as month_key,
                COUNT(*) as total_orders
            ")
            ->groupBy('month_key')
            ->pluck('total_orders', 'month_key');

        $monthlyOrdersChart = [];

        foreach ($monthKeys as $key) {
            $monthlyOrdersChart[] = (int) ($monthlyOrderResults[$key] ?? 0);
        }

        // Best Selling Products Chart
        $bestSellingProductLabels = $bestSellingProducts
            ->map(function ($item) {
                return $item->product->name ?? 'Product unavailable';
            })
            ->values()
            ->all();

        $bestSellingProductData = $bestSellingProducts
            ->pluck('total_sold')
            ->map(fn($quantity) => (int) $quantity)
            ->values()
            ->all();

        // =====================================
        // RETURN SELLER DASHBOARD
        // =====================================


        return view('seller.dashboard', compact(
            'totalProducts',
            'activeProducts',
            'inactiveProducts',
            'recentProducts',

            'totalRevenue',
            'paidSales',
            'unpaidSales',
            'averageOrderValue',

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
            'revenueYesterday',
            'revenueLast7Days',
            'revenueLast30Days',

            'totalCustomers',
            'newCustomersToday',
            'newCustomersThisMonth',

            'bestSellingProducts',
            'topRevenueProducts',

            'monthlyLabels',
            'monthlyRevenueChart',
            'monthlyRevenueAchievementStatus',
            'monthlyOrdersChart',

            'bestSellingProductLabels',
            'bestSellingProductData',

            'revenuePreviousMonth',
            'revenueDifference',
            'revenuePercentageChange',
            'revenueGrowthStatus',

            'monthlyRevenueTarget',
            'revenueTargetProgress',
            'revenuePerformanceStatus',
            'remainingRevenueTarget',
            'revenueTargetNotification',
            'revenueMilestoneNotification',

            'daysInCurrentMonth',
            'daysRemainingInMonth',
            'requiredDailyRevenue',
        ));

    }



    public function exportSalesReport(Request $request)
    {
        $sellerId = auth()->user()->sellerProfile->id;

        $query = OrderItem::with(['product', 'order.user'])
            ->whereHas('product', function ($query) use ($sellerId) {
                $query->where('seller_id', $sellerId);
            })
            ->whereHas('order', function ($query) use ($request) {

                // Filter by date range
                if ($request->filled('date_from')) {
                    $query->whereDate('created_at', '>=', $request->date_from);
                }

                if ($request->filled('date_to')) {
                    $query->whereDate('created_at', '<=', $request->date_to);
                }

                // Filter by payment status
                if ($request->filled('payment_status')) {
                    $query->where('payment_status', $request->payment_status);
                }

                // Filter by order status
                if ($request->filled('order_status')) {
                    $query->where('status', $request->order_status);
                }
            });

        $orderItems = $query->get();

        return response()->streamDownload(function () use ($orderItems) {

            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Order ID',
                'Customer Name',
                'Product Name',
                'Quantity',
                'Price',
                'Total Amount',
                'Order Date',
                'Payment Status',
                'Order Status'

            ]);

            foreach ($orderItems as $item) {
                fputcsv($file, [
                    $item->order->id ?? 'N/A',
                    $item->order->user->name ?? 'N/A',
                    $item->product->name ?? 'Product unavailable',
                    $item->quantity,
                    $item->price,
                    $item->price * $item->quantity,
                    $item->order->created_at ?? 'N/A',
                    $item->order->payment_status ?? 'N/A',
                    $item->order->status ?? 'N/A'
                ]);
            }

            fclose($file);

        }, 'seller-sales-report.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }


}
