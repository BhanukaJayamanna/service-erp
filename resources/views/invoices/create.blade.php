@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Create New Invoice
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 5.25v-.75m0 0V3a.75.75 0 01.75-.75h.75M3 3.75h-.75M8.25 3.75H9a.75.75 0 01.75.75v.75M9 4.5v-.75m0 0V3a.75.75 0 01.75-.75h.75M9 3.75h-.75M12.75 3.75H12a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M12 3.75h-.75M15.75 3.75H15a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M15 3.75h-.75M18.75 3.75H18a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M18 3.75h-.75" />
                </svg>
                Financial Operations Center
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('invoices.index') }}" class="enterprise-btn-secondary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Back to Invoices
            </a>
        </span>
    </div>
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <form action="{{ route('invoices.store') }}" method="POST" class="space-y-8">
        @csrf

        <!-- Invoice Source Selection -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Invoice Source</h3>
                <p class="mt-1 text-sm text-gray-600">Choose whether to create invoice from job card or manual entry</p>
            </div>
            <div class="px-6 py-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Invoice Type</label>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <input id="from_job_card" name="invoice_type" type="radio" value="job_card" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300" {{ $jobCard ? 'checked' : '' }}>
                                <label for="from_job_card" class="ml-3 block text-sm font-medium text-gray-700">
                                    Create from Job Card
                                </label>
                            </div>
                            <div class="flex items-center">
                                <input id="manual" name="invoice_type" type="radio" value="manual" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300" {{ !$jobCard ? 'checked' : '' }}>
                                <label for="manual" class="ml-3 block text-sm font-medium text-gray-700">
                                    Manual Invoice
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Job Card Selection (shown when from_job_card is selected) -->
        <div id="job_card_section" class="enterprise-card rounded-xl" style="{{ $jobCard ? '' : 'display: none;' }}">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Job Card Selection</h3>
                <p class="mt-1 text-sm text-gray-600">Select a completed job card to generate invoice</p>
            </div>
            <div class="px-6 py-6">
                <div class="space-y-6">
                    <div>
                        <label for="job_card_id" class="block text-sm font-medium text-gray-700 mb-2">Completed Job Card *</label>
                        <select id="job_card_id" name="job_card_id" class="enterprise-input" required>
                            <option value="">Select Job Card</option>
                            @foreach($completedJobCards as $jobCardOption)
                                <option value="{{ $jobCardOption->id }}"
                                        data-customer-id="{{ $jobCardOption->customer_id }}"
                                        data-customer-name="{{ $jobCardOption->customer->name }}"
                                        data-total-amount="{{ $jobCardOption->total_amount }}"
                                        {{ $jobCard && $jobCard->id == $jobCardOption->id ? 'selected' : '' }}>
                                    {{ $jobCardOption->job_number ?? '#' . $jobCardOption->id }} - {{ $jobCardOption->customer->name }} - LKR {{ number_format($jobCardOption->total_amount, 2) }}
                                </option>
                            @endforeach
                        </select>
                        @error('job_card_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Hidden input for customer_id (populated when job card is selected) -->
                    <input type="hidden" id="customer_id_hidden" name="customer_id" value="{{ $jobCard ? $jobCard->customer_id : '' }}">

                    <!-- Job Card Details (shown when job card is selected) -->
                    <div id="job_card_details" class="space-y-4" style="{{ $jobCard ? '' : 'display: none;' }}">
                        <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                            <h4 class="text-sm font-medium text-gray-900 mb-3">Job Card Details</h4>
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <span class="text-xs text-gray-500">Customer</span>
                                    <p id="selected_customer_name" class="text-sm font-medium text-gray-900">{{ $jobCard ? $jobCard->customer->name : '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-xs text-gray-500">Total Amount</span>
                                    <p id="selected_total_amount" class="text-sm font-medium text-gray-900">{{ $jobCard ? 'LKR ' . number_format($jobCard->total_amount, 2) : '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Manual Invoice Section (shown when manual is selected) -->
        <div id="manual_section" class="enterprise-card rounded-xl" style="{{ !$jobCard ? '' : 'display: none;' }}">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Customer Information</h3>
                <p class="mt-1 text-sm text-gray-600">Enter customer details for manual invoice</p>
            </div>
            <div class="px-6 py-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="customer_id" class="block text-sm font-medium text-gray-700 mb-2">Customer *</label>
                        <select id="customer_id" name="customer_id" class="enterprise-input">
                            <option value="">Select Customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->name }} - {{ $customer->phone }}</option>
                            @endforeach
                        </select>
                        <div class="mt-2">
                            <a href="{{ route('customers.create') }}" class="text-sm text-blue-600 hover:text-blue-500">
                                + Add New Customer
                            </a>
                        </div>
                        @error('customer_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="manual_customer_name" class="block text-sm font-medium text-gray-700 mb-2">Customer Name (if not in system)</label>
                        <input type="text" id="manual_customer_name" name="manual_customer_name" class="enterprise-input" placeholder="Enter customer name">
                        @error('manual_customer_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Invoice Details -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Invoice Details</h3>
                <p class="mt-1 text-sm text-gray-600">Enter invoice information and amounts</p>
            </div>
            <div class="px-6 py-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="invoice_date" class="block text-sm font-medium text-gray-700 mb-2">Invoice Date *</label>
                        <input type="date" id="invoice_date" name="invoice_date" value="{{ date('Y-m-d') }}" class="enterprise-input" required>
                        @error('invoice_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="due_date" class="block text-sm font-medium text-gray-700 mb-2">Due Date *</label>
                        <input type="date" id="due_date" name="due_date" value="{{ date('Y-m-d', strtotime('+30 days')) }}" class="enterprise-input" required>
                        @error('due_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea id="description" name="description" rows="3" class="enterprise-input" placeholder="Invoice description or notes"></textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="subtotal" class="block text-sm font-medium text-gray-700 mb-2">Subtotal (LKR) *</label>
                        <input type="number" id="subtotal" name="subtotal" step="0.01" min="0" value="{{ $jobCard ? $jobCard->total_amount : '' }}" class="enterprise-input" required>
                        @error('subtotal')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tax_amount" class="block text-sm font-medium text-gray-700 mb-2">Tax Amount (LKR)</label>
                        <input type="number" id="tax_amount" name="tax_amount" step="0.01" min="0" value="0" class="enterprise-input">
                        @error('tax_amount')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="discount_amount" class="block text-sm font-medium text-gray-700 mb-2">Discount Amount (LKR)</label>
                        <input type="number" id="discount_amount" name="discount_amount" step="0.01" min="0" value="0" class="enterprise-input">
                        @error('discount_amount')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="total_amount" class="block text-sm font-medium text-gray-700 mb-2">Total Amount (LKR) *</label>
                        <input type="number" id="total_amount" name="total_amount" step="0.01" min="0" class="enterprise-input" required readonly>
                        @error('total_amount')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex justify-end space-x-3">
            <a href="{{ route('invoices.index') }}" class="enterprise-btn-secondary">
                Cancel
            </a>
            <button type="submit" class="enterprise-btn-primary">
                Create Invoice
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const jobCardRadio = document.getElementById('from_job_card');
    const manualRadio = document.getElementById('manual');
    const jobCardSection = document.getElementById('job_card_section');
    const manualSection = document.getElementById('manual_section');
    const jobCardSelect = document.getElementById('job_card_id');
    const jobCardDetails = document.getElementById('job_card_details');

    // Toggle sections based on invoice type
    function toggleSections() {
        if (jobCardRadio.checked) {
            jobCardSection.classList.remove('hidden');
            manualSection.classList.add('hidden');
            // Clear manual customer fields
            document.getElementById('customer_id').value = '';
            document.getElementById('manual_customer_name').value = '';
            // Make job_card_id required and customer_id not required for validation
            jobCardSelect.required = true;
            document.getElementById('customer_id').required = false;
        } else {
            jobCardSection.classList.add('hidden');
            manualSection.classList.remove('hidden');
            // Clear job card fields
            jobCardSelect.value = '';
            document.getElementById('customer_id_hidden').value = '';
            jobCardDetails.classList.add('hidden');
            // Make customer_id required and job_card_id not required for validation
            jobCardSelect.required = false;
            document.getElementById('customer_id').required = true;
        }
    }

    jobCardRadio.addEventListener('change', toggleSections);
    manualRadio.addEventListener('change', toggleSections);

    // Show job card details when selected
    jobCardSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (this.value) {
            document.getElementById('selected_customer_name').textContent = selectedOption.getAttribute('data-customer-name');
            document.getElementById('selected_total_amount').textContent = 'LKR ' + parseFloat(selectedOption.getAttribute('data-total-amount')).toLocaleString();
            document.getElementById('customer_id_hidden').value = selectedOption.getAttribute('data-customer-id');
            jobCardDetails.classList.remove('hidden');

            // Auto-fill amounts from job card
            document.getElementById('subtotal').value = selectedOption.getAttribute('data-total-amount');
            calculateTotal();
        } else {
            jobCardDetails.classList.add('hidden');
            document.getElementById('customer_id_hidden').value = '';
        }
    });

    // Calculate total amount
    function calculateTotal() {
        const subtotal = parseFloat(document.getElementById('subtotal').value) || 0;
        const tax = parseFloat(document.getElementById('tax_amount').value) || 0;
        const discount = parseFloat(document.getElementById('discount_amount').value) || 0;
        const total = subtotal + tax - discount;
        document.getElementById('total_amount').value = total.toFixed(2);
    }

    document.getElementById('subtotal').addEventListener('input', calculateTotal);
    document.getElementById('tax_amount').addEventListener('input', calculateTotal);
    document.getElementById('discount_amount').addEventListener('input', calculateTotal);

    // Initialize
    toggleSections();
    
    // Trigger job card selection if pre-selected
    if (jobCardSelect.value) {
        jobCardSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endsection