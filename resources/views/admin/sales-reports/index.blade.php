@extends('layouts.app')

@section('title', 'Sales Reports - ShopSphere')

@section('content')

<div class="container">

    <h2>Sales Reports</h2>

    <hr>

    {{-- Date Filter --}}
    <h3>Filter Sales by Date</h3>

    <form method="GET" action="{{ route('admin.sales-reports.index') }}">

        <label>Start Date:</label>
        <input
            type="date"
            name="start_date"
            value="{{ request('start_date') }}"
        >

        <label>End Date:</label>
        <input
            type="date"
            name="end_date"
            value="{{ request('end_date') }}"
        >

        <button type="submit">Apply Filter</button>

        <a href="{{ route('admin.sales-reports.index') }}">
            Reset
        </a>

    </form>

    <hr>

    {{-- Sales Summary --}}
    <h3>Sales Summary</h3>

    <div>
        <h4>Total Revenue</h4>
        <p>₹{{ number_format($totalRevenue, 2) }}</p>
    </div>

    <div>
        <h4>Total Paid Orders</h4>
        <p>{{ $totalPaidOrders }}</p>
    </div>

    <hr>

    {{-- Daily Sales --}}
    <h3>Daily Sales Report</h3>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">

        <thead>
            <tr>
                <th>Date</th>
                <th>Total Orders</th>
                <th>Total Sales</th>
            </tr>
        </thead>

        <tbody>

            @forelse($dailySales as $sale)

                <tr>
                    <td>
                        {{ \Carbon\Carbon::parse($sale->sale_date)->format('d M Y') }}
                    </td>

                    <td>{{ $sale->total_orders }}</td>

                    <td>
                        ₹{{ number_format($sale->total_sales, 2) }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="3">No sales records found.</td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <br>

    <a href="{{ route('admin.dashboard') }}">
        Back to Dashboard
    </a>

</div>

@endsection