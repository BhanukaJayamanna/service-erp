@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Purchase Orders
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                Total Orders: {{ $purchaseOrders->total() }}
            </div>
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Pending: {{ $purchaseOrders->where('status', 'pending')->count() }}
            </div>
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H15.75c.621 0 1.125.504 1.125 1.125v.375m-13.5 0h12m-12 0v5.25c0 .621.504 1.125 1.125 1.125h12A1.125 1.125 0 0016.5 9.75V6H3.75z" />
                </svg>
                Monthly Total: LKR {{ number_format($monthlyTotal ?? 0) }}
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="hidden sm:block">
            <a href="{{ route('suppliers.index') }}" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m6.75 4.5v-3a1.5 1.5 0 011.5-1.5h3a1.5 1.5 0 011.5 1.5v3m-6 0a1.5 1.5 0 001.5 1.5h3a1.5 1.5 0 001.5-1.5m-6 0h6" />
                </svg>
                Manage Suppliers
            </a>
        </span>

        <span class="ml-3 hidden sm:block">
            <a href="{{ route('reports.inventory') }}" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                </svg>
                Inventory Reports
            </a>
        </span>

        <span class="ml-3">
            <a href="{{ route('purchase-orders.create') }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                </svg>
                New Purchase Order
            </a>
        </span>
    </div>
@endsection

