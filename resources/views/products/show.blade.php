@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            {{ $product->name }}
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                </svg>
                {{ $product->product_code }}
            </div>
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                </svg>
                {{ ucfirst(str_replace('_', ' ', $product->category)) }}
            </div>
            @if($product->brand)
                <div class="mt-2 flex items-center text-sm text-gray-500">
                    <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ $product->brand }}
                </div>
            @endif
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="hidden sm:block">
            <button type="button" onclick="window.print()" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                </svg>
                Print Details
            </button>
        </span>
        
        @if($product->barcode)
        <span class="ml-3 hidden sm:block">
            <button type="button" onclick="printBarcode()" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h2M4 4h5V2a1 1 0 011-1h4a1 1 0 011 1v2h5a1 1 0 011 1v5M4 4a1 1 0 00-1 1v5h2V5h5V4z" />
                </svg>
                Print Barcode
            </button>
        </span>
        @endif
        
        <span class="ml-3 hidden sm:block">
            <a href="{{ route('purchase-orders.create', ['product_id' => $product->id]) }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Reorder Stock
            </a>
        </span>

        <span class="ml-3">
            <a href="{{ route('products.edit', $product->id) }}" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
                Edit
            </a>
        </span>
    </div>
@endsection

@section('content')
<div class="max-w-7xl mx-auto space-y-8">
    <!-- Product Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Product Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Information -->
            <div class="enterprise-card rounded-xl">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Product Information</h3>
                </div>
                <div class="px-6 py-6">
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Product Code</dt>
                            <dd class="mt-1 text-lg font-mono text-gray-900">{{ $product->product_code }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Category</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ ucfirst(str_replace('_', ' ', $product->category)) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Preferred Supplier</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                @if($product->supplier)
                                    <a href="{{ route('suppliers.show', $product->supplier->id) }}" class="text-blue-600 hover:text-blue-500">
                                        {{ $product->supplier->name }}
                                    </a>
                                @else
                                    <span class="text-gray-400">No supplier assigned</span>
                                @endif
                            </dd>
                        </div>
                        @if($product->subcategory)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Subcategory</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $product->subcategory }}</dd>
                        </div>
                        @endif
                        @if($product->brand)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Brand</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $product->brand }}</dd>
                        </div>
                        @endif
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Unit of Measure</dt>
                            <dd class="mt-1 text-sm text-gray-900 capitalize">{{ str_replace('_', ' ', $product->unit_of_measure) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1">
                                @if($product->status === 'active')
                                    <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Active</span>
                                @elseif($product->status === 'inactive')
                                    <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">Inactive</span>
                                @else
                                    <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10">Discontinued</span>
                                @endif
                            </dd>
                        </div>
                        @if($product->model_compatibility)
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Model Compatibility</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $product->model_compatibility }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>

            @if($product->description)
            <!-- Description -->
            <div class="enterprise-card rounded-xl">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Description</h3>
                </div>
                <div class="px-6 py-6">
                    <p class="text-sm text-gray-900 whitespace-pre-line">{{ $product->description }}</p>
                </div>
            </div>
            @endif

            <!-- Technical Details -->
            @if($product->barcode || $product->hsn_code || $product->supplier_part_number || $product->warranty_period)
            <div class="enterprise-card rounded-xl">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Technical Details</h3>
                </div>
                <div class="px-6 py-6">
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        @if($product->barcode)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Barcode</dt>
                            <dd class="mt-1 text-sm font-mono text-gray-900">{{ $product->barcode }}</dd>
                        </div>
                        @endif
                        @if($product->hsn_code)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">HSN Code</dt>
                            <dd class="mt-1 text-sm font-mono text-gray-900">{{ $product->hsn_code }}</dd>
                        </div>
                        @endif
                        @if($product->supplier_part_number)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Supplier Part Number</dt>
                            <dd class="mt-1 text-sm font-mono text-gray-900">{{ $product->supplier_part_number }}</dd>
                        </div>
                        @endif
                        @if($product->warranty_period)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Warranty Period</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $product->warranty_period }} months</dd>
                        </div>
                        @endif
                        @if($product->location)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Storage Location</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $product->location }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar Information -->
        <div class="space-y-6">
            <!-- Pricing Information -->
            <div class="enterprise-card rounded-xl">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Pricing</h3>
                </div>
                <div class="px-6 py-6">
                    <dl class="space-y-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Selling Price</dt>
                            <dd class="mt-1 text-2xl font-bold text-green-600">LKR {{ number_format($product->selling_price, 2) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Cost Price</dt>
                            <dd class="mt-1 text-lg text-gray-900">LKR {{ number_format($product->cost_price, 2) }}</dd>
                        </div>
                        @php
                            $profit = $product->selling_price - $product->cost_price;
                            $profitMargin = $product->selling_price > 0 ? ($profit / $product->selling_price) * 100 : 0;
                        @endphp
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Profit per Unit</dt>
                            <dd class="mt-1 text-lg font-semibold text-blue-600">LKR {{ number_format($profit, 2) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Profit Margin</dt>
                            <dd class="mt-1 text-lg font-semibold {{ ($profitMargin >= 20) ? 'text-green-600' : (($profitMargin >= 10) ? 'text-yellow-600' : 'text-red-600') }}">{{ number_format($profitMargin, 1) }}%</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Stock Information -->
            <div class="enterprise-card rounded-xl">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Stock Status</h3>
                </div>
                <div class="px-6 py-6">
                    <dl class="space-y-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Current Stock</dt>
                            <dd class="mt-1 text-2xl font-bold {{ $product->current_stock <= $product->minimum_stock ? 'text-red-600' : 'text-green-600' }}">
                                {{ number_format($product->current_stock) }}
                            </dd>
                        </div>
                        @if($product->minimum_stock)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Minimum Stock Level</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ number_format($product->minimum_stock) }}</dd>
                        </div>
                        @endif
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Stock Value</dt>
                            <dd class="mt-1 text-lg text-gray-900">LKR {{ number_format($product->current_stock * $product->cost_price, 2) }}</dd>
                        </div>
                        @if($product->current_stock <= $product->minimum_stock && $product->minimum_stock > 0)
                        <div class="rounded-md bg-red-50 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M8.485 3.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 3.495zM10 6a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 6zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-red-800">Low Stock Alert</h3>
                                    <div class="mt-2 text-sm text-red-700">
                                        <p>Stock level is below minimum threshold. Consider reordering.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>

            <!-- Supplier Information -->
            @if($product->supplier)
            <div class="enterprise-card rounded-xl">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Supplier</h3>
                </div>
                <div class="px-6 py-6">
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0">
                            <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                                <span class="text-sm font-medium text-white">{{ substr($product->supplier->name, 0, 1) }}</span>
                            </div>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-900">
                                <a href="{{ route('suppliers.show', $product->supplier->id) }}" class="hover:underline">{{ $product->supplier->name }}</a>
                            </p>
                            @if($product->supplier->contact_person)
                                <p class="text-sm text-gray-500">{{ $product->supplier->contact_person }}</p>
                            @endif
                            @if($product->supplier->phone)
                                <p class="text-sm text-gray-500">{{ $product->supplier->phone }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Quick Actions -->
            <div class="enterprise-card rounded-xl">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
                </div>
                <div class="px-6 py-6 space-y-3">
                    <a href="{{ route('purchase-orders.create', ['product_id' => $product->id]) }}" 
                       class="block w-full text-center px-4 py-2 border border-blue-300 rounded-md text-sm font-medium text-blue-700 bg-blue-50 hover:bg-blue-100">
                        Create Purchase Order
                    </a>
                    <a href="{{ route('inventory.adjustments', ['product_id' => $product->id]) }}" 
                       class="block w-full text-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        Adjust Stock
                    </a>
                    @if($product->barcode)
                        <button onclick="printBarcode()" 
                                class="block w-full text-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                            Print Barcode Label
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="enterprise-card rounded-xl">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">Recent Transactions</h3>
            <a href="{{ route('inventory.movements', ['product_id' => $product->id]) }}" class="text-sm text-blue-600 hover:text-blue-500">View All History</a>
        </div>
        <div class="overflow-hidden">
            @if($product->stockMovements && $product->stockMovements->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reference</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Balance</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($product->stockMovements as $transaction)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $transaction->created_at->format('M d, Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    @if($transaction->type === 'sale')
                                        <span class="text-red-600">Sale</span>
                                    @elseif($transaction->type === 'purchase')
                                        <span class="text-green-600">Purchase</span>
                                    @elseif($transaction->type === 'adjustment')
                                        <span class="text-blue-600">Adjustment</span>
                                    @else
                                        <span class="text-gray-600">{{ ucfirst($transaction->type) }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $transaction->quantity > 0 ? '+' : '' }}{{ $transaction->quantity }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if($transaction->reference_type)
                                        {{ ucfirst(str_replace('_', ' ', $transaction->reference_type)) }}
                                        @if($transaction->reference_id) #{{ $transaction->reference_id }} @endif
                                    @else
                                        {{ $transaction->notes ?? 'Manual' }}
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ number_format($transaction->quantity_after) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No transactions yet</h3>
                    <p class="mt-1 text-sm text-gray-500">This product hasn't been used in any transactions.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function printBarcode() {
    // Placeholder for barcode printing functionality
    alert('Barcode printing feature will be implemented with label printer integration');
}
</script>
@endsection