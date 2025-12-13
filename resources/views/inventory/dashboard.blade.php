@extends('layouts.enterprise')

@section('header')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Inventory Dashboard</h1>
        <p class="mt-2 text-sm text-gray-600">Complete overview of your inventory and stock levels</p>
    </div>
    <div class="flex space-x-3">
        <a href="{{ route('inventory.adjustments') }}" class="enterprise-btn-primary">
            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Stock Adjustment
        </a>
        <a href="{{ route('products.create') }}" class="enterprise-btn-success">
            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Add Product
        </a>
    </div>
</div>
@endsection

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4 mb-8">
    <!-- Total Products -->
    <div class="metric-card">
        <div class="px-6 py-5">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="metric-icon-blue">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Total Products</dt>
                        <dd class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_products']) }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Low Stock -->
    <div class="metric-card">
        <div class="px-6 py-5">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="metric-icon-orange">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                        </svg>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Low Stock</dt>
                        <dd class="text-2xl font-bold text-gray-900">{{ number_format($stats['low_stock']) }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Out of Stock -->
    <div class="metric-card">
        <div class="px-6 py-5">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="metric-icon-red">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728" />
                        </svg>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Out of Stock</dt>
                        <dd class="text-2xl font-bold text-gray-900">{{ number_format($stats['out_of_stock']) }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Inventory Value -->
    <div class="metric-card">
        <div class="px-6 py-5">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="metric-icon-green">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                        </svg>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Cost Value</dt>
                        <dd class="text-xl font-bold text-gray-900" title="LKR {{ number_format($stats['total_value'], 2) }}">
                            LKR {{ $stats['total_value_formatted'] }}
                        </dd>
                        <dd class="text-xs text-gray-500 mt-1">{{ number_format($stats['total_value'], 0) }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Selling Value -->
    <div class="metric-card">
        <div class="px-6 py-5">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="metric-icon-purple">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Selling Value</dt>
                        <dd class="text-xl font-bold text-gray-900" title="LKR {{ number_format($stats['total_selling_value'], 2) }}">
                            LKR {{ $stats['total_selling_value_formatted'] }}
                        </dd>
                        <dd class="text-xs text-gray-500 mt-1">{{ number_format($stats['total_selling_value'], 0) }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Stock Movements -->
    <div class="enterprise-card">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Recent Stock Movements</h3>
                <a href="{{ route('inventory.movements') }}" class="text-sm text-blue-600 hover:text-blue-800">View all</a>
            </div>
        </div>
        <div class="px-6 py-4">
            <div class="space-y-4">
                @forelse($recentMovements as $movement)
                <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-b-0">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ $movement->product->name }}</p>
                        <p class="text-sm text-gray-500">
                            {{ $movement->type }} • {{ $movement->created_at->diffForHumans() }}
                            @if($movement->creator)
                                • by {{ $movement->creator->name }}
                            @endif
                        </p>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($movement->quantity > 0) bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif">
                            {{ $movement->quantity > 0 ? '+' : '' }}{{ $movement->quantity }}
                        </span>
                        <p class="text-xs text-gray-500 mt-1">{{ $movement->quantity_after }} in stock</p>
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <div class="empty-state-content">
                        <svg class="empty-state-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                        <h3 class="empty-state-title">No stock movements yet</h3>
                        <p class="empty-state-description">Stock movements will appear here as you add or adjust inventory.</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Low Stock Alerts -->
    <div class="enterprise-card">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Low Stock Alerts</h3>
                <a href="{{ route('inventory.low-stock-reports') }}" class="text-sm text-blue-600 hover:text-blue-800">View all</a>
            </div>
        </div>
        <div class="px-6 py-4">
            <div class="space-y-4">
                @forelse($lowStockProducts as $product)
                <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-b-0">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ $product->name }}</p>
                        <p class="text-sm text-gray-500">{{ $product->code }} • Min: {{ $product->minimum_stock }}</p>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($product->current_stock == 0) bg-red-100 text-red-800 
                            @else bg-orange-100 text-orange-800 @endif">
                            {{ $product->current_stock }} left
                        </span>
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <div class="empty-state-content">
                        <svg class="empty-state-icon text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="empty-state-title">All products well-stocked</h3>
                        <p class="empty-state-description">No products are currently below minimum stock levels.</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Top Products by Value -->
    <div class="enterprise-card">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Top Products by Stock Value</h3>
        </div>
        <div class="px-6 py-4">
            <div class="space-y-4">
                @forelse($topValueProducts as $product)
                <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-b-0">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ $product->name }}</p>
                        <p class="text-sm text-gray-500">{{ $product->current_stock }} units @ LKR {{ number_format($product->selling_price, 2) }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-900">LKR {{ number_format($product->stock_value, 2) }}</p>
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <div class="empty-state-content">
                        <svg class="empty-state-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <h3 class="empty-state-title">No products available</h3>
                        <p class="empty-state-description">Add products to see top value analysis.</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Monthly Stock Movements Chart -->
    <div class="enterprise-card">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Monthly Stock Movements</h3>
        </div>
        <div class="px-6 py-4">
            @if($monthlyMovements->count() > 0)
            <canvas id="movementsChart" width="400" height="200"></canvas>
            @else
            <div class="empty-state">
                <div class="empty-state-content">
                    <svg class="empty-state-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <h3 class="empty-state-title">No movement data</h3>
                    <p class="empty-state-description">Stock movement charts will appear as you use the system.</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
    <a href="{{ route('inventory.adjustments') }}" class="enterprise-card hover:bg-gray-50">
        <div class="px-6 py-4 text-center">
            <svg class="h-8 w-8 mx-auto text-blue-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            <h3 class="text-sm font-medium text-gray-900">Stock Adjustments</h3>
            <p class="text-xs text-gray-500">Adjust inventory levels</p>
        </div>
    </a>

    <a href="{{ route('inventory.reorder') }}" class="enterprise-card hover:bg-gray-50">
        <div class="px-6 py-4 text-center">
            <svg class="h-8 w-8 mx-auto text-green-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            <h3 class="text-sm font-medium text-gray-900">Reorder Suggestions</h3>
            <p class="text-xs text-gray-500">Generate purchase orders</p>
        </div>
    </a>

    <a href="{{ route('inventory.movements') }}" class="enterprise-card hover:bg-gray-50">
        <div class="px-6 py-4 text-center">
            <svg class="h-8 w-8 mx-auto text-purple-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            <h3 class="text-sm font-medium text-gray-900">Stock Movements</h3>
            <p class="text-xs text-gray-500">View movement history</p>
        </div>
    </a>

    <a href="{{ route('inventory.export', ['type' => 'current_stock']) }}" class="enterprise-card hover:bg-gray-50">
        <div class="px-6 py-4 text-center">
            <svg class="h-8 w-8 mx-auto text-orange-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <h3 class="text-sm font-medium text-gray-900">Export Data</h3>
            <p class="text-xs text-gray-500">Download inventory reports</p>
        </div>
    </a>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@if($monthlyMovements->count() > 0)
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('movementsChart').getContext('2d');
    
    const data = {
        labels: @json($monthlyMovements->pluck('month')),
        datasets: [
            {
                label: 'Inbound',
                data: @json($monthlyMovements->pluck('inbound')),
                backgroundColor: 'rgba(34, 197, 94, 0.2)',
                borderColor: 'rgba(34, 197, 94, 1)',
                borderWidth: 2,
                tension: 0.4
            },
            {
                label: 'Outbound',
                data: @json($monthlyMovements->pluck('outbound')),
                backgroundColor: 'rgba(239, 68, 68, 0.2)',
                borderColor: 'rgba(239, 68, 68, 1)',
                borderWidth: 2,
                tension: 0.4
            }
        ]
    };

    const config = {
        type: 'line',
        data: data,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    };

    new Chart(ctx, config);
});
</script>
@endif
@endsection