@section('content')
<div x-data="purchaseOrderIndex()" class="space-y-6">
    <!-- Search and Filters -->
    <div class="enterprise-card rounded-xl">
        <div class="px-6 py-4">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-5">
                <div class="sm:col-span-2">
                    <label for="search" class="sr-only">Search purchase orders</label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input id="search" 
                               x-model="search" 
                               @input.debounce.300ms="applyFilters()"
                               name="search" 
                               class="enterprise-input pl-10" 
                               placeholder="Search by PO number, supplier, or products..." 
                               type="search">
                    </div>
                </div>

                <div>
                    <select x-model="filters.status" 
                            @change="applyFilters()"
                            class="enterprise-input">
                        <option value="">All Status</option>
                        <option value="draft">Draft</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="ordered">Ordered</option>
                        <option value="partial_received">Partial Received</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

                <div>
                    <select x-model="filters.supplier" 
                            @change="applyFilters()"
                            class="enterprise-input">
                        <option value="">All Suppliers</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <input type="date" 
                           x-model="filters.date_from" 
                           @change="applyFilters()"
                           class="enterprise-input" 
                           placeholder="yyyy/mm/dd">
                </div>
            </div>
        </div>
    </div>

    <!-- Purchase Orders Table -->
    <div class="enterprise-card rounded-xl">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">Purchase Order History</h3>
            <div class="flex space-x-2">
                <button @click="exportData()" 
                        class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    <svg class="-ml-0.5 mr-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export
                </button>
                <button @click="bulkAction()" 
                        x-show="selectedOrders.length > 0"
                        class="inline-flex items-center px-3 py-2 border border-blue-300 shadow-sm text-sm font-medium rounded-md text-blue-700 bg-blue-50 hover:bg-blue-100">
                    <span x-text="selectedOrders.length"></span> Selected
                </button>
            </div>
        </div>
        <div class="overflow-x-auto">
            @if($purchaseOrders->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <input type="checkbox" 
                                       @change="toggleAll()"
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PO Details</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Supplier</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Items</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dates</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($purchaseOrders as $order)
                            <tr class="hover:bg-gray-50" :class="selectedOrders.includes({{ $order->id }}) ? 'bg-blue-50' : ''">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <input type="checkbox" 
                                           :checked="selectedOrders.includes({{ $order->id }})"
                                           @change="toggleOrder({{ $order->id }})"
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">
                                                <a href="{{ route('purchase-orders.show', $order->id) }}" class="text-blue-600 hover:text-blue-900">
                                                    #{{ $order->po_number }}
                                                </a>
                                            </div>
                                            <div class="text-sm text-gray-500">{{ $order->created_at->format('Y/m/d') }}</div>
                                            @if($order->priority === 'urgent')
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                    Urgent
                                                </span>
                                            @elseif($order->priority === 'high')
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                                    High Priority
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-8 w-8">
                                            @if($order->supplier->logo)
                                                <img class="h-8 w-8 rounded-full" src="{{ asset('storage/' . $order->supplier->logo) }}" alt="">
                                            @else
                                                <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center">
                                                    <span class="text-xs font-medium text-gray-600">{{ substr($order->supplier->name, 0, 2) }}</span>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="ml-3">
                                            <div class="text-sm font-medium text-gray-900">
                                                <a href="{{ route('suppliers.show', $order->supplier->id) }}" class="hover:underline">
                                                    {{ $order->supplier->name }}
                                                </a>
                                            </div>
                                            @if($order->supplier->contact_person)
                                                <div class="text-sm text-gray-500">{{ $order->supplier->contact_person }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $order->items->count() }} items</div>
                                    <div class="text-sm text-gray-500">
                                        {{ $order->items->take(2)->pluck('product.name')->implode(', ') }}
                                        @if($order->items->count() > 2)
                                            <span class="text-gray-400">+{{ $order->items->count() - 2 }} more</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">LKR {{ number_format($order->total_amount, 2) }}</div>
                                    @if($order->tax_amount > 0)
                                        <div class="text-sm text-gray-500">+LKR {{ number_format($order->tax_amount, 2) }} tax</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($order->status === 'draft')
                                        <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">Draft</span>
                                    @elseif($order->status === 'pending')
                                        <span class="inline-flex items-center rounded-md bg-yellow-50 px-2 py-1 text-xs font-medium text-yellow-800 ring-1 ring-inset ring-yellow-600/20">Pending</span>
                                    @elseif($order->status === 'approved')
                                        <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10">Approved</span>
                                    @elseif($order->status === 'ordered')
                                        <span class="inline-flex items-center rounded-md bg-indigo-50 px-2 py-1 text-xs font-medium text-indigo-700 ring-1 ring-inset ring-indigo-700/10">Ordered</span>
                                    @elseif($order->status === 'partial_received')
                                        <span class="inline-flex items-center rounded-md bg-orange-50 px-2 py-1 text-xs font-medium text-orange-700 ring-1 ring-inset ring-orange-700/10">Partial</span>
                                    @elseif($order->status === 'completed')
                                        <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Completed</span>
                                    @else
                                        <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10">Cancelled</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        {{ $order->order_date ? \Carbon\Carbon::parse($order->order_date)->format('Y/m/d') : 'Not set' }}
                                    </div>
                                    @if($order->expected_delivery)
                                        <div class="text-sm text-gray-500">
                                            Due: {{ \Carbon\Carbon::parse($order->expected_delivery)->format('Y/m/d') }}
                                            @if(\Carbon\Carbon::parse($order->expected_delivery)->isPast() && $order->status !== 'completed')
                                                <span class="text-red-500">(Overdue)</span>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('purchase-orders.show', $order->id) }}" 
                                           class="text-blue-600 hover:text-blue-900">View</a>
                                        
                                        @if(in_array($order->status, ['draft', 'pending']))
                                            <a href="{{ route('purchase-orders.edit', $order->id) }}" 
                                               class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                        @endif

                                        @if($order->status === 'approved')
                                            <button @click="sendToSupplier({{ $order->id }})" 
                                                    class="text-green-600 hover:text-green-900">Send</button>
                                        @endif

                                        @if(in_array($order->status, ['ordered', 'partial_received']))
                                            <button @click="receiveItems({{ $order->id }})" 
                                                    class="text-purple-600 hover:text-purple-900">Receive</button>
                                        @endif

                                        <!-- Dropdown for more actions -->
                                        <div class="relative inline-block text-left z-50">
                                            <button @click="showDropdown = showDropdown === {{ $order->id }} ? null : {{ $order->id }}" 
                                                    type="button"
                                                    class="inline-flex items-center p-2 text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 rounded-md"
                                                    aria-expanded="false">
                                                <span class="sr-only">Open options menu</span>
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z" />
                                                </svg>
                                            </button>

                                            <div x-show="showDropdown === {{ $order->id }}" 
                                                 x-transition:enter="transition ease-out duration-200"
                                                 x-transition:enter-start="transform opacity-0 scale-95"
                                                 x-transition:enter-end="transform opacity-100 scale-100"
                                                 x-transition:leave="transition ease-in duration-150"
                                                 x-transition:leave-start="transform opacity-100 scale-100"
                                                 x-transition:leave-end="transform opacity-0 scale-95"
                                                 @click.away="showDropdown = null"
                                                 class="absolute right-0 top-full mt-2 w-56 origin-top-right divide-y divide-gray-100 rounded-md bg-white shadow-xl ring-1 ring-black ring-opacity-5 focus:outline-none"
                                                 style="z-index: 99999;"
                                                 x-cloak>
                                                <div class="py-1">
                                                    <a href="{{ route('purchase-orders.show', $order->id) }}" 
                                                       class="group flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                                                        <svg class="mr-3 h-4 w-4 text-gray-400 group-hover:text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        </svg>
                                                        View Details
                                                    </a>
                                                    @if(in_array($order->status, ['draft', 'pending']))
                                                        <a href="{{ route('purchase-orders.edit', $order->id) }}" 
                                                           class="group flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                                                            <svg class="mr-3 h-4 w-4 text-gray-400 group-hover:text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                                            </svg>
                                                            Edit Order
                                                        </a>
                                                    @endif
                                                </div>
                                                <div class="py-1">
                                                    <a href="{{ route('purchase-orders.pdf', $order->id) }}" 
                                                       class="group flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                                                        <svg class="mr-3 h-4 w-4 text-gray-400 group-hover:text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                                        </svg>
                                                        Download PDF
                                                    </a>
                                                    <a href="{{ route('purchase-orders.duplicate', $order->id) }}" 
                                                       class="group flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                                                        <svg class="mr-3 h-4 w-4 text-gray-400 group-hover:text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.728 9.728 0 00.686 3.712M11.25 3.375c0-.621.504-1.125 1.125-1.125h9.75c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a9.728 9.728 0 01-.686-3.712M11.25 3.375L15 7.125h-3.75V3.375z" />
                                                        </svg>
                                                        Duplicate Order
                                                    </a>
                                                    @if($order->status === 'approved' || $order->status === 'ordered')
                                                        <button @click="sendToSupplier({{ $order->id }})" 
                                                                class="group flex w-full items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                                                            <svg class="mr-3 h-4 w-4 text-gray-400 group-hover:text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                                                            </svg>
                                                            Send to Supplier
                                                        </button>
                                                    @endif
                                                </div>
                                                @if(Auth::user()->isAdmin())
                                                    <div class="py-1">
                                                        <button @click="deleteOrder({{ $order->id }})" 
                                                                class="group flex w-full items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-700">
                                                            <svg class="mr-3 h-4 w-4 text-red-400 group-hover:text-red-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                            </svg>
                                                            Delete Order
                                                        </button>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No purchase orders found</h3>
                    <p class="mt-1 text-sm text-gray-500">Get started by creating your first purchase order.</p>
                    <div class="mt-6">
                        <a href="{{ route('purchase-orders.create') }}" class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500">
                            <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                            </svg>
                            Create Purchase Order
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Pagination -->
    @if($purchaseOrders->hasPages())
        <div class="mt-6">
            {{ $purchaseOrders->links() }}
        </div>
    @endif

    <!-- Quick Stats Summary -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 relative z-10">
        <!-- Pending Approval -->
        <div class="enterprise-card rounded-xl relative z-10">
            <div class="px-5 py-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-8 w-8 rounded-md bg-yellow-500 text-white">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Pending Approval</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $pendingCount ?? 0 }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- This Month's Orders -->
        <div class="enterprise-card rounded-xl">
            <div class="px-5 py-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-8 w-8 rounded-md bg-blue-500 text-white">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Monthly Orders</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $monthlyOrdersCount ?? 0 }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Overdue Deliveries -->
        <div class="enterprise-card rounded-xl">
            <div class="px-5 py-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-8 w-8 rounded-md bg-red-500 text-white">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Overdue</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $overdueCount ?? 0 }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Value -->
        <div class="enterprise-card rounded-xl">
            <div class="px-5 py-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-8 w-8 rounded-md bg-green-500 text-white">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Value</dt>
                            <dd class="text-lg font-medium text-gray-900">LKR {{ number_format($totalValue ?? 0) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function purchaseOrderIndex() {
    return {
        search: '',
        showDropdown: null,
        selectedOrders: [],
        filters: {
            status: '',
            supplier: '',
            date_from: ''
        },

        applyFilters() {
            const params = new URLSearchParams();
            if (this.search) params.set('search', this.search);
            if (this.filters.status) params.set('status', this.filters.status);
            if (this.filters.supplier) params.set('supplier', this.filters.supplier);
            if (this.filters.date_from) params.set('date_from', this.filters.date_from);
            
            window.location.search = params.toString();
        },

        toggleAll() {
            // Toggle all visible orders selection
            const checkboxes = document.querySelectorAll('tbody input[type="checkbox"]');
            const allChecked = this.selectedOrders.length === checkboxes.length;
            
            if (allChecked) {
                this.selectedOrders = [];
            } else {
                this.selectedOrders = Array.from(checkboxes).map(cb => parseInt(cb.value));
            }
        },

        toggleOrder(orderId) {
            const index = this.selectedOrders.indexOf(orderId);
            if (index > -1) {
                this.selectedOrders.splice(index, 1);
            } else {
                this.selectedOrders.push(orderId);
            }
        },

        async sendToSupplier(orderId) {
            if (confirm('Send this purchase order to the supplier?')) {
                try {
                    const response = await fetch(`/purchase-orders/${orderId}/send`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });

                    if (response.ok) {
                        location.reload();
                    } else {
                        alert('Failed to send purchase order');
                    }
                } catch (error) {
                    alert('Network error occurred');
                }
            }
        },

        receiveItems(orderId) {
            window.location.href = `/purchase-orders/${orderId}/receive`;
        },

        async deleteOrder(orderId) {
            if (confirm('Are you sure you want to delete this purchase order?')) {
                try {
                    const response = await fetch(`/purchase-orders/${orderId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });

                    if (response.ok) {
                        location.reload();
                    } else {
                        alert('Failed to delete purchase order');
                    }
                } catch (error) {
                    alert('Network error occurred');
                }
            }
        },

        exportData() {
            const params = new URLSearchParams(window.location.search);
            params.set('export', 'true');
            window.open('/purchase-orders?' + params.toString(), '_blank');
        },

        bulkAction() {
            if (this.selectedOrders.length === 0) return;
            
            const action = prompt('Bulk action for selected orders:\n1. Approve\n2. Cancel\n3. Export\n\nEnter choice (1-3):');
            
            switch (action) {
                case '1':
                    this.bulkApprove();
                    break;
                case '2':
                    this.bulkCancel();
                    break;
                case '3':
                    this.bulkExport();
                    break;
            }
        },

        async bulkApprove() {
            // Implementation for bulk approve
            console.log('Bulk approve:', this.selectedOrders);
        },

        async bulkCancel() {
            // Implementation for bulk cancel
            console.log('Bulk cancel:', this.selectedOrders);
        },

        bulkExport() {
            const params = new URLSearchParams();
            params.set('export', 'true');
            params.set('orders', this.selectedOrders.join(','));
            window.open('/purchase-orders?' + params.toString(), '_blank');
        }
    }
}

// Ensure dropdown appears above all elements
document.addEventListener('DOMContentLoaded', function() {
    // Handle dropdown visibility with proper z-index
    document.addEventListener('click', function(e) {
        if (e.target.closest('button[\\@click*="showDropdown"]')) {
            setTimeout(() => {
                const openDropdown = document.querySelector('div[x-show*="showDropdown"]:not([style*="display: none"])');
                if (openDropdown) {
                    // Ensure maximum z-index without changing position
                    openDropdown.style.zIndex = '99999';
                }
            }, 10);
        }
    });
});
</script>
@endsection