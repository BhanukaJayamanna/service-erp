@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Edit Product - {{ $product->name }}
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
                {{ $product->product_code }} - {{ ucfirst(str_replace('_', ' ', $product->category)) }}
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('products.show', $product->id) }}" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M7.72 12.53a.75.75 0 010-1.06L10.94 8.25H6.5a.75.75 0 010-1.5h6.44l-3.22-3.22a.75.75 0 111.06-1.06l4.5 4.5a.75.75 0 010 1.06l-4.5 4.5a.75.75 0 01-1.06 0z" clip-rule="evenodd" />
                </svg>
                Back to Product
            </a>
        </span>
    </div>
@endsection

@section('content')
<div x-data="productEditForm()" class="max-w-4xl mx-auto">
    <form @submit.prevent="submitForm" class="space-y-8">
        @csrf
        @method('PUT')
        
        <!-- Stock Alert -->
        @if($product->current_stock <= $product->minimum_stock && $product->minimum_stock > 0)
        <div class="rounded-md bg-yellow-50 p-4 border border-yellow-200">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.485 3.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 3.495zM10 6a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 6zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800">Low Stock Warning</h3>
                    <div class="mt-2 text-sm text-yellow-700">
                        <p>Current stock ({{ $product->current_stock }}) is below minimum level ({{ $product->minimum_stock }}). Consider updating stock levels.</p>
                    </div>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Basic Product Information -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Basic Information</h3>
                <p class="mt-1 text-sm text-gray-600">Update product identification and basic details</p>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Product Name *</label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               x-model="form.name"
                               class="enterprise-input" 
                               required>
                    </div>

                    <div>
                        <label for="product_code" class="block text-sm font-medium text-gray-700 mb-2">Product Code</label>
                        <input type="text" 
                               id="product_code" 
                               name="product_code" 
                               x-model="form.product_code"
                               class="enterprise-input">
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
                        <select id="category" 
                                name="category" 
                                x-model="form.category"
                                class="enterprise-input" 
                                required>
                            <option value="">Select Category</option>
                            <option value="lubricants">Lubricants</option>
                            <option value="filters">Filters</option>
                            <option value="brake_parts">Brake Parts</option>
                            <option value="engine_parts">Engine Parts</option>
                            <option value="electrical">Electrical</option>
                            <option value="suspension">Suspension</option>
                            <option value="tires">Tires & Wheels</option>
                            <option value="batteries">Batteries</option>
                            <option value="tools">Tools & Equipment</option>
                            <option value="accessories">Accessories</option>
                            <option value="chemicals">Chemicals & Cleaners</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div>
                        <label for="subcategory" class="block text-sm font-medium text-gray-700 mb-2">Subcategory</label>
                        <input type="text" 
                               id="subcategory" 
                               name="subcategory" 
                               x-model="form.subcategory"
                               class="enterprise-input">
                    </div>

                    <div>
                        <label for="brand" class="block text-sm font-medium text-gray-700 mb-2">Brand</label>
                        <input type="text" 
                               id="brand" 
                               name="brand" 
                               x-model="form.brand"
                               class="enterprise-input">
                    </div>

                    <div>
                        <label for="model_compatibility" class="block text-sm font-medium text-gray-700 mb-2">Model Compatibility</label>
                        <input type="text" 
                               id="model_compatibility" 
                               name="model_compatibility" 
                               x-model="form.model_compatibility"
                               class="enterprise-input">
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="description" 
                              name="description" 
                              x-model="form.description"
                              rows="3" 
                              class="enterprise-input"></textarea>
                </div>
            </div>
        </div>

        <!-- Pricing & Inventory -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Pricing & Inventory</h3>
                <p class="mt-1 text-sm text-gray-600">Update pricing and inventory levels</p>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div>
                        <label for="unit_of_measure" class="block text-sm font-medium text-gray-700 mb-2">Unit of Measure *</label>
                        <select id="unit_of_measure" 
                                name="unit_of_measure" 
                                x-model="form.unit_of_measure"
                                class="enterprise-input" 
                                required>
                            <option value="">Select Unit</option>
                            <option value="piece">Piece</option>
                            <option value="liter">Liter</option>
                            <option value="kilogram">Kilogram</option>
                            <option value="meter">Meter</option>
                            <option value="set">Set</option>
                            <option value="pair">Pair</option>
                            <option value="bottle">Bottle</option>
                            <option value="box">Box</option>
                        </select>
                    </div>

                    <div>
                        <label for="cost_price" class="block text-sm font-medium text-gray-700 mb-2">Cost Price (LKR) *</label>
                        <input type="number" 
                               id="cost_price" 
                               name="cost_price" 
                               x-model="form.cost_price"
                               @input="calculateSelling()"
                               class="enterprise-input" 
                               step="0.01"
                               min="0"
                               required>
                    </div>

                    <div>
                        <label for="markup_percentage" class="block text-sm font-medium text-gray-700 mb-2">Markup %</label>
                        <input type="number" 
                               id="markup_percentage" 
                               name="markup_percentage" 
                               x-model="form.markup_percentage"
                               @input="calculateSelling()"
                               class="enterprise-input" 
                               step="0.1"
                               min="0">
                    </div>

                    <div>
                        <label for="selling_price" class="block text-sm font-medium text-gray-700 mb-2">Selling Price (LKR) *</label>
                        <input type="number" 
                               id="selling_price" 
                               name="selling_price" 
                               x-model="form.selling_price"
                               @input="calculateMarkup()"
                               class="enterprise-input" 
                               step="0.01"
                               min="0"
                               required>
                    </div>

                    <div>
                        <label for="minimum_stock" class="block text-sm font-medium text-gray-700 mb-2">Minimum Stock Level</label>
                        <input type="number" 
                               id="minimum_stock" 
                               name="minimum_stock" 
                               x-model="form.minimum_stock"
                               class="enterprise-input" 
                               min="0">
                    </div>

                    <div>
                        <label for="current_stock" class="block text-sm font-medium text-gray-700 mb-2">
                            Current Stock 
                            <span class="text-xs text-gray-500">(was: {{ number_format($product->current_stock) }})</span>
                        </label>
                        <input type="number" 
                               id="current_stock" 
                               name="current_stock" 
                               x-model="form.current_stock"
                               class="enterprise-input" 
                               min="0">
                        <p class="mt-1 text-xs text-gray-500">Note: Stock adjustments will be logged in transaction history</p>
                    </div>
                </div>

                <!-- Price Change Alert -->
                <div x-show="form.cost_price != originalCostPrice || form.selling_price != originalSellingPrice" 
                     class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-blue-900 mb-2">Price Change Impact</h4>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 text-sm">
                        <div>
                            <dt class="text-blue-600">New Profit per Unit</dt>
                            <dd class="font-semibold text-blue-900" x-text="'LKR ' + (parseFloat(form.selling_price) - parseFloat(form.cost_price)).toFixed(2)"></dd>
                        </div>
                        <div>
                            <dt class="text-blue-600">New Profit Margin</dt>
                            <dd class="font-semibold text-blue-900" x-text="((parseFloat(form.selling_price) - parseFloat(form.cost_price)) / parseFloat(form.selling_price) * 100).toFixed(1) + '%'"></dd>
                        </div>
                        <div>
                            <dt class="text-blue-600">Stock Value Impact</dt>
                            <dd class="font-semibold text-blue-900" x-text="'LKR ' + ((parseFloat(form.cost_price) - originalCostPrice) * parseFloat(form.current_stock)).toFixed(2)"></dd>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Identification -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Product Identification</h3>
                <p class="mt-1 text-sm text-gray-600">Barcodes and supplier information</p>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="barcode" class="block text-sm font-medium text-gray-700 mb-2">Barcode/UPC</label>
                        <input type="text" 
                               id="barcode" 
                               name="barcode" 
                               x-model="form.barcode"
                               class="enterprise-input">
                    </div>

                    <div>
                        <label for="supplier" class="block text-sm font-medium text-gray-700 mb-2">Primary Supplier</label>
                        <select id="supplier" 
                                name="supplier_id" 
                                x-model="form.supplier_id"
                                class="enterprise-input">
                            <option value="">Select Supplier</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="supplier_part_number" class="block text-sm font-medium text-gray-700 mb-2">Supplier Part Number</label>
                        <input type="text" 
                               id="supplier_part_number" 
                               name="supplier_part_number" 
                               x-model="form.supplier_part_number"
                               class="enterprise-input">
                    </div>

                    <div>
                        <label for="warranty_period" class="block text-sm font-medium text-gray-700 mb-2">Warranty Period (Months)</label>
                        <input type="number" 
                               id="warranty_period" 
                               name="warranty_period" 
                               x-model="form.warranty_period"
                               class="enterprise-input" 
                               min="0">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Storage Location</label>
                        <input type="text" 
                               id="location" 
                               name="location" 
                               x-model="form.location"
                               class="enterprise-input">
                    </div>

                    <div>
                        <label for="hsn_code" class="block text-sm font-medium text-gray-700 mb-2">HSN Code</label>
                        <input type="text" 
                               id="hsn_code" 
                               name="hsn_code" 
                               x-model="form.hsn_code"
                               class="enterprise-input">
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Status -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Product Status</h3>
                <p class="mt-1 text-sm text-gray-600">Set product availability and status</p>
            </div>
            <div class="px-6 py-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="status" 
                                name="status" 
                                x-model="form.status"
                                class="enterprise-input">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="discontinued">Discontinued</option>
                        </select>
                    </div>

                    <div class="flex items-center pt-6">
                        <input id="is_service_item" 
                               name="is_service_item" 
                               type="checkbox" 
                               x-model="form.is_service_item"
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="is_service_item" class="ml-2 block text-sm text-gray-900">
                            This is a service item (not physical inventory)
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-between pt-6">
            <div>
                @if(($product->jobCardMaterials->count() ?? 0) === 0 && ($product->purchaseOrderItems->count() ?? 0) === 0)
                    <button type="button" 
                            @click="confirmDelete()"
                            class="inline-flex items-center px-6 py-3 border border-red-300 shadow-sm text-base font-medium rounded-lg text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Delete Product
                    </button>
                @endif
            </div>
            
            <div class="flex space-x-4">
                <a href="{{ route('products.show', $product->id) }}" 
                   class="inline-flex items-center px-6 py-3 border border-gray-300 shadow-sm text-base font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Cancel
                </a>
                <button type="submit" 
                        :disabled="loading"
                        class="enterprise-button inline-flex items-center px-6 py-3 text-base font-medium rounded-lg text-white shadow-sm">
                    <span x-show="!loading">Update Product</span>
                    <span x-show="loading" class="flex items-center">
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Updating...
                    </span>
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Delete Confirmation Modal -->
<div x-show="showDeleteModal" 
     x-transition:enter="ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 overflow-y-auto" 
     style="display: none;">
    <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
        
        <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
            <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                        <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                        </svg>
                    </div>
                    <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                        <h3 class="text-base font-semibold leading-6 text-gray-900">Delete Product</h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">
                                Are you sure you want to delete this product? This action cannot be undone and will remove all associated data.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                <button type="button" 
                        @click="deleteProduct()"
                        class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">
                    Delete
                </button>
                <button type="button" 
                        @click="showDeleteModal = false"
                        class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function productEditForm() {
    return {
        loading: false,
        showDeleteModal: false,
        originalCostPrice: parseFloat('{{ $product->cost_price }}'),
        originalSellingPrice: parseFloat('{{ $product->selling_price }}'),
        form: {
            name: '{{ addslashes($product->name) }}',
            product_code: '{{ $product->product_code }}',
            category: '{{ $product->category }}',
            subcategory: '{{ addslashes($product->subcategory ?? '') }}',
            brand: '{{ addslashes($product->brand ?? '') }}',
            model_compatibility: '{{ addslashes($product->model_compatibility ?? '') }}',
            description: '{{ addslashes($product->description ?? '') }}',
            unit_of_measure: '{{ $product->unit_of_measure }}',
            cost_price: parseFloat('{{ $product->cost_price }}'),
            markup_percentage: parseFloat('{{ $product->markup_percentage ?? 0 }}'),
            selling_price: parseFloat('{{ $product->selling_price }}'),
            minimum_stock: parseInt('{{ $product->minimum_stock ?? 0 }}'),
            current_stock: parseInt('{{ $product->current_stock }}'),
            barcode: '{{ $product->barcode }}',
            supplier_id: '{{ $product->supplier_id ?? "" }}',
            supplier_part_number: '{{ addslashes($product->supplier_part_number ?? '') }}',
            warranty_period: parseInt('{{ $product->warranty_period ?? 0 }}'),
            location: '{{ addslashes($product->location ?? '') }}',
            hsn_code: '{{ $product->hsn_code }}',
            status: '{{ $product->status }}',
            is_service_item: {{ $product->is_service_item ? 'true' : 'false' }}
        },

        calculateSelling() {
            if (this.form.cost_price && this.form.markup_percentage) {
                this.form.selling_price = parseFloat((this.form.cost_price * (1 + this.form.markup_percentage / 100)).toFixed(2));
            }
        },

        calculateMarkup() {
            if (this.form.cost_price && this.form.selling_price) {
                this.form.markup_percentage = parseFloat(((this.form.selling_price - this.form.cost_price) / this.form.cost_price * 100).toFixed(1));
            }
        },

        async submitForm() {
            this.loading = true;
            
            try {
                const response = await fetch('{{ route("products.update", $product->id) }}', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(this.form)
                });

                if (response.ok) {
                    window.location.href = '{{ route("products.show", $product->id) }}';
                } else {
                    const error = await response.json();
                    alert('Error: ' + (error.message || 'Failed to update product'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Network error. Please try again.');
            } finally {
                this.loading = false;
            }
        },

        confirmDelete() {
            this.showDeleteModal = true;
        },

        async deleteProduct() {
            try {
                const response = await fetch('{{ route("products.destroy", $product->id) }}', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                if (response.ok) {
                    window.location.href = '{{ route("products.index") }}';
                } else {
                    const error = await response.json();
                    alert('Error: ' + (error.message || 'Failed to delete product'));
                    this.showDeleteModal = false;
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Network error. Please try again.');
                this.showDeleteModal = false;
            }
        }
    }
}
</script>
@endsection