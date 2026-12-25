<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class SalesReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::where('payment_status', 'paid');

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Total revenue
        $totalRevenue = (clone $query)->sum('total_amount');

        // Total paid orders
        $totalPaidOrders = (clone $query)->count();

        // Date-wise sales
        $dailySales = (clone $query)
            ->selectRaw('DATE(created_at) as sale_date, COUNT(*) as total_orders, SUM(total_amount) as total_sales')
            ->groupBy('sale_date')
            ->orderBy('sale_date', 'desc')
            ->get();

        return view('admin.sales-reports.index', compact(
            'totalRevenue',
            'totalPaidOrders',
            'dailySales'
        ));
    }
}