@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Create New Purchase Order
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                Purchase Management System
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
    </div>
@endsection

@section('content')
<div x-data="purchaseOrderForm()" class="max-w-6xl mx-auto">
    <form @submit.prevent="submitForm" class="space-y-8">
        @csrf
        
        <!-- Purchase Order Information -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Purchase Order Information</h3>
                <p class="mt-1 text-sm text-gray-600">Enter the basic information for the purchase order</p>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <!-- Supplier Selection -->
                    <div>
                        <label for="supplier_id" class="block text-sm font-medium text-gray-700 mb-2">Supplier *</label>
                        <div class="relative">
                            <select id="supplier_id" 
                                    name="supplier_id" 
                                    x-model="form.supplier_id"
                                    class="enterprise-input" 
                                    required>
                                <option value="">Select Supplier</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mt-2">
                            <a href="{{ route('suppliers.create') }}" class="text-sm text-blue-600 hover:text-blue-500">
                                + Add New Supplier
                            </a>
                        </div>
                    </div>

                    <!-- PO Number -->
                    <div>
                        <label for="po_number" class="block text-sm font-medium text-gray-700 mb-2">PO Number</label>
                        <input type="text" 
                               id="po_number" 
                               name="po_number" 
                               x-model="form.po_number"
                               class="enterprise-input bg-gray-50" 
                               readonly>
                        <p class="mt-1 text-xs text-gray-500">Auto-generated purchase order number</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <!-- Order Date -->
                    <div>
                        <label for="order_date" class="block text-sm font-medium text-gray-700 mb-2">Order Date *</label>
                        <input type="date" 
                               id="order_date" 
                               name="order_date" 
                               x-model="form.order_date"
                               class="enterprise-input"
                               placeholder="yyyy/mm/dd"
                               required>
                    </div>

                    <!-- Expected Date -->
                    <div>
                        <label for="expected_date" class="block text-sm font-medium text-gray-700 mb-2">Expected Delivery Date</label>
                        <input type="date" 
                               id="expected_date" 
                               name="expected_date" 
                               x-model="form.expected_date"
                               class="enterprise-input"
                               placeholder="yyyy/mm/dd">
                    </div>
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea id="notes" 
                              name="notes" 
                              x-model="form.notes"
                              rows="3" 
                              class="enterprise-input" 
                              placeholder="Additional notes or special instructions..."></textarea>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Order Items</h3>
                    <p class="mt-1 text-sm text-gray-600">Add products to this purchase order</p>
                </div>
                <button type="button" 
                        @click="showAddItemModal = true"
                        class="enterprise-btn-primary">
                    <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Add Item
                </button>
            </div>
            <div class="px-6 py-6">
                <div class="overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200" x-show="items.length > 0">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Price</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <template x-for="(item, index) in items" :key="index">
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900" x-text="item.product_name"></div>
                                        <div class="text-sm text-gray-500" x-text="`SKU: ${item.product_sku}`"></div>
                                        <input type="hidden" :name="`items[${index}][product_id]`" :value="item.product_id">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="number" 
                                               :name="`items[${index}][quantity]`"
                                               x-model="item.quantity"
                                               @input="calculateItemTotal(index)"
                                               min="1" 
                                               class="enterprise-input w-20">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="number" 
                                               :name="`items[${index}][unit_price]`"
                                               x-model="item.unit_price"
                                               @input="calculateItemTotal(index)"
                                               step="0.01" 
                                               min="0" 
                                               class="enterprise-input w-24">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm font-medium text-gray-900" x-text="`LKR ${parseFloat(item.total || 0).toFixed(2)}`"></span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <button type="button" 
                                                @click="removeItem(index)"
                                                class="text-red-600 hover:text-red-900">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-right text-sm font-medium text-gray-900">Subtotal:</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900" x-text="`LKR ${parseFloat(form.subtotal).toFixed(2)}`"></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-right text-sm font-medium text-gray-900">Tax (15%):</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900" x-text="`LKR ${parseFloat(form.tax_amount).toFixed(2)}`"></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-right text-sm font-bold text-gray-900">Total Amount:</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900" x-text="`LKR ${parseFloat(form.total_amount).toFixed(2)}`"></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>

                    <!-- Empty State -->
                    <div x-show="items.length === 0" class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No items added</h3>
                        <p class="mt-1 text-sm text-gray-500">Get started by adding your first product to this purchase order.</p>
                        <div class="mt-6">
                            <button type="button" 
                                    @click="showAddItemModal = true"
                                    class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500">
                                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                Add First Item
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="lg:col-span-1">
                <div class="enterprise-card rounded-xl">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Order Summary</h3>
                    </div>
                    <div class="px-6 py-6">
                        <dl class="space-y-4">
                            <div class="flex justify-between">
                                <dt class="text-sm font-medium text-gray-500">Items Count:</dt>
                                <dd class="text-sm text-gray-900" x-text="items.length"></dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-sm font-medium text-gray-500">Subtotal:</dt>
                                <dd class="text-sm text-gray-900" x-text="`LKR ${parseFloat(form.subtotal).toFixed(2)}`"></dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-sm font-medium text-gray-500">Tax (15%):</dt>
                                <dd class="text-sm text-gray-900" x-text="`LKR ${parseFloat(form.tax_amount).toFixed(2)}`"></dd>
                            </div>
                            <div class="flex justify-between border-t border-gray-200 pt-4">
                                <dt class="text-base font-medium text-gray-900">Total:</dt>
                                <dd class="text-base font-medium text-gray-900" x-text="`LKR ${parseFloat(form.total_amount).toFixed(2)}`"></dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-2">
                <!-- This space can be used for additional information or left empty -->
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end space-x-4 pt-6">
            <a href="{{ route('purchase-orders.index') }}" 
               class="enterprise-btn-secondary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Cancel
            </a>
            <button type="submit" 
                    :disabled="loading || items.length === 0"
                    class="enterprise-btn-primary">
                <span x-show="!loading" class="flex items-center">
                    <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Create Purchase Order
                </span>
                <span x-show="loading" class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Creating...
                </span>
            </button>
        </div>

        <!-- Hidden Inputs for Form Data -->
        <input type="hidden" name="subtotal" x-model="form.subtotal">
        <input type="hidden" name="tax_amount" x-model="form.tax_amount">
        <input type="hidden" name="total_amount" x-model="form.total_amount">
    </form>

    <!-- Add Item Modal -->
    <div x-show="showAddItemModal" 
         x-transition:enter="ease-out duration-300" 
         x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100" 
         x-transition:leave="ease-in duration-200" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0"
         class="relative z-10" 
         style="display: none;">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="showAddItemModal"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="relative transform overflow-hidden rounded-lg bg-white px-4 pt-5 pb-4 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                    <div>
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-blue-100">
                            <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-5">
                            <h3 class="text-lg font-medium leading-6 text-gray-900">Add Item to Purchase Order</h3>
                            <div class="mt-4 space-y-4">
                                <!-- Product Selection -->
                                <div>
                                    <label for="modal_product_id" class="block text-sm font-medium text-gray-700 text-left">Product *</label>
                                    <select id="modal_product_id" 
                                            x-model="newItem.product_id"
                                            @change="onProductChange()"
                                            class="enterprise-input mt-1">
                                        <option value="">Select a product</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}" 
                                                    data-name="{{ $product->name }}"
                                                    data-sku="{{ $product->sku ?? 'N/A' }}"
                                                    data-cost="{{ $product->cost_price ?? 0 }}">
                                                {{ $product->name }} ({{ $product->sku ?? 'No SKU' }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <!-- Quantity -->
                                    <div>
                                        <label for="modal_quantity" class="block text-sm font-medium text-gray-700 text-left">Quantity *</label>
                                        <input type="number" 
                                               id="modal_quantity" 
                                               x-model="newItem.quantity"
                                               min="1" 
                                               class="enterprise-input mt-1">
                                    </div>

                                    <!-- Unit Price -->
                                    <div>
                                        <label for="modal_unit_price" class="block text-sm font-medium text-gray-700 text-left">Unit Price (LKR) *</label>
                                        <input type="number" 
                                               id="modal_unit_price" 
                                               x-model="newItem.unit_price"
                                               step="0.01" 
                                               min="0" 
                                               class="enterprise-input mt-1">
                                    </div>
                                </div>

                                <!-- Total Display -->
                                <div x-show="newItem.quantity && newItem.unit_price" class="text-right">
                                    <span class="text-sm text-gray-500">Total: </span>
                                    <span class="text-sm font-medium text-gray-900" x-text="`LKR ${(parseFloat(newItem.quantity || 0) * parseFloat(newItem.unit_price || 0)).toFixed(2)}`"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense">
                        <button type="button" 
                                @click="addItem()"
                                class="inline-flex w-full justify-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-base font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:col-start-2 sm:text-sm">
                            Add Item
                        </button>
                        <button type="button" 
                                @click="showAddItemModal = false; resetNewItem()"
                                class="mt-3 inline-flex w-full justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-base font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:col-start-1 sm:mt-0 sm:text-sm">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function purchaseOrderForm() {
    return {
        loading: false,
        showAddItemModal: false,
        form: {
            supplier_id: '',
            po_number: 'PO' + new Date().toISOString().slice(0,10).replace(/-/g,'') + String(Math.floor(Math.random() * 1000)).padStart(3, '0'),
            order_date: new Date().toISOString().slice(0,10),
            expected_date: '',
            notes: '',
            subtotal: 0,
            tax_amount: 0,
            total_amount: 0
        },
        items: [],
        newItem: {
            product_id: '',
            product_name: '',
            product_sku: '',
            quantity: 1,
            unit_price: 0
        },

        init() {
            console.log('Purchase Order form initialized');
        },

        onProductChange() {
            const select = document.querySelector('#modal_product_id');
            const option = select.options[select.selectedIndex];
            if (option.value) {
                this.newItem.product_name = option.dataset.name;
                this.newItem.product_sku = option.dataset.sku;
                this.newItem.unit_price = parseFloat(option.dataset.cost || 0);
            }
        },

        addItem() {
            if (!this.newItem.product_id || !this.newItem.quantity || !this.newItem.unit_price) {
                alert('Please fill all required fields');
                return;
            }

            // Check if product already exists
            const existingIndex = this.items.findIndex(item => item.product_id === this.newItem.product_id);
            if (existingIndex > -1) {
                // Update existing item
                this.items[existingIndex].quantity = parseInt(this.items[existingIndex].quantity) + parseInt(this.newItem.quantity);
                this.calculateItemTotal(existingIndex);
            } else {
                // Add new item
                const item = { ...this.newItem };
                item.total = parseFloat(item.quantity) * parseFloat(item.unit_price);
                this.items.push(item);
            }

            this.calculateTotals();
            this.showAddItemModal = false;
            this.resetNewItem();
        },

        removeItem(index) {
            this.items.splice(index, 1);
            this.calculateTotals();
        },

        calculateItemTotal(index) {
            const item = this.items[index];
            item.total = parseFloat(item.quantity || 0) * parseFloat(item.unit_price || 0);
            this.calculateTotals();
        },

        calculateTotals() {
            const subtotal = this.items.reduce((sum, item) => sum + parseFloat(item.total || 0), 0);
            const taxAmount = subtotal * 0.15; // 15% tax
            const totalAmount = subtotal + taxAmount;

            this.form.subtotal = subtotal.toFixed(2);
            this.form.tax_amount = taxAmount.toFixed(2);
            this.form.total_amount = totalAmount.toFixed(2);
        },

        resetNewItem() {
            this.newItem = {
                product_id: '',
                product_name: '',
                product_sku: '',
                quantity: 1,
                unit_price: 0
            };
        },

        async submitForm() {
            if (this.items.length === 0) {
                alert('Please add at least one item to the purchase order');
                return;
            }

            if (!this.form.supplier_id) {
                alert('Please select a supplier');
                return;
            }

            this.loading = true;
            
            try {
                // Get CSRF token from meta tag
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                
                if (!csrfToken) {
                    throw new Error('CSRF token not found. Please refresh the page.');
                }

                // Create the data object to send
                const data = {
                    _token: csrfToken,
                    supplier_id: this.form.supplier_id,
                    order_date: this.form.order_date,
                    expected_date: this.form.expected_date || null,
                    notes: this.form.notes || null,
                    subtotal: this.form.subtotal,
                    tax_amount: this.form.tax_amount,
                    total_amount: this.form.total_amount,
                    items: this.items.map(item => ({
                        product_id: parseInt(item.product_id),
                        quantity: parseFloat(item.quantity),
                        unit_price: parseFloat(item.unit_price)
                    }))
                };

                console.log('Submitting purchase order data:', data);

                const response = await fetch('{{ route("purchase-orders.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(data)
                });

                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);

                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    const text = await response.text();
                    console.error('Non-JSON response received:', text);
                    throw new Error('Server returned an error page instead of JSON. Check server logs.');
                }

                const result = await response.json();
                console.log('JSON response:', result);

                if (response.ok && result.success) {
                    alert('Purchase order created successfully!');
                    window.location.href = '{{ route("purchase-orders.index") }}';
                } else {
                    console.error('Server response error:', result);
                    if (result.errors) {
                        const errorMessages = Object.values(result.errors).flat();
                        alert('Validation errors:\n' + errorMessages.join('\n'));
                    } else {
                        alert(result.message || 'Failed to create purchase order. Please check all required fields.');
                    }
                }
            } catch (error) {
                console.error('Purchase order creation error:', error);
                if (error.message.includes('CSRF')) {
                    alert('Security token expired. Please refresh the page and try again.');
                } else if (error.message.includes('JSON')) {
                    alert('Server error occurred. Please check your data and try again.');
                } else {
                    alert('Network error. Please check your connection and try again.');
                }
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endsection
