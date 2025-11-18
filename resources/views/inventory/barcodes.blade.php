@extends('layouts.enterprise')

@section('header')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Barcode Generator</h1>
        <p class="mt-2 text-sm text-gray-600">Generate and print barcodes for your products</p>
    </div>
    <div class="flex space-x-3">
        <button id="printBarcodes" x-show="selectedProducts.length > 0" 
                @click="printBarcodes()"
                class="enterprise-btn-success">
            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            Print Barcodes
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
<div x-data="barcodeGenerator()">
    <!-- Configuration Panel -->
    <div class="enterprise-card mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Barcode Configuration</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Barcode Format</label>
                    <select x-model="config.format" @change="updatePreview()" class="enterprise-select">
                        <option value="CODE128">CODE128 (Recommended)</option>
                        <option value="EAN13">EAN-13</option>
                        <option value="UPC">UPC-A</option>
                        <option value="CODE39">CODE39</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Label Size</label>
                    <select x-model="config.labelSize" @change="updatePreview()" class="enterprise-select">
                        <option value="small">Small (2" x 1")</option>
                        <option value="medium">Medium (3" x 1.5")</option>
                        <option value="large">Large (4" x 2")</option>
                        <option value="custom">Custom Size</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Labels per Row</label>
                    <select x-model="config.labelsPerRow" @change="updatePreview()" class="enterprise-select">
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Include Price</label>
                    <select x-model="config.includePrice" @change="updatePreview()" class="enterprise-select">
                        <option value="none">No Price</option>
                        <option value="sale">Sale Price</option>
                        <option value="cost">Cost Price</option>
                        <option value="both">Both Prices</option>
                    </select>
                </div>
                
                <div x-show="config.labelSize === 'custom'" class="md:col-span-2">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Width (inches)</label>
                            <input type="number" step="0.1" min="1" max="8" 
                                   x-model="config.customWidth" 
                                   @input="updatePreview()"
                                   class="enterprise-input">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Height (inches)</label>
                            <input type="number" step="0.1" min="0.5" max="6" 
                                   x-model="config.customHeight" 
                                   @input="updatePreview()"
                                   class="enterprise-input">
                        </div>
                    </div>
                </div>
                
                <div>
                    <label class="flex items-center mt-6">
                        <input type="checkbox" x-model="config.showProductName" @change="updatePreview()" class="enterprise-checkbox mr-2">
                        <span class="text-sm text-gray-700">Show Product Name</span>
                    </label>
                </div>
                
                <div>
                    <label class="flex items-center mt-6">
                        <input type="checkbox" x-model="config.showProductCode" @change="updatePreview()" class="enterprise-checkbox mr-2">
                        <span class="text-sm text-gray-700">Show Product Code</span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Selection -->
    <div class="enterprise-card mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Select Products</h3>
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <input type="text" 
                               x-model="searchTerm" 
                               @input="filterProducts()"
                               placeholder="Search products..." 
                               class="enterprise-input pl-10 pr-4 py-2 w-64">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>
                    <label class="flex items-center">
                        <input type="checkbox" @change="toggleSelectAll()" class="enterprise-checkbox mr-2">
                        <span class="text-sm text-gray-600">Select All</span>
                    </label>
                </div>
            </div>
        </div>
        
        <div class="overflow-x-auto max-h-96 overflow-y-auto">
            <table class="enterprise-table">
                <thead class="enterprise-table-header sticky top-0">
                    <tr>
                        <th class="w-12">
                            <span class="sr-only">Select</span>
                        </th>
                        <th>Product</th>
                        <th>Code</th>
                        <th>Current Stock</th>
                        <th>Sale Price</th>
                        <th>Quantity to Print</th>
                        <th>Preview</th>
                    </tr>
                </thead>
                <tbody class="enterprise-table-body">
                    <template x-for="product in filteredProducts" :key="product.id">
                        <tr class="enterprise-table-row">
                            <td class="enterprise-table-cell">
                                <input type="checkbox" 
                                       x-model="selectedProducts"
                                       :value="product.id"
                                       @change="updateQuantities(product)"
                                       class="enterprise-checkbox">
                            </td>
                            <td class="enterprise-table-cell">
                                <div>
                                    <p class="text-sm font-medium text-gray-900" x-text="product.name"></p>
                                    <p class="text-sm text-gray-500" x-text="product.category"></p>
                                </div>
                            </td>
                            <td class="enterprise-table-cell">
                                <span class="text-sm font-mono text-gray-900" x-text="product.code"></span>
                            </td>
                            <td class="enterprise-table-cell">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                      :class="product.current_stock <= product.minimum_stock ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'"
                                      x-text="product.current_stock">
                                </span>
                            </td>
                            <td class="enterprise-table-cell">
                                <span class="text-sm text-gray-900" x-text="'$' + parseFloat(product.sale_price).toFixed(2)"></span>
                            </td>
                            <td class="enterprise-table-cell">
                                <input type="number" 
                                       min="1" 
                                       max="100"
                                       x-model="printQuantities[product.id]"
                                       :disabled="!selectedProducts.includes(product.id.toString())"
                                       class="w-20 px-2 py-1 text-sm border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 disabled:opacity-50">
                            </td>
                            <td class="enterprise-table-cell">
                                <button @click="showPreview(product)" 
                                        class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    Preview
                                </button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
            
            <div x-show="filteredProducts.length === 0" class="text-center py-8">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-4.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 009.586 13H7" />
                </svg>
                <p class="mt-4 text-sm text-gray-500">No products found matching your search.</p>
            </div>
        </div>
    </div>

    <!-- Summary and Actions -->
    <div class="enterprise-card">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Print Summary</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="text-center">
                    <div class="text-3xl font-bold text-blue-600" x-text="selectedProducts.length"></div>
                    <div class="text-sm text-gray-500">Products Selected</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-green-600" x-text="totalLabels"></div>
                    <div class="text-sm text-gray-500">Total Labels</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-purple-600" x-text="estimatedPages"></div>
                    <div class="text-sm text-gray-500">Estimated Pages</div>
                </div>
            </div>
            
            <div x-show="selectedProducts.length > 0" class="flex justify-center space-x-4">
                <button @click="generatePreview()" class="enterprise-btn-secondary">
                    <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    Preview All
                </button>
                <button @click="printBarcodes()" class="enterprise-btn-primary">
                    <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Generate & Print Barcodes
                </button>
            </div>
        </div>
    </div>

    <!-- Preview Modal -->
    <div x-show="showPreviewModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75" @click="showPreviewModal = false"></div>
            </div>

            <!-- Modal panel -->
            <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Barcode Preview</h3>
                    <button @click="showPreviewModal = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                
                <div id="barcodePreview" class="border rounded-lg p-4 bg-gray-50 text-center">
                    <!-- Barcode will be generated here -->
                </div>
                
                <div class="mt-4 flex justify-end space-x-3">
                    <button @click="showPreviewModal = false" class="enterprise-btn-secondary">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include JsBarcode library -->
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

