@extends('layouts.app')

@section('content')
<div id="pos-app" class="min-h-screen bg-gray-100" x-data="posSystem()">
    <!-- POS Header -->
    <div class="bg-white shadow-sm border-b sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-3">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white">
                            <i class="fas fa-cash-register text-sm"></i>
                        </div>
                        <div class="ml-3">
                            <h1 class="text-xl font-semibold text-gray-900">
                                Point of Sale
                            </h1>
                            <div class="text-sm text-gray-600">
                                {{ Auth::user()->name }} • Started: {{ $activeShift->started_at->format('H:i') }}
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <!-- Daily Summary -->
                    <div class="bg-green-600 text-white px-4 py-2 rounded-lg shadow-sm">
                        <div class="text-xs opacity-90">Today's Sales</div>
                        <div class="font-semibold text-lg" x-text="'LKR ' + dailySummary.net_sales.toFixed(2)"></div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex space-x-3">
                        <button @click="showHeldSales = true" 
                                class="relative bg-amber-500 hover:bg-amber-600 text-white px-5 py-2.5 rounded-lg transition-colors shadow-sm font-medium">
                            <i class="fas fa-pause mr-2"></i>
                            Held Sales
                            <span x-show="heldSales.length > 0" 
                                  class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-semibold" 
                                  x-text="heldSales.length"></span>
                        </button>
                        
                        <button @click="endShift()" 
                                class="bg-red-500 hover:bg-red-600 text-white px-5 py-2.5 rounded-lg transition-colors shadow-sm font-medium">
                            <i class="fas fa-sign-out-alt mr-2"></i>
                            End Shift
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="flex flex-col lg:flex-row min-h-screen">
        <!-- Left Panel - Product Search & Popular Items -->
        <div class="flex-1 lg:w-2/3 p-6 space-y-6">
            <!-- Product Search Section -->
            <div class="bg-white rounded-lg border border-gray-300 shadow-sm">
                <div class="p-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Product Search</h2>
                </div>
                <div class="p-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                        <!-- Barcode Scanner Input -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">
                                <i class="fas fa-barcode mr-2 text-blue-600"></i>Barcode Scanner
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       x-model="barcodeInput"
                                       @keyup.enter="searchByBarcode()"
                                       @input="handleBarcodeInput()"
                                       placeholder="Scan or enter barcode..."
                                       class="w-full px-4 py-2.5 pl-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                <i class="fas fa-barcode absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                            </div>
                        </div>
                        
                        <!-- Product Search -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">
                                <i class="fas fa-search mr-2 text-green-600"></i>Search Products
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       x-model="searchQuery"
                                       @input="searchProducts()"
                                       placeholder="Search by name or code..."
                                       class="w-full px-4 py-2.5 pl-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors">
                                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Search Results -->
                    <div x-show="searchResults.length > 0" class="mt-5">
                        <h3 class="text-sm font-medium text-gray-700 mb-4">Search Results</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 max-h-64 overflow-y-auto">
                            <template x-for="product in searchResults" :key="product.id">
                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 cursor-pointer hover:bg-blue-50 hover:border-blue-500 hover:shadow-md transition-all duration-200"
                                     @click="addToCart(product)">
                                    <div class="font-medium text-sm text-gray-900 mb-2 truncate" x-text="product.name"></div>
                                    <div class="text-xs text-gray-500 mb-3" x-text="product.code || product.barcode"></div>
                                    <div class="flex justify-between items-center">
                                        <div class="text-sm font-semibold text-green-600" x-text="'LKR ' + parseFloat(product.selling_price).toFixed(2)"></div>
                                        <div class="text-xs text-gray-500" x-text="product.current_stock + ' in stock'"></div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Popular Products -->
            <div class="bg-white rounded-lg border border-gray-300 shadow-sm">
                <div class="p-5 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Popular Products</h2>
                </div>
                <div class="p-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        @foreach($popularProducts as $product)
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 cursor-pointer hover:bg-blue-50 hover:border-blue-500 hover:shadow-md transition-all duration-200"
                             @click="addToCart({{ $product->toJson() }})">
                            <div class="font-medium text-sm text-gray-900 mb-2 truncate">{{ $product->name }}</div>
                            <div class="text-xs text-gray-500 mb-3">{{ $product->barcode }}</div>
                            <div class="flex justify-between items-center">
                                <div class="text-sm font-semibold text-green-600">LKR {{ number_format($product->selling_price, 2) }}</div>
                                <div class="text-xs text-gray-500">{{ $product->current_stock }} in stock</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Panel - Shopping Cart & Checkout -->
        <div class="w-full lg:w-1/3 lg:max-w-md bg-white border-l border-gray-300 flex flex-col h-screen lg:h-auto">
            <!-- Customer Selection -->
            <div class="p-5 border-b border-gray-200 bg-gray-50 flex-shrink-0">
                <label class="block text-sm font-medium text-gray-700 mb-3">
                    <i class="fas fa-user mr-2 text-gray-600"></i>Customer
                </label>
                <select x-model="selectedCustomer" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    <option value="">Walk-in Customer</option>
                    <!-- Add customer options dynamically -->
                </select>
            </div>

            <!-- Shopping Cart -->
            <div class="flex-1 overflow-y-auto min-h-0">
                <div class="p-5">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-shopping-cart mr-2 text-blue-600"></i>Shopping Cart
                        </h3>
                        <span class="bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full font-medium" x-text="cartItems.length + ' items'"></span>
                    </div>
                    
                    <!-- Empty Cart State -->
                    <div x-show="cartItems.length === 0" class="text-center text-gray-500 py-12">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-shopping-cart text-2xl text-gray-400"></i>
                        </div>
                        <p class="font-medium text-gray-600 mb-1">Your cart is empty</p>
                        <p class="text-sm text-gray-500">Scan or search for products to get started</p>
                    </div>

                    <!-- Cart Items -->
                    <div class="space-y-4 pb-5" x-show="cartItems.length > 0">
                        <template x-for="(item, index) in cartItems" :key="index">
                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 hover:bg-gray-100 transition-colors">
                                <div class="flex justify-between items-start mb-4">
                                    <div class="flex-1 min-w-0">
                                        <div class="font-medium text-sm text-gray-900 truncate" x-text="item.name"></div>
                                        <div class="text-xs text-gray-500 mb-2" x-text="item.code || item.barcode"></div>
                                        <div class="text-sm font-medium text-green-600" x-text="'LKR ' + parseFloat(item.selling_price).toFixed(2) + ' each'"></div>
                                    </div>
                                    <button @click="removeFromCart(index)" 
                                            class="text-red-500 hover:text-red-700 hover:bg-red-50 p-2 rounded transition-colors ml-3 flex-shrink-0">
                                        <i class="fas fa-times text-sm"></i>
                                    </button>
                                </div>
                                
                                <!-- Quantity Controls -->
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center bg-white rounded-lg border border-gray-300">
                                        <button @click="item.quantity > 1 ? item.quantity-- : removeFromCart(index); updateCartTotals()"
                                                class="px-3 py-2 text-gray-600 hover:text-gray-800 hover:bg-gray-50 rounded-l-lg transition-colors">
                                            <i class="fas fa-minus text-xs"></i>
                                        </button>
                                        <input type="number" 
                                               x-model="item.quantity"
                                               @change="updateCartTotals()"
                                               min="1"
                                               class="w-14 px-2 py-2 text-center border-0 focus:ring-0 text-sm font-medium">
                                        <button @click="item.quantity++; updateCartTotals()"
                                                class="px-3 py-2 text-gray-600 hover:text-gray-800 hover:bg-gray-50 rounded-r-lg transition-colors">
                                            <i class="fas fa-plus text-xs"></i>
                                        </button>
                                    </div>
                                    <div class="font-semibold text-gray-900 text-base" x-text="'LKR ' + (parseFloat(item.selling_price) * item.quantity).toFixed(2)"></div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Checkout Section -->
            <div class="border-t border-gray-200 flex-shrink-0">
                <!-- Discount Section -->
                <div class="p-5 border-b border-gray-200 bg-white">
                    <label class="block text-sm font-medium text-gray-700 mb-3">
                        <i class="fas fa-tag mr-2 text-purple-600"></i>Discount Code
                    </label>
                    <div class="flex space-x-3">
                        <div class="relative flex-1">
                            <input type="text" 
                                   x-model="discountCode"
                                   placeholder="Enter discount code..."
                                   class="w-full px-3 py-2.5 pl-9 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-sm">
                            <i class="fas fa-tag absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                        </div>
                        <button @click="applyDiscount()" 
                                class="bg-purple-600 text-white px-5 py-2.5 rounded-lg hover:bg-purple-700 transition-colors font-medium text-sm shadow-sm">
                            <i class="fas fa-check mr-1"></i>Apply
                        </button>
                    </div>
                </div>

                <!-- Order Totals -->
                <div class="p-5 bg-gray-50 border-b border-gray-200">
                    <div class="space-y-3 mb-0">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal:</span>
                            <span class="font-medium text-gray-900" x-text="'LKR ' + subtotal.toFixed(2)"></span>
                        </div>
                        <div x-show="discountAmount > 0" class="flex justify-between text-sm text-green-600">
                            <span>Discount:</span>
                            <span class="font-medium" x-text="'-LKR ' + discountAmount.toFixed(2)"></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Tax:</span>
                            <span class="font-medium text-gray-900" x-text="'LKR ' + taxAmount.toFixed(2)"></span>
                        </div>
                        <div class="flex justify-between text-lg font-bold border-t border-gray-300 pt-3 mt-4">
                            <span class="text-gray-900">Total:</span>
                            <span class="text-gray-900" x-text="'LKR ' + totalAmount.toFixed(2)"></span>
                        </div>
                    </div>
                </div>

                <!-- Payment Section -->
                <div class="p-5 bg-white">
                    <!-- Payment Method -->
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            <i class="fas fa-credit-card mr-2 text-blue-600"></i>Payment Method
                        </label>
                        <select x-model="paymentMethod" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                            <option value="cash">Cash</option>
                            <option value="card">Card</option>
                            <option value="mobile_money">Mobile Money</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="mixed">Mixed Payment</option>
                        </select>
                    </div>

                    <!-- Payment Amount -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            <i class="fas fa-dollar-sign mr-2 text-green-600"></i>Amount Paid
                        </label>
                        <input type="number" 
                               x-model="paidAmount"
                               step="0.01"
                               min="0"
                               :min="totalAmount"
                               placeholder="0.00"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 text-sm">
                        <div x-show="paidAmount >= totalAmount" class="text-sm text-green-600 mt-3 font-medium bg-green-50 px-3 py-2 rounded-lg">
                            <i class="fas fa-coins mr-1"></i>Change: LKR <span x-text="(paidAmount - totalAmount).toFixed(2)"></span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="space-y-4">
                        <button @click="processSale()" 
                                :disabled="cartItems.length === 0 || paidAmount < totalAmount"
                                class="w-full bg-green-600 text-white py-3.5 rounded-lg hover:bg-green-700 disabled:bg-gray-400 disabled:cursor-not-allowed font-semibold transition-colors duration-200 shadow-sm text-base">
                            <i class="fas fa-check-circle mr-2"></i>
                            Complete Sale
                        </button>
                        
                        <div class="grid grid-cols-2 gap-3">
                            <button @click="holdSale()" 
                                    :disabled="cartItems.length === 0"
                                    class="bg-amber-500 text-white py-2.5 px-3 rounded-lg hover:bg-amber-600 disabled:bg-gray-400 disabled:cursor-not-allowed font-medium transition-colors duration-200 text-sm shadow-sm">
                                <i class="fas fa-pause mr-1"></i>
                                Hold
                            </button>
                            
                            <button @click="clearCart()" 
                                    :disabled="cartItems.length === 0"
                                    class="bg-red-500 text-white py-2.5 px-3 rounded-lg hover:bg-red-600 disabled:bg-gray-400 disabled:cursor-not-allowed font-medium transition-colors duration-200 text-sm shadow-sm">
                                <i class="fas fa-trash-alt mr-1"></i>
                                Clear
                            </button>
                        </div>
                        
                        <button @click="printReceipt()" 
                                :disabled="!lastSaleId"
                                class="w-full bg-blue-600 text-white py-2.5 rounded-lg hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed font-medium transition-colors duration-200 text-sm shadow-sm">
                            <i class="fas fa-print mr-2"></i>
                            Print Last Receipt
                        </button>
                    </div>
                    </div> <!-- Close Payment Section -->
                </div>
            </div>
        </div>
    </div>

    <!-- Held Sales Modal -->
    <div x-show="showHeldSales" x-cloak 
         class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50"
         @click="showHeldSales = false">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white"
             @click.stop>
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold">Held Sales</h3>
                <button @click="showHeldSales = false" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="max-h-96 overflow-y-auto">
                <div x-show="heldSales.length === 0" class="text-center text-gray-500 py-8">
                    No held sales
                </div>
                
                <template x-for="sale in heldSales" :key="sale.id">
                    <div class="border rounded-lg p-4 mb-3 hover:bg-gray-50">
                        <div class="flex justify-between items-start">
                            <div>
                                <div class="font-medium" x-text="'Sale #' + sale.sale_number"></div>
                                <div class="text-sm text-gray-500" x-text="sale.created_at"></div>
                                <div class="text-sm text-gray-600" x-text="sale.items.length + ' items - LKR ' + parseFloat(sale.total_amount).toFixed(2)"></div>
                            </div>
                            <div class="flex space-x-2">
                                <button @click="resumeHeldSale(sale)" 
                                        class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                                    Resume
                                </button>
                                <button @click="deleteHeldSale(sale.id)" 
                                        class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- Receipt Modal -->
    <div x-show="showReceipt" x-cloak 
         class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50"
         @click="showReceipt = false">
        <div class="relative top-10 mx-auto p-5 border w-11/12 max-w-2xl shadow-lg rounded-md bg-white"
             @click.stop>
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold">Receipt</h3>
                <div class="flex space-x-2">
                    <button @click="printReceipt()" class="bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700">
                        <i class="fas fa-print mr-2"></i>Print
                    </button>
                    <button @click="showReceipt = false" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            
            <div id="receipt-content" class="receipt-print" x-html="receiptHtml">
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for POS System -->
<script>
function posSystem() {
    return {
        // Data
        cartItems: [],
        searchQuery: '',
        barcodeInput: '',
        searchResults: [],
        selectedCustomer: '',
        paymentMethod: 'cash',
        paidAmount: 0,
        discountCode: '',
        discountAmount: 0,
        taxAmount: 0,
        heldSales: [],
        showHeldSales: false,
        showReceipt: false,
        receiptHtml: '',
        dailySummary: {
            net_sales: 0,
            transaction_count: 0
        },

        // Computed
        get subtotal() {
            return this.cartItems.reduce((total, item) => {
                return total + (parseFloat(item.selling_price) * item.quantity);
            }, 0);
        },

        get totalAmount() {
            return this.subtotal + this.taxAmount - this.discountAmount;
        },

        // Methods
        init() {
            this.loadHeldSales();
            this.loadDailySummary();
            
            // Auto-focus barcode input
            this.$nextTick(() => {
                this.$refs.barcodeInput?.focus();
            });
        },

        searchProducts() {
            if (this.searchQuery.length < 2) {
                this.searchResults = [];
                return;
            }

            fetch(`/pos/search-products?q=${encodeURIComponent(this.searchQuery)}`)
                .then(response => response.json())
                .then(data => {
                    this.searchResults = data;
                })
                .catch(error => {
                    console.error('Search error:', error);
                    this.showNotification('Search failed', 'error');
                });
        },

        handleBarcodeInput() {
            // Auto-search when barcode is scanned (usually ends with enter)
            if (this.barcodeInput.length >= 8) {
                clearTimeout(this.barcodeTimeout);
                this.barcodeTimeout = setTimeout(() => {
                    this.searchByBarcode();
                }, 500);
            }
        },

        searchByBarcode() {
            if (!this.barcodeInput) return;

            fetch(`/pos/product-by-barcode?barcode=${encodeURIComponent(this.barcodeInput)}`)
                .then(response => response.json())
                .then(product => {
                    this.addToCart(product);
                    this.barcodeInput = '';
                })
                .catch(error => {
                    this.showNotification('Product not found', 'error');
                    this.barcodeInput = '';
                });
        },

        addToCart(product) {
            const existingIndex = this.cartItems.findIndex(item => item.id === product.id);
            
            if (existingIndex >= 0) {
                const currentQty = this.cartItems[existingIndex].quantity;
                if (currentQty < product.current_stock) {
                    this.cartItems[existingIndex].quantity++;
                } else {
                    this.showNotification('Not enough stock', 'warning');
                }
            } else {
                if (product.current_stock > 0) {
                    this.cartItems.push({
                        ...product,
                        quantity: 1
                    });
                } else {
                    this.showNotification('Product out of stock', 'warning');
                }
            }
            
            this.updatePaidAmount();
        },

        removeFromCart(index) {
            this.cartItems.splice(index, 1);
            this.updatePaidAmount();
        },

        updateQuantity(index, newQuantity) {
            if (newQuantity < 1) {
                this.removeFromCart(index);
                return;
            }
            
            const item = this.cartItems[index];
            if (newQuantity <= item.current_stock) {
                this.cartItems[index].quantity = newQuantity;
            } else {
                this.showNotification('Not enough stock', 'warning');
            }
            
            this.updatePaidAmount();
        },

        updatePaidAmount() {
            // Auto-set paid amount to total for card payments
            if (this.paymentMethod === 'card') {
                this.paidAmount = this.totalAmount;
            }
        },

        clearCart() {
            this.cartItems = [];
            this.discountCode = '';
            this.discountAmount = 0;
            this.paidAmount = 0;
        },

        applyDiscount() {
            if (!this.discountCode) return;

            const data = {
                code: this.discountCode,
                total_amount: this.subtotal
            };

            fetch('/pos/apply-discount', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.discountAmount = data.discount.amount;
                    this.showNotification(`Discount applied: ${data.discount.name}`, 'success');
                } else {
                    this.showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                this.showNotification('Failed to apply discount', 'error');
            });
        },

        processSale() {
            if (this.cartItems.length === 0 || this.paidAmount < this.totalAmount) {
                return;
            }

            const saleData = {
                items: this.cartItems.map(item => ({
                    product_id: item.id,
                    quantity: item.quantity,
                    unit_price: item.selling_price
                })),
                customer_id: this.selectedCustomer || null,
                payment_method: this.paymentMethod,
                paid_amount: this.paidAmount,
                discount_code: this.discountCode
            };

            fetch('/pos/sales', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(saleData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.showNotification('Sale completed successfully', 'success');
                    this.generateReceiptHtml(data.sale);
                    this.showReceipt = true;
                    this.clearCart();
                    this.loadDailySummary();
                } else {
                    this.showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                this.showNotification('Sale failed', 'error');
            });
        },

        holdSale() {
            if (this.cartItems.length === 0) return;

            const saleData = {
                items: this.cartItems.map(item => ({
                    product_id: item.id,
                    quantity: item.quantity,
                    unit_price: item.selling_price
                })),
                customer_id: this.selectedCustomer || null
            };

            fetch('/pos/hold-sale', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(saleData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.showNotification('Sale held successfully', 'success');
                    this.clearCart();
                    this.loadHeldSales();
                } else {
                    this.showNotification(data.message, 'error');
                }
            });
        },

        loadHeldSales() {
            fetch('/pos/held-sales')
                .then(response => response.json())
                .then(data => {
                    this.heldSales = data;
                });
        },

        resumeHeldSale(sale) {
            this.cartItems = sale.items.map(item => ({
                ...item.product,
                quantity: item.quantity
            }));
            this.selectedCustomer = sale.customer_id || '';
            this.showHeldSales = false;
            
            // Delete the held sale
            this.deleteHeldSale(sale.id);
        },

        deleteHeldSale(saleId) {
            fetch(`/pos/held-sales/${saleId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(() => {
                this.loadHeldSales();
            });
        },

        loadDailySummary() {
            fetch('/pos/daily-summary')
                .then(response => response.json())
                .then(data => {
                    this.dailySummary = data;
                });
        },

        generateReceiptHtml(sale) {
            // Simple receipt HTML generation with actual values
            this.receiptHtml = `
                <div class="receipt" style="font-family: 'Courier New', monospace; width: 80mm; margin: 0 auto; font-size: 12px; line-height: 1.4; padding: 5mm; box-sizing: border-box;">
                    <div style="text-align: center; margin-bottom: 16px;">
                        <h3 style="font-weight: bold; margin: 0;">{{ config('app.name') }}</h3>
                        <p style="font-size: 14px; margin: 4px 0;">Receipt #${sale.sale_number}</p>
                        <p style="font-size: 10px; margin: 4px 0; color: #666;">${new Date(sale.sale_date).toLocaleString()}</p>
                    </div>

                    <div style="border-top: 1px dashed #000; border-bottom: 1px dashed #000; padding: 8px 0; margin-bottom: 16px;">
                        ${sale.items.map(item => `
                            <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 4px;">
                                <span>${item.product_name} x${item.quantity}</span>
                                <span>LKR ${parseFloat(item.total_price).toFixed(2)}</span>
                            </div>
                        `).join('')}
                    </div>

                    <div style="text-align: right;">
                        <div style="margin-bottom: 4px;">Subtotal: LKR ${parseFloat(sale.subtotal).toFixed(2)}</div>
                        ${sale.discount_amount > 0 ? `<div style="margin-bottom: 4px;">Discount: -LKR ${parseFloat(sale.discount_amount).toFixed(2)}</div>` : ''}
                        ${sale.tax_amount > 0 ? `<div style="margin-bottom: 4px;">Tax: LKR ${parseFloat(sale.tax_amount).toFixed(2)}</div>` : ''}
                        <div style="border-top: 1px solid #000; padding-top: 4px; font-weight: bold; margin: 8px 0;">Total: LKR ${parseFloat(sale.total_amount).toFixed(2)}</div>
                        <div style="margin-bottom: 4px;">Paid (${sale.payment_method}): LKR ${parseFloat(sale.paid_amount).toFixed(2)}</div>
                        ${sale.change_amount > 0 ? `<div style="margin-bottom: 4px;">Change: LKR ${parseFloat(sale.change_amount).toFixed(2)}</div>` : ''}
                    </div>

                    <div style="text-align: center; margin-top: 16px; padding-top: 8px; border-top: 1px dashed #000; font-size: 10px; color: #666;">
                        <div>Thank you for your business!</div>
                        <div>Printed: ${new Date().toLocaleString()}</div>
                    </div>
                </div>
            `;
        },

        printReceipt() {
            if (!this.receiptHtml) {
                // Try to fetch the last sale if no receipt is available
                this.fetchLastSaleForReceipt();
                return;
            }

            this.printReceiptContent();
        },

        fetchLastSaleForReceipt() {
            fetch('/pos/sales/last-receipt', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.sale) {
                    this.generateReceiptHtml(data.sale);
                    this.printReceiptContent();
                } else {
                    this.showNotification('No recent sales found to print', 'error');
                }
            })
            .catch(error => {
                this.showNotification('Failed to load last receipt', 'error');
            });
        },

        printReceiptContent() {
            // Create a new window for printing
            const printWindow = window.open('', '_blank', 'width=400,height=600');
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Receipt</title>
                    <style>
                        body { margin: 0; padding: 10px; }
                        @media print {
                            body { margin: 0; }
                        }
                    </style>
                </head>
                <body>
                    ${this.receiptHtml}
                </body>
                </html>
            `);
            printWindow.document.close();

            // Wait for content to load then print
            printWindow.onload = function() {
                printWindow.print();
                printWindow.close();
            };
        },

        endShift() {
            if (confirm('Are you sure you want to end your shift?')) {
                window.location.href = '/pos/shift/end';
            }
        },

        showNotification(message, type = 'info') {
            // Simple notification system - can be enhanced with a proper notification library
            const colors = {
                success: 'bg-green-500',
                error: 'bg-red-500',
                warning: 'bg-yellow-500',
                info: 'bg-blue-500'
            };
            
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 ${colors[type]} text-white px-4 py-2 rounded shadow-lg z-50`;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }
    }
}
</script>

<style>
[x-cloak] { display: none !important; }

.receipt {
    font-family: 'Courier New', monospace;
    width: 300px;
    margin: 0 auto;
}

.receipt-print {
    @media print {
        width: 80mm;
        font-size: 12px;
    }

    /* Modern POS Enhancements */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Smooth animations */
    .group:hover .group-hover\:scale-110 {
        transform: scale(1.1);
    }

    /* Clean scrollbar */
    .overflow-y-auto::-webkit-scrollbar {
        width: 6px;
    }

    .overflow-y-auto::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 3px;
    }

    .overflow-y-auto::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }

    .overflow-y-auto::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
}
</style>
@endsection