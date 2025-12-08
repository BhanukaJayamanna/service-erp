@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Record Payment - Invoice {{ $invoice->invoice_number }}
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
            <a href="{{ route('invoices.show', $invoice) }}" class="enterprise-btn-secondary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Back to Invoice
            </a>
        </span>
    </div>
@endsection

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Invoice Summary -->
    <div class="enterprise-card rounded-xl mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Invoice Summary</h3>
        </div>
        <div class="px-6 py-6">
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Invoice Number</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $invoice->invoice_number }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Customer</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $invoice->customer->name ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Total Amount</dt>
                    <dd class="mt-1 text-lg font-bold text-gray-900">LKR {{ number_format($invoice->total_amount, 2) }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Balance Due</dt>
                    <dd class="mt-1 text-lg font-bold text-orange-600">LKR {{ number_format($invoice->balance, 2) }}</dd>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Form -->
    <form action="{{ route('invoices.record-payment', $invoice) }}" method="POST" class="enterprise-card rounded-xl">
        @csrf

        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Record New Payment</h3>
            <p class="mt-1 text-sm text-gray-600">Enter payment details for this invoice</p>
        </div>

        <div class="px-6 py-6 space-y-6">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label for="payment_date" class="block text-sm font-medium text-gray-700 mb-2">Payment Date *</label>
                    <input type="date" id="payment_date" name="payment_date" value="{{ date('Y-m-d') }}" class="enterprise-input" required>
                    @error('payment_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">Payment Amount (LKR) *</label>
                    <input type="number" id="amount" name="amount" step="0.01" min="0.01" max="{{ $invoice->balance }}" class="enterprise-input" required>
                    <p class="mt-1 text-xs text-gray-500">Maximum: LKR {{ number_format($invoice->balance, 2) }}</p>
                    @error('amount')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-2">Payment Method *</label>
                    <select id="payment_method" name="payment_method" class="enterprise-input" required>
                        <option value="">Select Payment Method</option>
                        <option value="cash">Cash</option>
                        <option value="card">Card</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="cheque">Cheque</option>
                        <option value="online">Online Payment</option>
                        <option value="other">Other</option>
                    </select>
                    @error('payment_method')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="reference_number" class="block text-sm font-medium text-gray-700 mb-2">Reference Number</label>
                    <input type="text" id="reference_number" name="reference_number" class="enterprise-input" placeholder="Transaction/Cheque/Reference number">
                    @error('reference_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Payment Notes</label>
                <textarea id="notes" name="notes" rows="3" class="enterprise-input" placeholder="Additional notes about this payment"></textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Payment Preview -->
            <div id="payment_preview" class="bg-gray-50 rounded-lg p-4 border border-gray-200 hidden">
                <h4 class="text-sm font-medium text-gray-900 mb-3">Payment Preview</h4>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Payment Amount:</span>
                        <span id="preview_amount" class="font-medium text-gray-900">LKR 0.00</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Remaining Balance:</span>
                        <span id="preview_balance" class="font-medium text-orange-600">LKR {{ number_format($invoice->balance, 2) }}</span>
                    </div>
                    <div class="flex justify-between border-t border-gray-300 pt-2">
                        <span class="text-gray-600 font-medium">New Balance:</span>
                        <span id="preview_new_balance" class="font-bold text-gray-900">LKR {{ number_format($invoice->balance, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 rounded-b-xl">
            <div class="flex justify-end space-x-3">
                <a href="{{ route('invoices.show', $invoice) }}" class="enterprise-btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="enterprise-btn-primary">
                    Record Payment
                </button>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const amountInput = document.getElementById('amount');
    const paymentPreview = document.getElementById('payment_preview');
    const previewAmount = document.getElementById('preview_amount');
    const previewBalance = document.getElementById('preview_balance');
    const previewNewBalance = document.getElementById('preview_new_balance');

    const balanceDue = {{ $invoice->balance }};

    function updatePreview() {
        const paymentAmount = parseFloat(amountInput.value) || 0;

        if (paymentAmount > 0) {
            paymentPreview.classList.remove('hidden');

            previewAmount.textContent = 'LKR ' + paymentAmount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            previewBalance.textContent = 'LKR ' + (balanceDue - paymentAmount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});

            const newBalance = Math.max(0, balanceDue - paymentAmount);
            previewNewBalance.textContent = 'LKR ' + newBalance.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});

            // Update text color based on payment status
            if (newBalance === 0) {
                previewNewBalance.className = 'font-bold text-green-600';
            } else {
                previewNewBalance.className = 'font-bold text-orange-600';
            }
        } else {
            paymentPreview.classList.add('hidden');
        }
    }

    amountInput.addEventListener('input', updatePreview);

    // Set max amount
    amountInput.max = balanceDue;

    // Initial preview update
    updatePreview();
});
</script>
@endsection