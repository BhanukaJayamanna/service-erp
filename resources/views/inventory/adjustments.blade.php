@extends('layouts.enterprise')

@section('header')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Stock Adjustments</h1>
        <p class="mt-2 text-sm text-gray-600">Manually adjust inventory levels for products</p>
    </div>
    <div class="flex space-x-3">
        <a href="{{ route('inventory.dashboard') }}" class="enterprise-btn-secondary">
            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707zM3 7l2-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2H7a2 2 0 01-2-2V7z" />
            </svg>
            Back to Dashboard
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="max-w-4xl mx-auto" x-data="stockAdjustment()">
    @if(isset($selectedProduct))
    <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-center">
            <svg class="h-5 w-5 text-blue-400 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="text-blue-700">
                <strong>{{ $selectedProduct->name }}</strong> has been pre-selected for stock adjustment.
            </p>
        </div>
    </div>
    @endif
    <!-- Barcode Scanner -->
    <div class="enterprise-card mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Quick Product Search</h3>
        </div>
        <div class="px-6 py-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div>
                    <label class="enterprise-label">Scan Barcode or Enter Product Code</label>
                    <input type="text" 
                           x-model="searchQuery"
                           @input="searchProduct()"
                           @keydown.enter="searchProduct()"
                           class="enterprise-input" 
                           placeholder="Scan or type product code">
                </div>
                <div>
                    <label class="enterprise-label">Or Select Product</label>
                    <select x-model="selectedProductId" @change="selectProduct()" class="enterprise-input">
                        <option value="">Choose a product...</option>
                        @foreach($products as $product)
                        <option value="{{ $product->id }}" 
                                data-name="{{ $product->name }}"
                                data-code="{{ $product->code }}"
                                data-stock="{{ $product->current_stock }}">
                            {{ $product->name }} ({{ $product->code }})
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Selected Product Info -->
    <div x-show="selectedProduct" class="enterprise-card mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Product Information</h3>
        </div>
        <div class="px-6 py-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div>
                    <p class="text-sm font-medium text-gray-500">Product Name</p>
                    <p class="text-lg font-semibold text-gray-900" x-text="selectedProduct?.name || '-'"></p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Product Code</p>
                    <p class="text-lg font-semibold text-gray-900" x-text="selectedProduct?.code || '-'"></p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Current Stock</p>
                    <p class="text-lg font-semibold" 
                       :class="selectedProduct?.current_stock <= 0 ? 'text-red-600' : 'text-green-600'"
                       x-text="selectedProduct?.current_stock || '0'"></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Adjustment Form -->
    <form method="POST" action="{{ route('inventory.adjustments.process') }}" x-show="selectedProduct">
        @csrf
        <input type="hidden" name="product_id" x-model="selectedProduct?.id">
        
        <div class="enterprise-card">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Stock Adjustment</h3>
            </div>
            <div class="px-6 py-6 space-y-6">
                <!-- Adjustment Type -->
                <div>
                    <label class="enterprise-label">Adjustment Type</label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <label class="relative">
                            <input type="radio" name="adjustment_type" value="add" x-model="adjustmentType" class="sr-only">
                            <div class="p-4 border-2 rounded-lg cursor-pointer text-center transition-all"
                                 :class="adjustmentType === 'add' ? 'border-green-500 bg-green-50' : 'border-gray-300 hover:border-gray-400'">
                                <svg class="h-6 w-6 mx-auto mb-2 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                <span class="text-sm font-medium">Add Stock</span>
                            </div>
                        </label>
                        
                        <label class="relative">
                            <input type="radio" name="adjustment_type" value="subtract" x-model="adjustmentType" class="sr-only">
                            <div class="p-4 border-2 rounded-lg cursor-pointer text-center transition-all"
                                 :class="adjustmentType === 'subtract' ? 'border-red-500 bg-red-50' : 'border-gray-300 hover:border-gray-400'">
                                <svg class="h-6 w-6 mx-auto mb-2 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                </svg>
                                <span class="text-sm font-medium">Remove Stock</span>
                            </div>
                        </label>
                        
                        <label class="relative">
                            <input type="radio" name="adjustment_type" value="set" x-model="adjustmentType" class="sr-only">
                            <div class="p-4 border-2 rounded-lg cursor-pointer text-center transition-all"
                                 :class="adjustmentType === 'set' ? 'border-blue-500 bg-blue-50' : 'border-gray-300 hover:border-gray-400'">
                                <svg class="h-6 w-6 mx-auto mb-2 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4" />
                                </svg>
                                <span class="text-sm font-medium">Set Exact</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Quantity -->
                <div>
                    <label class="enterprise-label">Quantity</label>
                    <input type="number" 
                           name="quantity" 
                           x-model="quantity"
                           min="0" 
                           step="1" 
                           class="enterprise-input" 
                           placeholder="Enter quantity"
                           required>
                    <p class="mt-1 text-sm text-gray-500">
                        <span x-show="adjustmentType === 'add'">Stock will be increased by this amount</span>
                        <span x-show="adjustmentType === 'subtract'">Stock will be decreased by this amount</span>
                        <span x-show="adjustmentType === 'set'">Stock will be set to exactly this amount</span>
                    </p>
                </div>

                <!-- Preview -->
                <div x-show="quantity && selectedProduct" class="bg-gray-50 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-gray-900 mb-2">Adjustment Preview</h4>
                    <div class="grid grid-cols-3 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500">Current Stock</p>
                            <p class="font-medium" x-text="selectedProduct?.current_stock || 0"></p>
                        </div>
                        <div>
                            <p class="text-gray-500">Adjustment</p>
                            <p class="font-medium" 
                               :class="getAdjustmentClass()"
                               x-text="getAdjustmentText()"></p>
                        </div>
                        <div>
                            <p class="text-gray-500">New Stock</p>
                            <p class="font-medium" 
                               :class="getNewStockClass()"
                               x-text="getNewStock()"></p>
                        </div>
                    </div>
                </div>

                <!-- Reason -->
                <div>
                    <label class="enterprise-label">Reason for Adjustment</label>
                    <select name="reason" class="enterprise-input mb-3" required>
                        <option value="">Select reason...</option>
                        <option value="Stock count correction">Stock count correction</option>
                        <option value="Damaged goods">Damaged goods</option>
                        <option value="Expired products">Expired products</option>
                        <option value="Theft or loss">Theft or loss</option>
                        <option value="Supplier return">Supplier return</option>
                        <option value="Customer return">Customer return</option>
                        <option value="Transfer adjustment">Transfer adjustment</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <!-- Additional Notes -->
                <div>
                    <label class="enterprise-label">Additional Notes (Optional)</label>
                    <textarea name="notes" 
                              class="enterprise-textarea" 
                              rows="3" 
                              placeholder="Add any additional details about this adjustment..."></textarea>
                </div>
            </div>
            
            <!-- Form Actions -->
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                <div class="flex justify-end space-x-4">
                    <button type="button" 
                            @click="resetForm()"
                            class="enterprise-btn-secondary">
                        Reset Form
                    </button>
                    <button type="submit" 
                            class="enterprise-btn-primary"
                            :disabled="!selectedProduct || !quantity || !adjustmentType">
                        Process Adjustment
                    </button>
                </div>
            </div>
        </div>
    </form>

    <!-- Recent Adjustments -->
    <div class="enterprise-card mt-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Recent Adjustments (Today)</h3>
        </div>
        <div class="px-6 py-4">
            @php
                $todayAdjustments = \App\Models\StockMovement::with(['product', 'creator'])
                    ->where('type', 'adjustment')
                    ->whereDate('created_at', today())
                    ->latest()
                    ->limit(10)
                    ->get();
            @endphp
            
            @if($todayAdjustments->count() > 0)
            <div class="overflow-x-auto">
                <table class="enterprise-table">
                    <thead class="enterprise-table-header">
                        <tr>
                            <th>Time</th>
                            <th>Product</th>
                            <th>Adjustment</th>
                            <th>Stock After</th>
                            <th>Reason</th>
                            <th>User</th>
                        </tr>
                    </thead>
                    <tbody class="enterprise-table-body">
                        @foreach($todayAdjustments as $adjustment)
                        <tr class="enterprise-table-row">
                            <td class="enterprise-table-cell">{{ $adjustment->created_at->format('H:i') }}</td>
                            <td class="enterprise-table-cell">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $adjustment->product->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $adjustment->product->code }}</p>
                                </div>
                            </td>
                            <td class="enterprise-table-cell">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($adjustment->quantity > 0) bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif">
                                    {{ $adjustment->quantity > 0 ? '+' : '' }}{{ $adjustment->quantity }}
                                </span>
                            </td>
                            <td class="enterprise-table-cell">{{ $adjustment->quantity_after }}</td>
                            <td class="enterprise-table-cell">
                                <span class="text-sm text-gray-600">{{ Str::limit($adjustment->notes, 30) }}</span>
                            </td>
                            <td class="enterprise-table-cell">{{ $adjustment->creator->name ?? 'System' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="empty-state">
                <div class="empty-state-content">
                    <svg class="empty-state-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <h3 class="empty-state-title">No adjustments today</h3>
                    <p class="empty-state-description">Stock adjustments made today will appear here.</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function stockAdjustment() {
    @php
        $selectedProductId = isset($selectedProduct) ? $selectedProduct->id : '';
        $selectedProductJson = isset($selectedProduct) ? json_encode($selectedProduct) : 'null';
        $searchQuery = isset($selectedProduct) ? $selectedProduct->name : '';
    @endphp
    
    return {
        searchQuery: '{{ $searchQuery }}',
        selectedProductId: '{{ $selectedProductId }}',
        selectedProduct: {!! $selectedProductJson !!},
        adjustmentType: 'add',
        quantity: '',
        
        searchProduct() {
            if (this.searchQuery.length < 2) return;
            
            // Search by name, barcode or code
            fetch(`{{ route('inventory.search-product') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    query: this.searchQuery
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.products.length > 0) {
                    this.selectedProduct = data.products[0];
                    this.selectedProductId = data.products[0].id;
                } else {
                    alert('Product not found');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error searching for product');
            });
        },
        
        selectProduct() {
            const select = event.target;
            const option = select.options[select.selectedIndex];
            
            if (this.selectedProductId) {
                this.selectedProduct = {
                    id: this.selectedProductId,
                    name: option.dataset.name,
                    code: option.dataset.code,
                    current_stock: parseInt(option.dataset.stock)
                };
            } else {
                this.selectedProduct = null;
            }
        },
        
        getAdjustmentText() {
            if (!this.quantity) return '';
            
            switch (this.adjustmentType) {
                case 'add': return '+' + this.quantity;
                case 'subtract': return '-' + this.quantity;
                case 'set': return 'Set to ' + this.quantity;
                default: return '';
            }
        },
        
        getAdjustmentClass() {
            switch (this.adjustmentType) {
                case 'add': return 'text-green-600';
                case 'subtract': return 'text-red-600';
                case 'set': return 'text-blue-600';
                default: return 'text-gray-600';
            }
        },
        
        getNewStock() {
            if (!this.quantity || !this.selectedProduct) return '';
            
            const current = this.selectedProduct.current_stock;
            const qty = parseInt(this.quantity);
            
            switch (this.adjustmentType) {
                case 'add': return current + qty;
                case 'subtract': return Math.max(0, current - qty);
                case 'set': return qty;
                default: return current;
            }
        },
        
        getNewStockClass() {
            const newStock = this.getNewStock();
            if (newStock === '') return 'text-gray-600';
            
            return newStock <= 0 ? 'text-red-600' : 'text-green-600';
        },
        
        resetForm() {
            this.searchQuery = '';
            this.selectedProductId = '';
            this.selectedProduct = null;
            this.adjustmentType = 'add';
            this.quantity = '';
        }
    }
}
</script>
@endsection