@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Add New Supplier
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m6.75 4.5v-3a1.5 1.5 0 011.5-1.5h3a1.5 1.5 0 011.5 1.5v3m-6 0a1.5 1.5 0 001.5 1.5h3a1.5 1.5 0 001.5-1.5m-6 0h6" />
                </svg>
                Supplier Management System
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('suppliers.index') }}" class="enterprise-btn-secondary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Back to Suppliers
            </a>
        </span>
    </div>
@endsection

@section('content')
<div x-data="supplierForm()" class="max-w-6xl mx-auto">
    <form @submit.prevent="submitForm" class="space-y-8">
        @csrf
        
        <!-- Supplier Information -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Company Information</h3>
                <p class="mt-1 text-sm text-gray-600">Enter the supplier's basic company details</p>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <!-- Company Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Company Name *</label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               x-model="form.name"
                               class="enterprise-input @error('name') border-red-300 @enderror" 
                               required>
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Supplier Code -->
                    <div>
                        <label for="supplier_code" class="block text-sm font-medium text-gray-700 mb-2">Supplier Code</label>
                        <input type="text" 
                               id="supplier_code" 
                               name="supplier_code" 
                               x-model="form.supplier_code"
                               class="enterprise-input @error('supplier_code') border-red-300 @enderror"
                               placeholder="AUTO-GENERATED">
                        @error('supplier_code')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Leave empty to auto-generate</p>
                    </div>
                </div>

                <!-- Address -->
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                    <textarea id="address" 
                              name="address" 
                              x-model="form.address"
                              rows="3" 
                              class="enterprise-input @error('address') border-red-300 @enderror" 
                              placeholder="Company address..."></textarea>
                    @error('address')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Contact Information</h3>
                <p class="mt-1 text-sm text-gray-600">Primary contact details for this supplier</p>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <!-- Contact Person -->
                    <div>
                        <label for="contact_person" class="block text-sm font-medium text-gray-700 mb-2">Contact Person</label>
                        <input type="text" 
                               id="contact_person" 
                               name="contact_person" 
                               x-model="form.contact_person"
                               class="enterprise-input @error('contact_person') border-red-300 @enderror"
                               placeholder="Primary contact name">
                        @error('contact_person')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
                        <input type="tel" 
                               id="phone" 
                               name="phone" 
                               x-model="form.phone"
                               class="enterprise-input @error('phone') border-red-300 @enderror" 
                               required
                               placeholder="+94 XX XXX XXXX">
                        @error('phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               x-model="form.email"
                               class="enterprise-input @error('email') border-red-300 @enderror"
                               placeholder="contact@supplier.com">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Website -->
                    <div>
                        <label for="website" class="block text-sm font-medium text-gray-700 mb-2">Website</label>
                        <input type="url" 
                               id="website" 
                               name="website" 
                               x-model="form.website"
                               class="enterprise-input @error('website') border-red-300 @enderror"
                               placeholder="https://www.supplier.com">
                        @error('website')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Business & Payment Information -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Business & Payment Terms</h3>
                <p class="mt-1 text-sm text-gray-600">Tax information and payment terms</p>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <!-- Tax Number -->
                    <div>
                        <label for="tax_number" class="block text-sm font-medium text-gray-700 mb-2">Tax Number</label>
                        <input type="text" 
                               id="tax_number" 
                               name="tax_number" 
                               x-model="form.tax_number"
                               class="enterprise-input @error('tax_number') border-red-300 @enderror"
                               placeholder="VAT/TIN Number">
                        @error('tax_number')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Payment Terms -->
                    <div>
                        <label for="payment_terms" class="block text-sm font-medium text-gray-700 mb-2">Payment Terms</label>
                        <select id="payment_terms" 
                                name="payment_terms" 
                                x-model="form.payment_terms"
                                class="enterprise-input @error('payment_terms') border-red-300 @enderror">
                            <option value="15">Net 15 days</option>
                            <option value="30" selected>Net 30 days</option>
                            <option value="45">Net 45 days</option>
                            <option value="60">Net 60 days</option>
                            <option value="90">Net 90 days</option>
                        </select>
                        @error('payment_terms')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Credit Limit -->
                    <div>
                        <label for="credit_limit" class="block text-sm font-medium text-gray-700 mb-2">Credit Limit (LKR)</label>
                        <input type="number" 
                               id="credit_limit" 
                               name="credit_limit" 
                               x-model="form.credit_limit"
                               step="0.01" 
                               min="0" 
                               class="enterprise-input @error('credit_limit') border-red-300 @enderror"
                               placeholder="0.00">
                        @error('credit_limit')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="status" 
                                name="status" 
                                x-model="form.status"
                                class="enterprise-input @error('status') border-red-300 @enderror">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea id="notes" 
                              name="notes" 
                              x-model="form.notes"
                              rows="3" 
                              class="enterprise-input @error('notes') border-red-300 @enderror" 
                              placeholder="Additional notes or special instructions..."></textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end space-x-4 pt-6">
            <a href="{{ route('suppliers.index') }}" 
               class="enterprise-btn-secondary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Cancel
            </a>
            <button type="submit" 
                    :disabled="loading"
                    class="enterprise-btn-primary">
                <span x-show="!loading" class="flex items-center">
                    <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Create Supplier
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
    </form>
</div>

<script>
function supplierForm() {
    return {
        loading: false,
        form: {
            name: '',
            supplier_code: '',
            contact_person: '',
            phone: '',
            email: '',
            website: '',
            address: '',
            tax_number: '',
            payment_terms: '30',
            credit_limit: '',
            status: 'active',
            notes: ''
        },

        init() {
            console.log('Supplier form initialized');
        },

        async submitForm() {
            this.loading = true;
            
            // Create form data
            const formData = new FormData();
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
            
            // Add all form fields
            Object.keys(this.form).forEach(key => {
                if (this.form[key] !== null && this.form[key] !== '') {
                    formData.append(key, this.form[key]);
                }
            });
            
            try {
                const response = await fetch('{{ route("suppliers.store") }}', {
                    method: 'POST',
                    body: formData
                });

                if (response.ok) {
                    window.location.href = '{{ route("suppliers.index") }}';
                } else {
                    const data = await response.json();
                    if (data.errors) {
                        // Handle validation errors
                        console.error('Validation errors:', data.errors);
                        alert('Please check the form for errors and try again.');
                    } else {
                        alert('Failed to create supplier. Please try again.');
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Network error. Please try again.');
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endsection
