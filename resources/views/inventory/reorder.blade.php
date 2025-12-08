@extends('layouts.enterprise')

@section('header')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Reorder Suggestions</h1>
        <p class="mt-2 text-sm text-gray-600">Products that need to be reordered based on minimum stock levels</p>
    </div>
    <div class="flex space-x-3">
        <button id="generatePO" class="enterprise-btn-success">
            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Generate Purchase Order
        </button>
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
<div x-data="reorderManager()">
    <!-- Summary -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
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
                            <dt class="text-sm font-medium text-gray-500 truncate">Products to Reorder</dt>
                            <dd class="text-2xl font-bold text-gray-900">{{ $products->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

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
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Suggested Qty</dt>
                            <dd class="text-2xl font-bold text-gray-900" x-text="totalSuggestedQty"></dd>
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Estimated Cost</dt>
                            <dd class="text-2xl font-bold text-gray-900" x-text="'$' + estimatedCost.toLocaleString()"></dd>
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Selected Items</dt>
                            <dd class="text-2xl font-bold text-gray-900" x-text="selectedItems.length"></dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($products->count() > 0)
    <!-- Reorder Table -->
    <div class="enterprise-card">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Reorder Suggestions</h3>
                <div class="flex items-center space-x-4">
                    <label class="flex items-center">
                        <input type="checkbox" @change="toggleSelectAll()" class="enterprise-checkbox mr-2">
                        <span class="text-sm text-gray-600">Select All</span>
                    </label>
                    <span class="text-sm text-gray-500">{{ $products->count() }} products need reordering</span>
                </div>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="enterprise-table">
                <thead class="enterprise-table-header">
                    <tr>
                        <th class="w-12">
                            <span class="sr-only">Select</span>
                        </th>
                        <th>Product</th>
                        <th>Current Stock</th>
                        <th>Minimum Stock</th>
                        <th>Maximum Stock</th>
                        <th>Shortage</th>
                        <th>Suggested Qty</th>
                        <th>Order Qty</th>
                        <th>Cost per Unit</th>
                        <th>Total Cost</th>
                        <th>Priority</th>
                    </tr>
                </thead>
                <tbody class="enterprise-table-body">
                    @foreach($products as $product)
                    <tr class="enterprise-table-row">
                        <td class="enterprise-table-cell">
                            <input type="checkbox" 
                                   x-model="selectedItems"
                                   value="{{ $product->id }}"
                                   class="enterprise-checkbox">
                        </td>
                        <td class="enterprise-table-cell">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $product->name }}</p>
                                <p class="text-sm text-gray-500">{{ $product->code }}</p>
                                @if($product->category)
                                    <p class="text-xs text-gray-400">{{ $product->category }}</p>
                                @endif
                            </div>
                        </td>
                        <td class="enterprise-table-cell">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($product->current_stock <= 0) bg-red-100 text-red-800 
                                @else bg-orange-100 text-orange-800 @endif">
                                {{ $product->current_stock }}
                            </span>
                        </td>
                        <td class="enterprise-table-cell">
                            <span class="text-sm text-gray-900">{{ $product->minimum_stock }}</span>
                        </td>
                        <td class="enterprise-table-cell">
                            <span class="text-sm text-gray-900">{{ $product->maximum_stock }}</span>
                        </td>
                        <td class="enterprise-table-cell">
                            @php $shortage = max(0, $product->minimum_stock - $product->current_stock); @endphp
                            <span class="text-sm font-medium text-red-600">{{ $shortage }}</span>
                        </td>
                        <td class="enterprise-table-cell">
                            <span class="text-sm font-medium text-blue-600">{{ $product->suggested_quantity }}</span>
                        </td>
                        <td class="enterprise-table-cell">
                            <input type="number" 
                                   min="0"
                                   x-model="orderQuantities[{{ $product->id }}]"
                                   data-product-id="{{ $product->id }}"
                                   data-cost-price="{{ $product->cost_price }}"
                                   @input="updateCalculations()"
                                   class="w-20 px-2 py-1 text-sm border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                   value="{{ $product->suggested_quantity }}">
                        </td>
                        <td class="enterprise-table-cell">
                            <span class="text-sm text-gray-900">LKR {{ number_format($product->cost_price, 2) }}</span>
                        </td>
                        <td class="enterprise-table-cell">
                            <span class="text-sm font-medium text-gray-900" 
                                  x-text="'LKR ' + ((orderQuantities[{{ $product->id }}] || 0) * {{ $product->cost_price }}).toFixed(2)">
                                LKR {{ number_format($product->suggested_quantity * $product->cost_price, 2) }}
                            </span>
                        </td>
                        <td class="enterprise-table-cell">
                            @if($product->current_stock <= 0)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    Critical
                                </span>
                            @elseif($shortage >= $product->minimum_stock * 0.5)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                    High
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    Medium
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Actions -->
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            <div class="flex justify-between items-center">
                <div class="text-sm text-gray-600">
                    <span x-text="selectedItems.length"></span> products selected
                    • Total cost: <span class="font-medium" x-text="'$' + selectedTotalCost.toFixed(2)"></span>
                </div>
                <div class="flex space-x-3">
                    <button @click="exportSelected()" 
                            :disabled="selectedItems.length === 0"
                            class="enterprise-btn-secondary"
                            :class="{ 'opacity-50 cursor-not-allowed': selectedItems.length === 0 }">
                        <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Export List
                    </button>
                    <button @click="createPurchaseOrder()" 
                            :disabled="selectedItems.length === 0"
                            class="enterprise-btn-primary"
                            :class="{ 'opacity-50 cursor-not-allowed': selectedItems.length === 0 }">
                        <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Create Purchase Order
                    </button>
                </div>
            </div>
        </div>
    </div>

    @else
    <!-- Empty State -->
    <div class="enterprise-card">
        <div class="px-6 py-20 text-center">
            <svg class="mx-auto h-12 w-12 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h3 class="mt-4 text-lg font-semibold text-gray-900">All products well-stocked!</h3>
            <p class="mt-2 text-sm text-gray-600">
                No products are currently below their minimum stock levels.
            </p>
            <div class="mt-6">
                <a href="{{ route('inventory.dashboard') }}" class="enterprise-btn-primary">
                    Back to Dashboard
                </a>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
