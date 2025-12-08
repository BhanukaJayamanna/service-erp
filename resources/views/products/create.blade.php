@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Add New Product
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                </svg>
                Inventory Management System
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('products.index') }}" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M7.72 12.53a.75.75 0 010-1.06L10.94 8.25H6.5a.75.75 0 010-1.5h6.44l-3.22-3.22a.75.75 0 111.06-1.06l4.5 4.5a.75.75 0 010 1.06l-4.5 4.5a.75.75 0 01-1.06 0z" clip-rule="evenodd" />
                </svg>
                Back to Products
            </a>
        </span>
    </div>
@endsection

@section('content')
<div x-data="productForm()" class="max-w-4xl mx-auto">
    <form @submit.prevent="submitForm" class="space-y-8">
        @csrf
        
        <!-- Basic Product Information -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Basic Information</h3>
                        <p class="mt-1 text-sm text-gray-600">Enter product identification and basic details</p>
                    </div>
                    <div>
                        <button type="button" 
                                @click="showTemplates = !showTemplates"
                                class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <svg class="mr-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            Quick Templates
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Quick Templates Panel -->
            <div x-show="showTemplates" x-collapse class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                <h4 class="text-sm font-medium text-gray-900 mb-3">Common Product Templates</h4>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <button type="button" 
                            @click="applyTemplate('engine_oil')"
                            class="text-left p-3 bg-white rounded-lg border border-gray-200 hover:border-blue-300 hover:shadow-sm transition-all">
                        <div class="text-sm font-medium text-gray-900">Engine Oil</div>
                        <div class="text-xs text-gray-500">5W-30, 10W-40</div>
                    </button>
                    
                    <button type="button" 
                            @click="applyTemplate('oil_filter')"
                            class="text-left p-3 bg-white rounded-lg border border-gray-200 hover:border-blue-300 hover:shadow-sm transition-all">
                        <div class="text-sm font-medium text-gray-900">Oil Filter</div>
                        <div class="text-xs text-gray-500">Engine filtration</div>
                    </button>
                    
                    <button type="button" 
                            @click="applyTemplate('brake_pad')"
                            class="text-left p-3 bg-white rounded-lg border border-gray-200 hover:border-blue-300 hover:shadow-sm transition-all">
                        <div class="text-sm font-medium text-gray-900">Brake Pads</div>
                        <div class="text-xs text-gray-500">Front/Rear</div>
                    </button>
                    
                    <button type="button" 
                            @click="applyTemplate('spark_plug')"
                            class="text-left p-3 bg-white rounded-lg border border-gray-200 hover:border-blue-300 hover:shadow-sm transition-all">
                        <div class="text-sm font-medium text-gray-900">Spark Plugs</div>
                        <div class="text-xs text-gray-500">Ignition system</div>
                    </button>
                    
                    <button type="button" 
                            @click="applyTemplate('air_filter')"
                            class="text-left p-3 bg-white rounded-lg border border-gray-200 hover:border-blue-300 hover:shadow-sm transition-all">
                        <div class="text-sm font-medium text-gray-900">Air Filter</div>
                        <div class="text-xs text-gray-500">Engine intake</div>
                    </button>
                    
                    <button type="button" 
                            @click="applyTemplate('brake_fluid')"
                            class="text-left p-3 bg-white rounded-lg border border-gray-200 hover:border-blue-300 hover:shadow-sm transition-all">
                        <div class="text-sm font-medium text-gray-900">Brake Fluid</div>
                        <div class="text-xs text-gray-500">DOT 3/4</div>
                    </button>
                    
                    <button type="button" 
                            @click="applyTemplate('coolant')"
                            class="text-left p-3 bg-white rounded-lg border border-gray-200 hover:border-blue-300 hover:shadow-sm transition-all">
                        <div class="text-sm font-medium text-gray-900">Coolant</div>
                        <div class="text-xs text-gray-500">Engine cooling</div>
                    </button>
                    
                    <button type="button" 
                            @click="applyTemplate('battery')"
                            class="text-left p-3 bg-white rounded-lg border border-gray-200 hover:border-blue-300 hover:shadow-sm transition-all">
                        <div class="text-sm font-medium text-gray-900">Car Battery</div>
                        <div class="text-xs text-gray-500">12V Automotive</div>
                    </button>
                </div>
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
                               placeholder="e.g., Mobil 1 Engine Oil 5W-30"
                               required>
                    </div>

                    <div>
                        <label for="code" class="block text-sm font-medium text-gray-700 mb-2">Product Code *</label>
                        <div class="relative">
                            <input type="text" 
                                   id="code" 
                                   name="code" 
                                   x-model="form.code"
                                   class="enterprise-input" 
                                   placeholder="Auto-generated or custom code"
                                   required>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                <button type="button" 
                                        @click="generateCode()"
                                        class="text-gray-400 hover:text-gray-500">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                </button>
                            </div>
                        </div>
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
                        <label for="unit" class="block text-sm font-medium text-gray-700 mb-2">Unit of Measure *</label>
                        <select id="unit" 
                                name="unit" 
                                x-model="form.unit"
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
                        <label for="supplier_id" class="block text-sm font-medium text-gray-700 mb-2">Preferred Supplier</label>
                        <select id="supplier_id" 
                                name="supplier_id" 
                                x-model="form.supplier_id"
                                class="enterprise-input">
                            <option value="">Select Supplier (Optional)</option>
                            @if(isset($suppliers))
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                @endforeach
                            @endif
                        </select>
                        <p class="mt-1 text-sm text-gray-500">Choose the primary supplier for this product</p>
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="description" 
                              name="description" 
                              x-model="form.description"
                              rows="3" 
                              class="enterprise-input" 
                              placeholder="Detailed product description, specifications, and usage instructions..."></textarea>
                </div>
            </div>
        </div>

        <!-- Pricing & Inventory -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Pricing & Inventory</h3>
                <p class="mt-1 text-sm text-gray-600">Set pricing and inventory levels</p>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="cost_price" class="block text-sm font-medium text-gray-700 mb-2">Cost Price (LKR) *</label>
                        <input type="number" 
                               id="cost_price" 
                               name="cost_price" 
                               x-model="form.cost_price"
                               class="enterprise-input" 
                               placeholder="0.00"
                               step="0.01"
                               min="0"
                               required>
                    </div>

                    <div>
                        <label for="selling_price" class="block text-sm font-medium text-gray-700 mb-2">Selling Price (LKR) *</label>
                        <input type="number" 
                               id="selling_price" 
                               name="selling_price" 
                               x-model="form.selling_price"
                               class="enterprise-input" 
                               placeholder="0.00"
                               step="0.01"
                               min="0"
                               required>
                    </div>

                    <div>
                        <label for="current_stock" class="block text-sm font-medium text-gray-700 mb-2">Initial Stock Quantity</label>
                        <input type="number" 
                               id="current_stock" 
                               name="current_stock" 
                               x-model="form.current_stock"
                               class="enterprise-input" 
                               placeholder="0"
                               min="0">
                    </div>

                    <div>
                        <label for="minimum_stock" class="block text-sm font-medium text-gray-700 mb-2">Minimum Stock Level</label>
                        <input type="number" 
                               id="minimum_stock" 
                               name="minimum_stock" 
                               x-model="form.minimum_stock"
                               class="enterprise-input" 
                               placeholder="0"
                               min="0">
                    </div>

                    <div>
                        <label for="maximum_stock" class="block text-sm font-medium text-gray-700 mb-2">Maximum Stock Level</label>
                        <input type="number" 
                               id="maximum_stock" 
                               name="maximum_stock" 
                               x-model="form.maximum_stock"
                               class="enterprise-input" 
                               placeholder="0"
                               min="0">
                    </div>

                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Storage Location</label>
                        <input type="text" 
                               id="location" 
                               name="location" 
                               x-model="form.location"
                               class="enterprise-input" 
                               placeholder="e.g., Shelf A1, Bay 3">
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Identification & Status -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Additional Information</h3>
                <p class="mt-1 text-sm text-gray-600">Barcode and status settings</p>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="barcode" class="block text-sm font-medium text-gray-700 mb-2">Barcode/UPC</label>
                        <input type="text" 
                               id="barcode" 
                               name="barcode" 
                               x-model="form.barcode"
                               class="enterprise-input" 
                               placeholder="Scan or enter barcode">
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="status" 
                                name="status" 
                                x-model="form.status"
                                class="enterprise-input">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end space-x-4 pt-6">
            <a href="{{ route('products.index') }}" 
               class="inline-flex items-center px-6 py-3 border border-gray-300 shadow-sm text-base font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Cancel
            </a>
            <button type="submit" 
                    :disabled="loading"
                    class="enterprise-button inline-flex items-center px-6 py-3 text-base font-medium rounded-lg text-white shadow-sm">
                <span x-show="!loading">Add Product</span>
                <span x-show="loading" class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Adding Product...
                </span>
            </button>
        </div>
    </form>
