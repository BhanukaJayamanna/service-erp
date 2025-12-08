@extends('layouts.enterprise')

@section('title', 'POS Reports')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Point of Sale Reports</h1>
            <p class="text-gray-600">Comprehensive sales analytics and reporting</p>
        </div>
        <div class="flex space-x-3">
            <button onclick="exportReport('daily')" class="btn-secondary">
                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Export Daily
            </button>
            <button onclick="exportReport('weekly')" class="btn-secondary">
                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Export Weekly
            </button>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Today's Stats -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Today</p>
                    <p class="text-2xl font-bold text-gray-900">LKR {{ number_format($todayStats['net_sales'], 2) }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-full">
                    <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 space-y-1">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Transactions:</span>
                    <span class="font-medium">{{ $todayStats['transaction_count'] }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Items Sold:</span>
                    <span class="font-medium">{{ $todayStats['items_sold'] }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Avg Transaction:</span>
                    <span class="font-medium">LKR {{ number_format($todayStats['average_transaction'], 2) }}</span>
                </div>
            </div>
        </div>

        <!-- This Week Stats -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">This Week</p>
                    <p class="text-2xl font-bold text-gray-900">LKR {{ number_format($weekStats['net_sales'], 2) }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 space-y-1">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Transactions:</span>
                    <span class="font-medium">{{ $weekStats['transaction_count'] }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Items Sold:</span>
                    <span class="font-medium">{{ $weekStats['items_sold'] }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Avg Transaction:</span>
                    <span class="font-medium">LKR {{ number_format($weekStats['average_transaction'], 2) }}</span>
                </div>
            </div>
        </div>

        <!-- This Month Stats -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">This Month</p>
                    <p class="text-2xl font-bold text-gray-900">LKR {{ number_format($monthStats['net_sales'], 2) }}</p>
                </div>
                <div class="p-3 bg-purple-100 rounded-full">
                    <svg class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 space-y-1">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Transactions:</span>
                    <span class="font-medium">{{ $monthStats['transaction_count'] }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Items Sold:</span>
                    <span class="font-medium">{{ $monthStats['items_sold'] }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Avg Transaction:</span>
                    <span class="font-medium">LKR {{ number_format($monthStats['average_transaction'], 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Navigation -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Available Reports</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <a href="{{ route('pos.reports.sales-invoices') }}" class="report-card">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-blue-100 rounded-lg">
                            <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">Sales Invoices</h3>
                            <p class="text-sm text-gray-600">View all sales transactions</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('pos.reports.daily-sales') }}" class="report-card">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-blue-100 rounded-lg">
                            <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">Daily Sales</h3>
                            <p class="text-sm text-gray-600">Detailed daily sales report</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('pos.reports.sales-summary') }}" class="report-card">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-green-100 rounded-lg">
                            <svg class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">Sales Summary</h3>
                            <p class="text-sm text-gray-600">Comprehensive sales overview</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('pos.reports.product-sales') }}" class="report-card">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-purple-100 rounded-lg">
                            <svg class="h-5 w-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">Product Sales</h3>
                            <p class="text-sm text-gray-600">Sales by product analysis</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('pos.reports.payment-methods') }}" class="report-card">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-yellow-100 rounded-lg">
                            <svg class="h-5 w-5 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">Payment Methods</h3>
                            <p class="text-sm text-gray-600">Payment method breakdown</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('pos.reports.hourly-sales') }}" class="report-card">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-indigo-100 rounded-lg">
                            <svg class="h-5 w-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">Hourly Sales</h3>
                            <p class="text-sm text-gray-600">Sales breakdown by hour</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('pos.reports.customer-analysis') }}" class="report-card">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-pink-100 rounded-lg">
                            <svg class="h-5 w-5 text-pink-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">Customer Analysis</h3>
                            <p class="text-sm text-gray-600">Customer purchase patterns</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('pos.reports.shift-performance') }}" class="report-card">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-orange-100 rounded-lg">
                            <svg class="h-5 w-5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">Shift Performance</h3>
                            <p class="text-sm text-gray-600">Cashier shift analysis</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('pos.reports.profit-analysis') }}" class="report-card">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-red-100 rounded-lg">
                            <svg class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">Profit Analysis</h3>
                            <p class="text-sm text-gray-600">Profit margins and analysis</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.report-card {
    @apply block p-4 border border-gray-200 rounded-lg hover:border-blue-300 hover:shadow-md transition-all duration-200;
}

.report-card:hover {
    @apply transform scale-105;
}
</style>

<script>
function exportReport(type) {
    // Implement export functionality
    alert('Export functionality for ' + type + ' reports will be implemented');
}
</script>
@endsection