function reorderManager() {
    return {
        selectedItems: [],
        orderQuantities: @json($products->pluck('suggested_quantity', 'id')),
        
        get totalSuggestedQty() {
            return Object.values(this.orderQuantities).reduce((sum, qty) => sum + (parseInt(qty) || 0), 0);
        },
        
        get estimatedCost() {
            let total = 0;
            @foreach($products as $product)
                total += (this.orderQuantities[{{ $product->id }}] || 0) * {{ $product->cost_price }};
            @endforeach
            return total;
        },
        
        get selectedTotalCost() {
            let total = 0;
            this.selectedItems.forEach(productId => {
                const qty = this.orderQuantities[productId] || 0;
                @foreach($products as $product)
                    if (productId == {{ $product->id }}) {
                        total += qty * {{ $product->cost_price }};
                    }
                @endforeach
            });
            return total;
        },
        
        toggleSelectAll() {
            if (this.selectedItems.length === {{ $products->count() }}) {
                this.selectedItems = [];
            } else {
                this.selectedItems = [@foreach($products as $product){{ $product->id }}{{ !$loop->last ? ',' : '' }}@endforeach];
            }
        },
        
        updateCalculations() {
            // Reactivity will handle the calculations
        },
        
        exportSelected() {
            if (this.selectedItems.length === 0) return;
            
            const params = new URLSearchParams();
            params.append('type', 'reorder_list');
            this.selectedItems.forEach(id => {
                params.append('selected[]', id);
                params.append('quantities[' + id + ']', this.orderQuantities[id] || 0);
            });
            
            window.open('{{ route("inventory.export") }}?' + params.toString(), '_blank');
        },
        
        createPurchaseOrder() {
            if (this.selectedItems.length === 0) {
                alert('Please select at least one product');
                return;
            }
            
            const formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            
            this.selectedItems.forEach(id => {
                const qty = this.orderQuantities[id] || 0;
                if (qty > 0) {
                    formData.append('products[]', id);
                    formData.append('quantities[]', qty);
                }
            });
            
            // Redirect to purchase order creation with pre-filled data
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("purchase-orders.create-from-reorder") }}';
            
            for (let [key, value] of formData.entries()) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = value;
                form.appendChild(input);
            }
            
            document.body.appendChild(form);
            form.submit();
        }
    }
}
</script>
@endsection