</div>

<script>
function productForm() {
    return {
        loading: false,
        showTemplates: false,
        form: {
            name: '',
            code: '',
            category: '',
            description: '',
            unit: '',
            cost_price: 0,
            selling_price: 0,
            minimum_stock: 0,
            maximum_stock: 0,
            current_stock: 0,
            barcode: '',
            location: '',
            status: 'active',
            supplier_id: ''
        },

        productTemplates: {
            engine_oil: {
                name: 'Engine Oil 5W-30',
                category: 'lubricants',
                unit: 'liter',
                description: 'High-quality synthetic engine oil for modern vehicles',
                minimum_stock: 10,
                maximum_stock: 50
            },
            oil_filter: {
                name: 'Oil Filter - Standard',
                category: 'filters',
                unit: 'piece',
                description: 'Standard oil filter for most passenger vehicles',
                minimum_stock: 15,
                maximum_stock: 100
            },
            brake_pad: {
                name: 'Brake Pads - Front Set',
                category: 'brake_parts',
                unit: 'set',
                description: 'Premium brake pads for front wheels',
                minimum_stock: 5,
                maximum_stock: 25
            },
            spark_plug: {
                name: 'Spark Plugs - Standard',
                category: 'electrical',
                unit: 'piece',
                description: 'Standard spark plugs for gasoline engines',
                minimum_stock: 20,
                maximum_stock: 100
            },
            air_filter: {
                name: 'Air Filter - Engine',
                category: 'filters',
                unit: 'piece',
                description: 'Engine air filter for improved air flow',
                minimum_stock: 10,
                maximum_stock: 50
            },
            brake_fluid: {
                name: 'Brake Fluid DOT 4',
                category: 'chemicals',
                unit: 'bottle',
                description: 'High-performance brake fluid DOT 4 specification',
                minimum_stock: 12,
                maximum_stock: 36
            },
            coolant: {
                name: 'Engine Coolant/Antifreeze',
                category: 'chemicals',
                unit: 'liter',
                description: 'Universal coolant for engine cooling system',
                minimum_stock: 8,
                maximum_stock: 40
            },
            battery: {
                name: '12V Car Battery',
                category: 'batteries',
                unit: 'piece',
                description: '12V automotive battery for most passenger cars',
                minimum_stock: 5,
                maximum_stock: 20
            }
        },

        applyTemplate(templateKey) {
            const template = this.productTemplates[templateKey];
            if (template) {
                // Apply template data to form
                Object.keys(template).forEach(key => {
                    this.form[key] = template[key];
                });
                
                // Auto-generate code based on category
                this.generateCode();
                
                // Hide templates panel
                this.showTemplates = false;
                
                // Focus on name field for customization
                setTimeout(() => {
                    document.getElementById('name').focus();
                    document.getElementById('name').select();
                }, 100);
            }
        },

        generateCode() {
            // Generate a simple product code
            const prefix = this.form.category ? this.form.category.substring(0, 3).toUpperCase() : 'PRD';
            const timestamp = Date.now().toString().slice(-6);
            this.form.code = `${prefix}-${timestamp}`;
        },

        async submitForm() {
            this.loading = true;
            
            try {
                // Create a FormData object for normal form submission
                const formData = new FormData();
                
                // Add all form fields
                Object.keys(this.form).forEach(key => {
                    if (this.form[key] !== null && this.form[key] !== '') {
                        formData.append(key, this.form[key]);
                    }
                });
                
                // Add CSRF token
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
                
                const response = await fetch('{{ route("products.store") }}', {
                    method: 'POST',
                    body: formData
                });

                if (response.ok) {
                    // Redirect to products list
                    window.location.href = '/products';
                } else {
                    const error = await response.text();
                    console.error('Error response:', error);
                    alert('Error: Failed to add product. Please check all required fields.');
                }
            } catch (error) {
                console.error('Network error:', error);
                alert('Network error. Please try again.');
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endsection