<script>
function barcodeGenerator() {
    return {
        searchTerm: '',
        selectedProducts: [],
        printQuantities: {},
        showPreviewModal: false,
        config: {
            format: 'CODE128',
            labelSize: 'medium',
            labelsPerRow: 2,
            includePrice: 'sale',
            showProductName: true,
            showProductCode: true,
            customWidth: 3,
            customHeight: 1.5
        },
        products: @json($products),
        filteredProducts: @json($products),
        
        get totalLabels() {
            return this.selectedProducts.reduce((sum, productId) => {
                return sum + (parseInt(this.printQuantities[productId]) || 1);
            }, 0);
        },
        
        get estimatedPages() {
            const labelsPerPage = this.config.labelsPerRow * 10; // Assuming 10 rows per page
            return Math.ceil(this.totalLabels / labelsPerPage);
        },
        
        filterProducts() {
            if (!this.searchTerm) {
                this.filteredProducts = this.products;
                return;
            }
            
            const term = this.searchTerm.toLowerCase();
            this.filteredProducts = this.products.filter(product => 
                product.name.toLowerCase().includes(term) ||
                product.code.toLowerCase().includes(term) ||
                (product.category && product.category.toLowerCase().includes(term))
            );
        },
        
        toggleSelectAll() {
            if (this.selectedProducts.length === this.filteredProducts.length) {
                this.selectedProducts = [];
                this.printQuantities = {};
            } else {
                this.selectedProducts = this.filteredProducts.map(p => p.id.toString());
                this.filteredProducts.forEach(product => {
                    if (!this.printQuantities[product.id]) {
                        this.printQuantities[product.id] = 1;
                    }
                });
            }
        },
        
        updateQuantities(product) {
            if (!this.printQuantities[product.id]) {
                this.printQuantities[product.id] = 1;
            }
        },
        
        showPreview(product) {
            this.showPreviewModal = true;
            this.$nextTick(() => {
                this.generateSingleBarcode(product, 'barcodePreview');
            });
        },
        
        generateSingleBarcode(product, containerId) {
            const container = document.getElementById(containerId);
            container.innerHTML = '';
            
            // Create label container
            const label = document.createElement('div');
            label.className = 'inline-block border p-3 bg-white text-center';
            label.style.width = this.getLabelWidth();
            label.style.height = this.getLabelHeight();
            
            // Product name
            if (this.config.showProductName) {
                const nameDiv = document.createElement('div');
                nameDiv.className = 'text-xs font-medium mb-1 truncate';
                nameDiv.textContent = product.name;
                label.appendChild(nameDiv);
            }
            
            // Barcode
            const barcodeCanvas = document.createElement('canvas');
            label.appendChild(barcodeCanvas);
            
            try {
                JsBarcode(barcodeCanvas, product.code, {
                    format: this.config.format,
                    width: 2,
                    height: 40,
                    displayValue: this.config.showProductCode
                });
            } catch (e) {
                console.error('Error generating barcode:', e);
                const errorDiv = document.createElement('div');
                errorDiv.className = 'text-red-500 text-xs';
                errorDiv.textContent = 'Invalid barcode format';
                label.appendChild(errorDiv);
            }
            
            // Price information
            if (this.config.includePrice !== 'none') {
                const priceDiv = document.createElement('div');
                priceDiv.className = 'text-xs mt-1';
                
                if (this.config.includePrice === 'sale') {
                    priceDiv.textContent = '$' + parseFloat(product.sale_price).toFixed(2);
                } else if (this.config.includePrice === 'cost') {
                    priceDiv.textContent = 'Cost: $' + parseFloat(product.cost_price).toFixed(2);
                } else if (this.config.includePrice === 'both') {
                    priceDiv.innerHTML = '$' + parseFloat(product.sale_price).toFixed(2) + 
                                       '<br><span class="text-gray-500">Cost: $' + parseFloat(product.cost_price).toFixed(2) + '</span>';
                }
                
                label.appendChild(priceDiv);
            }
            
            container.appendChild(label);
        },
        
        getLabelWidth() {
            const sizes = {
                small: '144px',  // 2 inches
                medium: '216px', // 3 inches
                large: '288px',  // 4 inches
                custom: (this.config.customWidth * 72) + 'px'
            };
            return sizes[this.config.labelSize];
        },
        
        getLabelHeight() {
            const sizes = {
                small: '72px',   // 1 inch
                medium: '108px', // 1.5 inches
                large: '144px',  // 2 inches
                custom: (this.config.customHeight * 72) + 'px'
            };
            return sizes[this.config.labelSize];
        },
        
        generatePreview() {
            // Open preview in new window
            this.printBarcodes(true);
        },
        
        printBarcodes(preview = false) {
            if (this.selectedProducts.length === 0) {
                alert('Please select at least one product');
                return;
            }
            
            const printWindow = window.open('', '_blank');
            const doc = printWindow.document;
            
            doc.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Barcode Labels</title>
                    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
                    <style>
                        @media print {
                            @page { margin: 0.5in; }
                            body { margin: 0; }
                        }
                        body { font-family: Arial, sans-serif; }
                        .label-grid { 
                            display: grid; 
                            grid-template-columns: repeat(${this.config.labelsPerRow}, 1fr);
                            gap: 0.25in;
                            page-break-inside: avoid;
                        }
                        .label { 
                            border: 1px solid #ddd; 
                            padding: 8px; 
                            text-align: center;
                            width: ${this.getLabelWidth()};
                            height: ${this.getLabelHeight()};
                            box-sizing: border-box;
                            break-inside: avoid;
                        }
                        .product-name { font-size: 10px; font-weight: bold; margin-bottom: 4px; }
                        .product-code { font-size: 8px; margin-top: 2px; }
                        .product-price { font-size: 9px; margin-top: 4px; }
                        canvas { max-width: 100%; }
                    </style>
                </head>
                <body>
                    <div class="label-grid" id="labelGrid"></div>
                    
                    <script>
                        const config = ${JSON.stringify(this.config)};
                        const printQuantities = ${JSON.stringify(this.printQuantities)};
                        const selectedProducts = ${JSON.stringify(this.selectedProducts)};
                        const products = ${JSON.stringify(this.products)};
                        
                        function generateLabels() {
                            const grid = document.getElementById('labelGrid');
                            
                            selectedProducts.forEach(productId => {
                                const product = products.find(p => p.id == productId);
                                const quantity = parseInt(printQuantities[productId]) || 1;
                                
                                for (let i = 0; i < quantity; i++) {
                                    const label = document.createElement('div');
                                    label.className = 'label';
                                    
                                    // Product name
                                    if (config.showProductName) {
                                        const nameDiv = document.createElement('div');
                                        nameDiv.className = 'product-name';
                                        nameDiv.textContent = product.name;
                                        label.appendChild(nameDiv);
                                    }
                                    
                                    // Barcode
                                    const canvas = document.createElement('canvas');
                                    label.appendChild(canvas);
                                    
                                    try {
                                        JsBarcode(canvas, product.code, {
                                            format: config.format,
                                            width: 1.5,
                                            height: 30,
                                            displayValue: config.showProductCode,
                                            fontSize: 8
                                        });
                                    } catch (e) {
                                        console.error('Error generating barcode for', product.code, e);
                                    }
                                    
                                    // Price
                                    if (config.includePrice !== 'none') {
                                        const priceDiv = document.createElement('div');
                                        priceDiv.className = 'product-price';
                                        
                                        if (config.includePrice === 'sale') {
                                            priceDiv.textContent = '$' + parseFloat(product.sale_price).toFixed(2);
                                        } else if (config.includePrice === 'cost') {
                                            priceDiv.textContent = 'Cost: $' + parseFloat(product.cost_price).toFixed(2);
                                        } else if (config.includePrice === 'both') {
                                            priceDiv.innerHTML = '$' + parseFloat(product.sale_price).toFixed(2) + 
                                                               '<br>Cost: $' + parseFloat(product.cost_price).toFixed(2);
                                        }
                                        
                                        label.appendChild(priceDiv);
                                    }
                                    
                                    grid.appendChild(label);
                                }
                            });
                        }
                        
                        document.addEventListener('DOMContentLoaded', function() {
                            generateLabels();
                            ${preview ? '' : 'setTimeout(() => window.print(), 500);'}
                        });
                    </script>
                </body>
                </html>
            `);
            
            doc.close();
        },
        
        updatePreview() {
            // Update preview when config changes
        }
    }
}
</script>
@endsection