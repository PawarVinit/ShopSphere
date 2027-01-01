
@extends('layouts.app')

@section('title', 'Seller Dashboard - ShopSphere')

    @section('content')

        <h2>Seller Dashboard</h2>
        <hr>

        {{-- Product Statistics --}}
        <h3>My Product Statistics</h3>

        <div class="card">
            <h4>Total Products</h4>
            <p>{{ $totalProducts }}</p>
        </div>

        <div class="card">
            <h4>Active Products</h4>
            <p>{{ $activeProducts }}</p>
        </div>

        <div class="card">
            <h4>Inactive Products</h4>
            <p>{{ $inactiveProducts }}</p>
        </div>

        <div class="card">
            <h4>Pending Approval Products</h4>
            <p>{{ $pendingApprovalProducts }}</p>
        </div>

        <div class="card">
            <h4>Approved Products</h4>
            <p>{{ $approvedProducts }}</p>
        </div>

        <div class="card">
            <h4>Rejected Products</h4>
            <p>{{ $rejectedProducts }}</p>
        </div>

        <hr>

        {{-- Recent Products --}}
        <h3>My Recent Products</h3>

        @forelse($recentProducts as $product)
            <div class="card">
                <h4>{{ $product->name }}</h4>
                <p>Price: ₹{{ number_format($product->price, 2) }}</p>
                <p>Status: {{ ucfirst($product->status) }}</p>
                <p>Stock: {{ $product->stock }}</p>
            </div>
        @empty
            <p>You have not added any products yet.</p>
        @endforelse

        <hr>

        {{-- Product Stock Alerts --}}
        <h3>Product Stock Alerts</h3>

        <h4>Low Stock Products (1–5 items)</h4>

        @forelse($lowStockProducts as $product)
            <div class="card">
                <p>{{ $product->name }} - Only {{ $product->stock }} left!</p>
            </div>
        @empty
            <p>No low-stock products.</p>
        @endforelse

        <h4>Out of Stock Products</h4>

        @forelse($outOfStockProducts as $product)
            <div class="card">
                <p>{{ $product->name }} - Out of Stock</p>
            </div>
        @empty
            <p>No out-of-stock products.</p>
        @endforelse

        <hr>

        {{-- Sales Statistics --}}
        <h3>My Sales Statistics</h3>

        <div class="card">
            <h4>Total Revenue</h4>
            <p>₹{{ number_format($totalRevenue, 2) }}</p>
        </div>

        <div class="card">
            <h4>Total Orders</h4>
            <p>{{ $totalOrders }}</p>
        </div>

        <div class="card">
            <h4>Total Products Sold</h4>
            <p>{{ $totalProductsSold }}</p>
        </div>

        <hr>

        {{-- Revenue Insights --}}
        <h3>Revenue Insights</h3>

        <div class="card">
            <h4>Revenue Today</h4>
            <p>₹{{ number_format($revenueToday, 2) }}</p>
        </div>

        <div class="card">
            <h4>Revenue This Week</h4>
            <p>₹{{ number_format($revenueThisWeek, 2) }}</p>
        </div>

        <div class="card">
            <h4>Revenue This Month</h4>
            <p>₹{{ number_format($revenueThisMonth, 2) }}</p>
        </div>

        <hr>

        {{-- Revenue Performance Indicators --}}
        <h3>Revenue Performance Indicators</h3>

        <div class="card">
            <h4>Monthly Revenue Target</h4>
            <p>₹{{ number_format($monthlyRevenueTarget, 2) }}</p>
        </div>

        <div class="card">
            <h4>Current Month Revenue</h4>
            <p>₹{{ number_format($revenueThisMonth, 2) }}</p>
        </div>

        <div class="card">
            <h4>Target Progress</h4>
            <p>{{ number_format($revenueTargetProgress, 2) }}%</p>

            <div style="width: 100%; background-color: #e5e7eb; border-radius: 10px; height: 15px; overflow: hidden;">
                <div style="
                width: {{ $revenueTargetProgress }}%;
                background-color: #16a34a;
                height: 15px;
                border-radius: 10px;
                transition: width 0.5s ease;
            "></div>
            </div>

            <p>{{ number_format($revenueTargetProgress, 2) }}% of monthly target achieved</p>
        </div>

        <div class="card">
            <h4>Remaining Revenue to Reach Target</h4>
            <p>₹{{ number_format($remainingRevenueTarget, 2) }}</p>
        </div>

        <div class="card">
            <h4>Revenue Performance Status</h4>
            <p>{{ $revenuePerformanceStatus }}</p>
        </div>

        {{-- Revenue Target Notification --}}
        <div class="card">
            <h4>Revenue Target Notification</h4>

            @if($revenueThisMonth >= $monthlyRevenueTarget)
                <p style="color: green;">
                    <strong>
                        <i class="bi bi-check-circle-fill"></i>
                        {{ $revenueTargetNotification }}
                    </strong>
                </p>
            @else
                <p style="color: orange;">
                    <strong>
                        <i class="bi bi-info-circle-fill"></i>
                        {{ $revenueTargetNotification }}
                    </strong>
                </p>
            @endif
        </div>

        {{-- Revenue Target Milestone Notification --}}
        <div class="card">
            <h4>Revenue Target Milestone</h4>

            @if($revenueTargetProgress >= 100)
                <p style="color: green;">
                    <strong>{{ $revenueMilestoneNotification }}</strong>
                </p>
            @elseif($revenueTargetProgress >= 75)
                <p style="color: green;">
                    <strong>{{ $revenueMilestoneNotification }}</strong>
                </p>
            @elseif($revenueTargetProgress >= 50)
                <p style="color: blue;">
                    <strong>{{ $revenueMilestoneNotification }}</strong>
                </p>
            @elseif($revenueTargetProgress >= 25)
                <p style="color: orange;">
                    <strong>{{ $revenueMilestoneNotification }}</strong>
                </p>
            @else
                <p style="color: red;">
                    <strong>{{ $revenueMilestoneNotification }}</strong>
                </p>
            @endif
        </div>

        {{-- Revenue Target Deadline Tracker --}}
        <div class="card">
            <h4>Revenue Target Deadline Tracker</h4>

            <p>
                <strong>Days Remaining in This Month:</strong>
                {{ $daysRemainingInMonth }}
            </p>

            <p>
                <strong>Revenue Still Required:</strong>
                ₹{{ number_format($remainingRevenueTarget, 2) }}
            </p>

            <p>
                <strong>Required Daily Revenue:</strong>
                ₹{{ number_format($requiredDailyRevenue, 2) }}
            </p>

            @if($remainingRevenueTarget <= 0)
                <p style="color: green;">
                    <strong>Congratulations! Your monthly revenue target is achieved.</strong>
                </p>
            @else
                <p style="color: orange;">
                    <strong>
                        You need to earn approximately
                        ₹{{ number_format($requiredDailyRevenue, 2) }}
                        per day to reach your monthly target.
                    </strong>
                </p>
            @endif
        </div>

        <hr>

        {{-- Monthly Revenue Target Achievement History --}}
        <h3>Monthly Revenue Target Achievement History</h3>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Revenue</th>
                        <th>Target Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($monthlyLabels as $index => $month)
                        <tr>
                            <td>{{ $month }}</td>
                            <td>₹{{ number_format($monthlyRevenueChart[$index], 2) }}</td>
                            <td>
                                @if($monthlyRevenueAchievementStatus[$index] === 'Achieved')
                                    <span style="color: green;">Achieved</span>
                                @else
                                    <span style="color: red;">Not Achieved</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <hr>

        {{-- Sales Report Summary --}}
        <h3>Sales Report Summary</h3>

        <div class="card">
            <h4>Paid Sales</h4>
            <p>₹{{ number_format($paidSales, 2) }}</p>
        </div>

        <div class="card">
            <h4>Unpaid Sales</h4>
            <p>₹{{ number_format($unpaidSales, 2) }}</p>
        </div>

        <div class="card">
            <h4>Average Order Value</h4>
            <p>₹{{ number_format($averageOrderValue, 2) }}</p>
        </div>

        <hr>

        {{-- Date-wise Sales Summary --}}
        <h3>Date-wise Sales Summary</h3>

        <div class="card">
            <h4>Today's Sales</h4>
            <p>₹{{ number_format($revenueToday, 2) }}</p>
        </div>

        <div class="card">
            <h4>Yesterday's Sales</h4>
            <p>₹{{ number_format($revenueYesterday, 2) }}</p>
        </div>

        <div class="card">
            <h4>Last 7 Days' Sales</h4>
            <p>₹{{ number_format($revenueLast7Days, 2) }}</p>
        </div>

        <div class="card">
            <h4>Last 30 Days' Sales</h4>
            <p>₹{{ number_format($revenueLast30Days, 2) }}</p>
        </div>

        <hr>

        {{-- Monthly Sales Comparison --}}
        <h3>Monthly Sales Comparison</h3>

        <div class="card">
            <h4>This Month's Sales</h4>
            <p>₹{{ number_format($revenueThisMonth, 2) }}</p>
        </div>

        <div class="card">
            <h4>Previous Month's Sales</h4>
            <p>₹{{ number_format($revenuePreviousMonth, 2) }}</p>
        </div>

        <div class="card">
            <h4>Revenue Difference</h4>
            <p>₹{{ number_format($revenueDifference, 2) }}</p>
        </div>

        <div class="card">
            <h4>Revenue Percentage Change</h4>
            <p>{{ number_format($revenuePercentageChange, 2) }}%</p>
        </div>

        <hr>

        {{-- Revenue Growth Insights --}}
        <h3>Revenue Growth Insights</h3>

        <div class="card">
            <h4>Revenue Growth Status</h4>
            <p>{{ $revenueGrowthStatus }}</p>
        </div>

        <div class="card">
            <h4>Growth Percentage</h4>
            <p>
                @if($revenuePreviousMonth > 0)
                    {{ number_format($revenuePercentageChange, 2) }}%
                @else
                    Not available (no previous month sales)
                @endif
            </p>
        </div>

        <hr>

        {{-- Seller Analytics Charts --}}
        <h3>Seller Analytics & Charts</h3>

        <div class="card">
            <h4>Monthly Revenue (Last 6 Months)</h4>
            <canvas id="monthlyRevenueChart" data-labels="{{ json_encode($monthlyLabels) }}"
                data-values="{{ json_encode($monthlyRevenueChart) }}">
            </canvas>
        </div>

        <div class="card">
            <h4>Monthly Orders (Last 6 Months)</h4>
            <canvas id="monthlyOrdersChart" data-labels="{{ json_encode($monthlyLabels) }}"
                data-values="{{ json_encode($monthlyOrdersChart) }}">
            </canvas>
        </div>

        <div class="card">
            <h4>Top 5 Best-Selling Products</h4>
            <canvas id="bestSellingProductsChart" data-labels="{{ json_encode($bestSellingProductLabels) }}"
                data-values="{{ json_encode($bestSellingProductData) }}">
            </canvas>
        </div>

        <hr>

        {{-- Product Performance Insights --}}
        <h3>Product Performance Insights</h3>

        <h4>Top 5 Best-Selling Products</h4>

        @forelse($bestSellingProducts as $item)
            <div class="card">
                <h4>{{ $item->product->name ?? 'Product unavailable' }}</h4>
                <p>Total Quantity Sold: {{ $item->total_sold }}</p>
            </div>
        @empty
            <p>No product sales found yet.</p>
        @endforelse

        <hr>

        <h4>Top 5 Revenue-Generating Products</h4>

        @forelse($topRevenueProducts as $item)
            <div class="card">
                <h4>{{ $item->product->name ?? 'Product unavailable' }}</h4>
                <p>Total Revenue: ₹{{ number_format($item->total_revenue, 2) }}</p>
            </div>
        @empty
            <p>No product revenue found yet.</p>
        @endforelse

        <hr>

        {{-- Order Activity Summary --}}
        <h3>Order Activity Summary</h3>

        <div class="card">
            <h4>Orders Today</h4>
            <p>{{ $todayOrders }}</p>
        </div>

        <div class="card">
            <h4>Orders This Week</h4>
            <p>{{ $thisWeekOrders }}</p>
        </div>

        <div class="card">
            <h4>Orders This Month</h4>
            <p>{{ $thisMonthOrders }}</p>
        </div>

        <hr>

        {{-- Customer Insights --}}
        <h3>Customer Insights</h3>

        <div class="card">
            <h4>Total Unique Customers</h4>
            <p>{{ $totalCustomers }}</p>
        </div>

        <div class="card">
            <h4>Customers Today</h4>
            <p>{{ $newCustomersToday }}</p>
        </div>

        <div class="card">
            <h4>Customers This Month</h4>
            <p>{{ $newCustomersThisMonth }}</p>
        </div>

        <hr>

        {{-- Order Status Statistics --}}
        <h3>My Order Status Statistics</h3>

        <div class="card">
            <h4>Pending Orders</h4>
            <p>{{ $pendingOrders }}</p>
        </div>

        <div class="card">
            <h4>Processing Orders</h4>
            <p>{{ $processingOrders }}</p>
        </div>

        <div class="card">
            <h4>Shipped Orders</h4>
            <p>{{ $shippedOrders }}</p>
        </div>

        <div class="card">
            <h4>Delivered Orders</h4>
            <p>{{ $deliveredOrders }}</p>
        </div>

        <div class="card">
            <h4>Cancelled Orders</h4>
            <p>{{ $cancelledOrders }}</p>
        </div>

        <hr>

        {{-- Recent Orders --}}
        <h3>Recent Orders</h3>

        @forelse($recentOrders as $order)
            <div class="card">
                <h4>Order #{{ $order->id }}</h4>
                <p><strong>Customer:</strong> {{ $order->user->name ?? 'N/A' }}</p>
                <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
                <p><strong>Order Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>

                <a href="{{ route('seller.orders.index') }}">View Orders</a>
            </div>
        @empty
            <p>No recent orders found.</p>
        @endforelse

        <hr>

        {{-- Quick Actions --}}
        <h3>Quick Actions</h3>

        <div class="card">
            <a href="{{ route('seller.products.create') }}">Add New Product</a>
        </div>

        <div class="card">
            <a href="{{ route('seller.products.index') }}">Manage My Products</a>
        </div>

        <div class="card">
            <a href="{{ route('seller.orders.index') }}">Manage My Orders</a>
        </div>

        <div class="card">
            <a href="{{ route('seller.profile.edit') }}">Edit Store Profile</a>
        </div>

        <div class="card">
            <a href="{{ route('storefront.show', auth()->user()->sellerProfile->id) }}">
                View Public Store
            </a>
        </div>

        {{-- Sales Report Filters --}}
        <div class="card">
            <h4>Sales Report Filters</h4>

            <form action="{{ route('seller.salesReport.export') }}" method="GET">

                <label>From Date</label>
                <input type="date" name="date_from">

                <label>To Date</label>
                <input type="date" name="date_to">

                <label>Payment Status</label>
                <select name="payment_status">
                    <option value="">All Payment Status</option>
                    <option value="paid">Paid</option>
                    <option value="unpaid">Unpaid</option>
                </select>

                <label>Order Status</label>
                <select name="order_status">
                    <option value="">All Order Status</option>
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="shipped">Shipped</option>
                    <option value="delivered">Delivered</option>
                    <option value="cancelled">Cancelled</option>
                </select>

                <button type="submit">
                    Download Filtered Sales Report
                </button>

            </form>
        </div>

    @endsection
