@extends('layouts.enterprise')

@section('header')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Stock Movements</h1>
        <p class="mt-2 text-sm text-gray-600">Track all inventory movements and transactions</p>
    </div>
    <div class="flex space-x-3">
        <a href="{{ route('inventory.export', ['type' => 'movements'] + request()->all()) }}" class="enterprise-btn-secondary">
            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Export Data
        </a>
        <a href="{{ route('inventory.dashboard') }}" class="enterprise-btn-primary">
            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707zM3 7l2-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2H7a2 2 0 01-2-2V7z" />
            </svg>
            Back to Dashboard
        </a>
    </div>
</div>
@endsection

@section('content')
<!-- Filters -->
<div class="enterprise-card mb-8">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Filters</h3>
    </div>
    <div class="px-6 py-6">
        <form method="GET" action="{{ route('inventory.movements') }}" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
                <!-- Product Filter -->
                <div>
                    <label class="enterprise-label">Product</label>
                    <select name="product_id" class="enterprise-input">
                        <option value="">All Products</option>
                        @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }} ({{ $product->code }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Type Filter -->
                <div>
                    <label class="enterprise-label">Movement Type</label>
                    <select name="type" class="enterprise-input">
                        <option value="">All Types</option>
                        @foreach($types as $type)
                        <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                            {{ ucwords(str_replace('_', ' ', $type)) }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Date From -->
                <div>
                    <label class="enterprise-label">Date From</label>
                    <input type="date" 
                           name="date_from" 
                           value="{{ request('date_from') }}" 
                           placeholder="yyyy/mm/dd"
                           class="enterprise-input">
                </div>

                <!-- Date To -->
                <div>
                    <label class="enterprise-label">Date To</label>
                    <input type="date" 
                           name="date_to" 
                           value="{{ request('date_to') }}" 
                           placeholder="yyyy/mm/dd"
                           class="enterprise-input">
                </div>

                <!-- Actions -->
                <div class="flex items-end space-x-2">
                    <button type="submit" class="enterprise-btn-primary">
                        <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        Filter
                    </button>
                    <a href="{{ route('inventory.movements') }}" class="enterprise-btn-secondary">
                        Clear
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Summary Stats -->
@if(request()->hasAny(['product_id', 'type', 'date_from', 'date_to']))
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    @php
        $stats = [
            'total_movements' => $movements->total(),
            'total_inbound' => $movements->getCollection()->where('quantity', '>', 0)->sum('quantity'),
            'total_outbound' => abs($movements->getCollection()->where('quantity', '<', 0)->sum('quantity')),
            'net_movement' => $movements->getCollection()->sum('quantity')
        ];
    @endphp
    
    <div class="metric-card">
        <div class="px-6 py-5">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="metric-icon-blue">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Total Movements</dt>
                        <dd class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_movements']) }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="metric-card">
        <div class="px-6 py-5">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="metric-icon-green">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12" />
                        </svg>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Total Inbound</dt>
                        <dd class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_inbound']) }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="metric-card">
        <div class="px-6 py-5">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="metric-icon-red">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6" />
                        </svg>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Total Outbound</dt>
                        <dd class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_outbound']) }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="metric-card">
        <div class="px-6 py-5">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="metric-icon-purple">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Net Movement</dt>
                        <dd class="text-2xl font-bold {{ $stats['net_movement'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $stats['net_movement'] >= 0 ? '+' : '' }}{{ number_format($stats['net_movement']) }}
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Movements Table -->
<div class="enterprise-card">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Stock Movements</h3>
            <span class="text-sm text-gray-500">{{ $movements->total() }} total movements</span>
        </div>
    </div>
    
    @if($movements->count() > 0)
    <div class="overflow-x-auto">
        <table class="enterprise-table">
            <thead class="enterprise-table-header">
                <tr>
                    <th>Date/Time</th>
                    <th>Product</th>
                    <th>Type</th>
                    <th>Movement</th>
                    <th>Stock Before</th>
                    <th>Stock After</th>
                    <th>Unit Cost</th>
                    <th>Reference</th>
                    <th>User</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody class="enterprise-table-body">
                @foreach($movements as $movement)
                <tr class="enterprise-table-row">
                    <td class="enterprise-table-cell">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $movement->created_at->format('M j, Y') }}</p>
                            <p class="text-sm text-gray-500">{{ $movement->created_at->format('g:i A') }}</p>
                        </div>
                    </td>
                    <td class="enterprise-table-cell">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $movement->product->name }}</p>
                            <p class="text-sm text-gray-500">{{ $movement->product->code }}</p>
                        </div>
                    </td>
                    <td class="enterprise-table-cell">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @switch($movement->type)
                                @case('purchase')
                                    bg-green-100 text-green-800
                                    @break
                                @case('sale')
                                    bg-blue-100 text-blue-800
                                    @break
                                @case('adjustment')
                                    bg-yellow-100 text-yellow-800
                                    @break
                                @case('transfer')
                                    bg-purple-100 text-purple-800
                                    @break
                                @case('damage')
                                    bg-red-100 text-red-800
                                    @break
                                @default
                                    bg-gray-100 text-gray-800
                            @endswitch
                        ">
                            {{ ucwords(str_replace('_', ' ', $movement->type)) }}
                        </span>
                    </td>
                    <td class="enterprise-table-cell">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-sm font-medium
                            @if($movement->quantity > 0) bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif">
                            {{ $movement->quantity > 0 ? '+' : '' }}{{ $movement->quantity }}
                        </span>
                    </td>
                    <td class="enterprise-table-cell">
                        <span class="text-sm text-gray-900">{{ number_format($movement->quantity_before) }}</span>
                    </td>
                    <td class="enterprise-table-cell">
                        <span class="text-sm font-medium text-gray-900">{{ number_format($movement->quantity_after) }}</span>
                    </td>
                    <td class="enterprise-table-cell">
                        @if($movement->unit_cost)
                            <span class="text-sm text-gray-900">LKR {{ number_format($movement->unit_cost, 2) }}</span>
                        @else
                            <span class="text-sm text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="enterprise-table-cell">
                        @if($movement->reference_type && $movement->reference_id)
                            <span class="text-sm text-gray-600">
                                {{ ucwords(str_replace('_', ' ', $movement->reference_type)) }} #{{ $movement->reference_id }}
                            </span>
                        @else
                            <span class="text-sm text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="enterprise-table-cell">
                        @if($movement->creator)
                            <span class="text-sm text-gray-900">{{ $movement->creator->name }}</span>
                        @else
                            <span class="text-sm text-gray-400">System</span>
                        @endif
                    </td>
                    <td class="enterprise-table-cell">
                        @if($movement->notes)
                            <span class="text-sm text-gray-600" title="{{ $movement->notes }}">
                                {{ Str::limit($movement->notes, 25) }}
                            </span>
                        @else
                            <span class="text-sm text-gray-400">-</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($movements->hasPages())
    <div class="enterprise-pagination">
        {{ $movements->appends(request()->query())->links() }}
    </div>
    @endif

    @else
    <div class="px-6 py-20 text-center">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
        </svg>
        <h3 class="mt-4 text-lg font-semibold text-gray-900">No stock movements found</h3>
        <p class="mt-2 text-sm text-gray-600">
            @if(request()->hasAny(['product_id', 'type', 'date_from', 'date_to']))
                Try adjusting your filters to see more movements.
            @else
                Stock movements will appear here as inventory is added, removed, or adjusted.
            @endif
        </p>
        @if(request()->hasAny(['product_id', 'type', 'date_from', 'date_to']))
        <div class="mt-4">
            <a href="{{ route('inventory.movements') }}" class="enterprise-btn-secondary">
                Clear Filters
            </a>
        </div>
        @endif
    </div>
    @endif
</div>
@endsection