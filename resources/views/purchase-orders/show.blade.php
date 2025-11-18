
@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Purchase Order #{{ $purchaseOrder->po_number }}
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
                {{ ucfirst($purchaseOrder->status) }} Purchase Order
            </div>
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5a2.25 2.25 0 002.25-2.25m-18 0v-7.5A2.25 2.25 0 005.25 9h13.5a2.25 2.25 0 002.25 2.25v7.5" />
                </svg>
                {{ $purchaseOrder->order_date->format('M d, Y') }}
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('purchase-orders.index') }}" class="enterprise-btn-secondary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Back to Purchase Orders
            </a>
        </span>
        @if($purchaseOrder->status === 'pending')
        <span class="ml-3 sm:ml-3">
            <a href="{{ route('purchase-orders.edit', $purchaseOrder) }}" class="enterprise-btn-primary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
                Edit Order
            </a>
        </span>
        @endif
    </div>
@endsection

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column - Main Content -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Purchase Order Information -->
            <div class="enterprise-card rounded-xl">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Purchase Order Information</h3>
                </div>
                <div class="px-6 py-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">PO Number</dt>
                                <dd class="mt-1 text-sm font-semibold text-gray-900">{{ $purchaseOrder->po_number }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Supplier</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    <a href="{{ route('suppliers.show', $purchaseOrder->supplier) }}" class="text-blue-600 hover:text-blue-500">
                                        {{ $purchaseOrder->supplier->name }}
                                    </a>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Order Date</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $purchaseOrder->order_date->format('F d, Y') }}</dd>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Status</dt>
                                <dd class="mt-1">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                        @if($purchaseOrder->status === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($purchaseOrder->status === 'ordered') bg-blue-100 text-blue-800
                                        @elseif($purchaseOrder->status === 'received') bg-green-100 text-green-800
                                        @elseif($purchaseOrder->status === 'cancelled') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst(str_replace('_', ' ', $purchaseOrder->status)) }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Expected Date</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ $purchaseOrder->expected_date ? $purchaseOrder->expected_date->format('F d, Y') : 'Not specified' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Created By</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $purchaseOrder->creator->name ?? 'N/A' }}</dd>
                            </div>
                        </div>
                    </div>

                    @if($purchaseOrder->notes)
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <dt class="text-sm font-medium text-gray-500">Notes</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $purchaseOrder->notes }}</dd>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Order Items -->
            <div class="enterprise-card rounded-xl">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Order Items</h3>
                </div>
                <div class="px-6 py-6">
                    <div class="overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Cost</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($purchaseOrder->items as $item)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $item->product->name }}</div>
                                        <div class="text-sm text-gray-500">SKU: {{ $item->product->sku ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ number_format($item->quantity_ordered) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        LKR {{ number_format($item->unit_cost, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        LKR {{ number_format($item->total_cost, 2) }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-gray-50">
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-right text-sm font-medium text-gray-900">Subtotal:</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">LKR {{ number_format($purchaseOrder->subtotal, 2) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-right text-sm font-medium text-gray-900">Tax (15%):</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">LKR {{ number_format($purchaseOrder->tax_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-right text-sm font-bold text-gray-900">Total Amount:</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">LKR {{ number_format($purchaseOrder->total_amount, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Order Summary -->
            <div class="enterprise-card rounded-xl">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Order Summary</h3>
                </div>
                <div class="px-6 py-6">
                    <dl class="space-y-4">
                        <div class="flex justify-between">
                            <dt class="text-sm font-medium text-gray-500">Items Count:</dt>
                            <dd class="text-sm text-gray-900">{{ $purchaseOrder->items->count() }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm font-medium text-gray-500">Subtotal:</dt>
                            <dd class="text-sm text-gray-900">LKR {{ number_format($purchaseOrder->subtotal, 2) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm font-medium text-gray-500">Tax:</dt>
                            <dd class="text-sm text-gray-900">LKR {{ number_format($purchaseOrder->tax_amount, 2) }}</dd>
                        </div>
                        <div class="flex justify-between border-t border-gray-200 pt-4">
                            <dt class="text-base font-medium text-gray-900">Total:</dt>
                            <dd class="text-base font-medium text-gray-900">LKR {{ number_format($purchaseOrder->total_amount, 2) }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Supplier Information -->
            <div class="enterprise-card rounded-xl">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Supplier Information</h3>
                </div>
                <div class="px-6 py-6">
                    <div class="space-y-3">
                        <div>
                            <h4 class="text-sm font-medium text-gray-900">{{ $purchaseOrder->supplier->name }}</h4>
                        </div>
                        @if($purchaseOrder->supplier->contact_person)
                        <div>
                            <dt class="text-xs font-medium text-gray-500">Contact Person</dt>
                            <dd class="text-sm text-gray-900">{{ $purchaseOrder->supplier->contact_person }}</dd>
                        </div>
                        @endif
                        @if($purchaseOrder->supplier->phone)
                        <div>
                            <dt class="text-xs font-medium text-gray-500">Phone</dt>
                            <dd class="text-sm text-gray-900">{{ $purchaseOrder->supplier->phone }}</dd>
                        </div>
                        @endif
                        @if($purchaseOrder->supplier->email)
                        <div>
                            <dt class="text-xs font-medium text-gray-500">Email</dt>
                            <dd class="text-sm text-gray-900">{{ $purchaseOrder->supplier->email }}</dd>
                        </div>
                        @endif
                    </div>

                    <div class="mt-6 space-y-2">
                        <a href="{{ route('suppliers.show', $purchaseOrder->supplier) }}" 
                           class="block w-full text-center enterprise-btn-secondary">
                            View Supplier Details
                        </a>
                        @if($purchaseOrder->supplier->email)
                        <a href="mailto:{{ $purchaseOrder->supplier->email }}" 
                           class="block w-full text-center enterprise-btn-outline">
                            Send Email
                        </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Actions -->
            @if($purchaseOrder->status === 'pending')
            <div class="enterprise-card rounded-xl">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
                </div>
                <div class="px-6 py-6 space-y-3">
                    <form action="{{ route('purchase-orders.receive', $purchaseOrder) }}" method="POST" 
                          onsubmit="return confirmReceive()" class="w-full">
                        @csrf
                        <button type="submit" class="w-full enterprise-btn-success">
                            <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Mark as Received
                        </button>
                    </form>

                    <a href="{{ route('purchase-orders.edit', $purchaseOrder) }}" 
                       class="block w-full text-center enterprise-btn-primary">
                        <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                        </svg>
                        Edit Order
                    </a>
                </div>
            </div>
            @endif

            <!-- Timeline -->
            <div class="enterprise-card rounded-xl">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Timeline</h3>
                </div>
                <div class="px-6 py-6">
                    <div class="flow-root">
                        <ul role="list" class="-mb-8">
                            <li>
                                <div class="relative pb-8">
                                    <div class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200"></div>
                                    <div class="relative flex space-x-3">
                                        <div>
                                            <span class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center ring-8 ring-white">
                                                <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                                </svg>
                                            </span>
                                        </div>
                                        <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                            <div>
                                                <p class="text-sm text-gray-500">Order created</p>
                                            </div>
                                            <div class="whitespace-nowrap text-right text-sm text-gray-500">
                                                <time>{{ $purchaseOrder->created_at->format('M d, Y g:i A') }}</time>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            @if($purchaseOrder->received_date)
                            <li>
                                <div class="relative pb-8">
                                    <div class="relative flex space-x-3">
                                        <div>
                                            <span class="h-8 w-8 rounded-full bg-green-500 flex items-center justify-center ring-8 ring-white">
                                                <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </span>
                                        </div>
                                        <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                            <div>
                                                <p class="text-sm text-gray-500">Order received</p>
                                            </div>
                                            <div class="whitespace-nowrap text-right text-sm text-gray-500">
                                                <time>{{ $purchaseOrder->received_date->format('M d, Y g:i A') }}</time>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            @elseif($purchaseOrder->expected_date)
                            <li>
                                <div class="relative pb-8">
                                    <div class="relative flex space-x-3">
                                        <div>
                                            <span class="h-8 w-8 rounded-full bg-yellow-500 flex items-center justify-center ring-8 ring-white">
                                                <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </span>
                                        </div>
                                        <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                            <div>
                                                <p class="text-sm text-gray-500">Expected delivery</p>
                                            </div>
                                            <div class="whitespace-nowrap text-right text-sm text-gray-500">
                                                <time>{{ $purchaseOrder->expected_date->format('M d, Y') }}</time>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmReceive() {
    return confirm('Are you sure you want to mark this purchase order as received? This will update your inventory.');
}
</script>
@endsection