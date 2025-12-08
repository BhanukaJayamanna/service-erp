@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-sm font-medium leading-5 text-gray-900 sm:text-base">
            Products & Inventory
        </h2>
        <div class="mt-0.5 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="flex items-center text-xs text-gray-500">
                <svg class="mr-1 h-4 w-4 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                </svg>
                Inventory Management System
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('products.create') }}" class="enterprise-btn-primary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                </svg>
                Add New Product
            </a>
        </span>
    </div>
@endsection

@section('content')
<!-- Quick Stats -->
<div class="grid-responsive mb-8">
    <div class="dashboard-stat">
        <div class="flex items-center">
            <div class="dashboard-stat-icon">
                <div class="metric-icon-blue">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                </div>
            </div>
            <div class="dashboard-stat-content">
                <dt class="dashboard-stat-title">Total Products</dt>
                <dd class="dashboard-stat-value">{{ number_format($products->total()) }}</dd>
            </div>
        </div>
    </div>

    <div class="dashboard-stat">
        <div class="flex items-center">
            <div class="dashboard-stat-icon">
                <div class="metric-icon-orange">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </div>
            </div>
            <div class="dashboard-stat-content">
                <dt class="dashboard-stat-title">Low Stock Alert</dt>
                <dd class="dashboard-stat-value">
                    {{ $products->where('current_stock', '<=', DB::raw('minimum_stock'))->count() }}
                </dd>
            </div>
        </div>
    </div>

    <div class="dashboard-stat">
        <div class="flex items-center">
            <div class="dashboard-stat-icon">
                <div class="metric-icon-green">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                    </svg>
                </div>
            </div>
            <div class="dashboard-stat-content">
                <dt class="dashboard-stat-title">Total Categories</dt>
                <dd class="dashboard-stat-value">{{ $categories->count() }}</dd>
            </div>
        </div>
    </div>

    <div class="dashboard-stat">
        <div class="flex items-center">
            <div class="dashboard-stat-icon">
                <a href="{{ route('inventory.low-stock-reports') }}" class="metric-icon-red hover:opacity-90 transition-opacity">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                    </svg>
                </a>
            </div>
            <div class="dashboard-stat-content">
                <dt class="dashboard-stat-title">Quick Actions</dt>
                <dd class="text-sm font-medium text-gray-900">View Low Stock</dd>
            </div>
        </div>
    </div>
</div>

<!-- Search and Filters -->
<div class="enterprise-card mb-8">
    <div class="enterprise-card-header">
        <h3 class="text-lg font-semibold text-gray-900">Search & Filters</h3>
        <p class="mt-1 text-sm text-gray-600">Find products using advanced search options</p>
    </div>
    <div class="enterprise-card-body">
        <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6">
            <div class="sm:col-span-2 lg:col-span-2">
                <label for="search" class="enterprise-label">Search Products</label>
                <div class="search-box">
                    <input type="text" 
                           id="search" 
                           name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Search by name, barcode, or part number..."
                           class="search-input">
                    <div class="search-icon">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </div>
                </div>
            </div>
            
            <div>
                <label for="category" class="enterprise-label">Category</label>
                <select id="category" name="category" class="enterprise-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                            {{ ucfirst($category) }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="flex items-center space-x-3 pt-6">
                <input type="checkbox" id="low_stock" name="low_stock" value="1" {{ request('low_stock') ? 'checked' : '' }} 
                       class="enterprise-checkbox">
                <label for="low_stock" class="text-sm font-medium text-gray-900">Low Stock Only</label>
            </div>
            
            <div class="flex gap-3 pt-6">
                <button type="submit" class="enterprise-btn-secondary">
                    <svg class="-ml-0.5 mr-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                    Search
                </button>
                <a href="{{ route('products.index') }}" class="enterprise-btn-secondary">
                    Clear
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Products Table -->
<div class="enterprise-card">
    <div class="enterprise-card-header">
        <h3 class="text-lg font-semibold text-gray-900">Products Inventory</h3>
        <p class="mt-1 text-sm text-gray-600">Manage your product catalog and stock levels</p>
    </div>
    <div class="overflow-hidden">
        @if($products->count() > 0)
            <div class="overflow-x-auto">
                <table class="enterprise-table">
                    <thead class="enterprise-table-header">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Product Details
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Stock Status
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Pricing
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Supplier
                            </th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="enterprise-table-body">
                        @foreach($products as $product)
                            <tr class="enterprise-table-row {{ $product->current_stock <= $product->minimum_stock ? 'bg-red-50/30 border-l-4 border-red-400' : '' }}">
                                <td class="enterprise-table-cell">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-lg bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-semibold text-gray-900">{{ $product->name }}</div>
                                            <div class="text-sm text-gray-500 flex items-center space-x-2">
                                                <span class="status-badge-completed">
                                                    {{ $product->category }}
                                                </span>
                                                @if($product->barcode)
                                                    <span class="text-gray-400">•</span>
                                                    <span>{{ $product->barcode }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="enterprise-table-cell">
                                    <div class="flex items-center space-x-2">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $product->current_stock }} {{ $product->unit }}
                                        </div>
                                        @if($product->current_stock <= $product->minimum_stock)
                                            <span class="status-badge-warning">
                                                Low Stock
                                            </span>
                                        @else
                                            <span class="status-badge-success">
                                                In Stock
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        Minimum: {{ $product->minimum_stock }}
                                    </div>
                                </td>
                                <td class="enterprise-table-cell">
                                    <div class="text-sm font-medium text-gray-900">LKR {{ number_format($product->selling_price, 2) }}</div>
                                    <div class="text-xs text-gray-500">Cost: LKR {{ number_format($product->cost_price, 2) }}</div>
                                </td>
                                <td class="enterprise-table-cell">
                                    <div class="text-sm text-gray-900">N/A</div>
                                </td>
                                <td class="enterprise-table-cell text-right">
                                    <div class="flex justify-end items-center space-x-2">
                                        <a href="{{ route('products.show', $product) }}" class="inline-flex items-center p-2 text-gray-400 hover:text-blue-600 transition-colors">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('products.edit', $product) }}" class="inline-flex items-center p-2 text-gray-400 hover:text-orange-600 transition-colors">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                            </svg>
                                        </a>
                                        @if(Auth::user()->isAdmin())
                                            <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="inline-flex items-center p-2 text-gray-400 hover:text-red-600 transition-colors"
                                                        onclick="return confirm('Are you sure you want to delete this product?')">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                </svg>
                <h3 class="mt-2 text-sm font-semibold text-gray-900">No products found</h3>
                <p class="mt-1 text-sm text-gray-500">Get started by adding your first product to the inventory.</p>
                <div class="mt-6">
                    <a href="{{ route('products.create') }}" class="enterprise-btn-primary">
                        <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                        </svg>
                        Add Your First Product
                    </a>
                </div>
            </div>
        @endif
    </div>
    
    @if($products->hasPages())
        <div class="mt-6 flex justify-center">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 px-4 py-3">
                {{ $products->links() }}
            </div>
        </div>
    @endif
</div>
@endsection