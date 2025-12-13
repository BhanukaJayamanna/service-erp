@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Invoice {{ $invoice->invoice_number }}
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                    @if($invoice->status === 'paid') bg-green-100 text-green-800
                    @elseif($invoice->status === 'partially_paid') bg-orange-100 text-orange-800
                    @elseif($invoice->status === 'pending') bg-yellow-100 text-yellow-800
                    @elseif($invoice->status === 'overdue') bg-red-100 text-red-800
                    @else bg-gray-100 text-gray-800 @endif">
                    {{ ucfirst(str_replace('_', ' ', $invoice->status)) }}
                </span>
            </div>
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5a2.25 2.25 0 002.25-2.25m-18 0v-7.5A2.25 2.25 0 005.25 9h13.5a2.25 2.25 0 002.25 2.25v7.5" />
                </svg>
                Created {{ $invoice->created_at->format('Y/m/d g:i A') }}
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0 space-x-3">
        @if($invoice->status !== 'paid' && $invoice->status !== 'cancelled')
            <a href="{{ route('invoices.record-payment-form', $invoice) }}"
               class="enterprise-btn-success">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 5.25v-.75m0 0V3a.75.75 0 01.75-.75h.75M3 3.75h-.75M8.25 3.75H9a.75.75 0 01.75.75v.75M9 4.5v-.75m0 0V3a.75.75 0 01.75-.75h.75M9 3.75h-.75M12.75 3.75H12a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M12 3.75h-.75M15.75 3.75H15a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M15 3.75h-.75M18.75 3.75H18a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M18 3.75h-.75" />
                </svg>
                Record Payment
            </a>
        @endif

        <a href="{{ route('invoices.pdf', $invoice) }}"
           target="_blank"
           class="enterprise-btn-purple">
            <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
            </svg>
            Download PDF
        </a>

        <button onclick="showPdfViewer(); console.log('Preview button clicked');"
                class="enterprise-btn-blue">
            <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            Preview PDF
        </button>

        <button onclick="printInvoice(); console.log('Print button clicked');"
                class="enterprise-btn-success">
            <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-16.326 0C1.768 7.44 1 8.375 1 9.456v6.294A2.25 2.25 0 003.25 18h1.091m16.091 0h.909c.889 0 1.613-.773 1.613-1.688 0-.889-.724-1.613-1.613-1.613H20.5v3.301zM9 13.5h1.5v-1.5H9v1.5zm0 0H7.5v1.5H9V13.5zM10.5 13.5H12V12h-1.5v1.5z" />
            </svg>
            Print Invoice
        </button>

        <a href="{{ route('invoices.index') }}"
           class="enterprise-btn-secondary">
            Back to Invoices
        </a>
    </div>
@endsection

<!-- PDF Viewer Modal -->
<div id="pdfViewerModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
    <div class="relative top-10 mx-auto p-5 border w-11/12 max-w-6xl shadow-lg rounded-md bg-white">
        <!-- Modal Header -->
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-900">Invoice Preview - {{ $invoice->invoice_number }}</h3>
            <div class="flex space-x-2">
                <button onclick="printFromViewer()" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-700 transition">
                    <svg class="w-4 h-4 mr-2 inline" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-16.326 0C1.768 7.44 1 8.375 1 9.456v6.294A2.25 2.25 0 003.25 18h1.091m16.091 0h.909c.889 0 1.613-.773 1.613-1.688 0-.889-.724-1.613-1.613-1.613H20.5v3.301zM9 13.5h1.5v-1.5H9v1.5zm0 0H7.5v1.5H9V13.5zM10.5 13.5H12V12h-1.5v1.5z" />
                    </svg>
                    Print
                </button>
                <button onclick="closePdfViewer()" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-700 transition">
                    <svg class="w-4 h-4 mr-2 inline" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Close
                </button>
            </div>
        </div>
        
        <!-- PDF Viewer Container -->
        <div class="bg-gray-100 rounded-lg" style="height: 80vh;">
            <iframe id="pdfFrame" 
                    src="" 
                    width="100%" 
                    height="100%" 
                    style="border: none; border-radius: 0.5rem;">
                <p>Your browser does not support viewing PDFs. Please <a href="{{ route('invoices.pdf', $invoice) }}" target="_blank">download the PDF</a> to view it.</p>
            </iframe>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function showPdfViewer() {
        console.log('showPdfViewer called');
        const modal = document.getElementById('pdfViewerModal');
        const iframe = document.getElementById('pdfFrame');
        
        if (!modal || !iframe) {
            console.error('Modal or iframe not found');
            return;
        }
        
        // Set the PDF URL
        const pdfUrl = '{{ route('invoices.view-pdf', $invoice) }}';
        console.log('Setting PDF URL:', pdfUrl);
        iframe.src = pdfUrl;
        
        // Show modal
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        console.log('Modal should be visible now');
    }
    
    function closePdfViewer() {
        console.log('closePdfViewer called');
        const modal = document.getElementById('pdfViewerModal');
        const iframe = document.getElementById('pdfFrame');
        
        if (!modal || !iframe) {
            console.error('Modal or iframe not found');
            return;
        }
        
        // Hide modal
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
        
        // Clear iframe src to stop loading
        iframe.src = '';
        console.log('Modal hidden');
    }
    
    function printFromViewer() {
        console.log('printFromViewer called');
        const iframe = document.getElementById('pdfFrame');
        
        if (!iframe || !iframe.contentWindow) {
            console.error('iframe or contentWindow not found');
            return;
        }
        
        try {
            iframe.contentWindow.print();
        } catch (error) {
            console.error('Error printing from viewer:', error);
            // Fallback: open in new window and print
            const printWindow = window.open('{{ route('invoices.pdf', $invoice) }}', '_blank');
            if (printWindow) {
                printWindow.onload = function() {
                    setTimeout(function() {
                        printWindow.print();
                    }, 1000);
                };
            }
        }
    }
    
    function printInvoice() {
        console.log('printInvoice called');
        
        // Create a new window/tab for printing
        const printUrl = '{{ route('invoices.pdf', $invoice) }}';
        console.log('Opening print URL:', printUrl);
        
        const printWindow = window.open(printUrl, '_blank');
        
        if (!printWindow) {
            console.error('Failed to open print window - popup blocked?');
            alert('Popup blocked! Please allow popups for this site or try downloading the PDF manually.');
            return;
        }
        
        // Wait for the PDF to load, then trigger print
        printWindow.onload = function() {
            console.log('Print window loaded, triggering print...');
            setTimeout(function() {
                try {
                    printWindow.print();
                } catch (error) {
                    console.error('Error triggering print:', error);
                }
            }, 1000);
        };
        
        // Fallback timeout in case onload doesn't fire
        setTimeout(function() {
            if (printWindow && !printWindow.closed) {
                try {
                    printWindow.print();
                } catch (error) {
                    console.error('Fallback print failed:', error);
                }
            }
        }, 3000);
    }
    
    // Close modal when clicking outside
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('pdfViewerModal');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closePdfViewer();
                }
            });
        }
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const modal = document.getElementById('pdfViewerModal');
                if (modal && !modal.classList.contains('hidden')) {
                    closePdfViewer();
                }
            }
        });
    });
</script>
@endpush

@section('content')
<div class="space-y-8">
    <!-- Invoice Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Invoice Details -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Invoice Information -->
            <div class="enterprise-card rounded-xl">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <svg class="mr-2 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 5.25v-.75m0 0V3a.75.75 0 01.75-.75h.75M3 3.75h-.75M8.25 3.75H9a.75.75 0 01.75.75v.75M9 4.5v-.75m0 0V3a.75.75 0 01.75-.75h.75M9 3.75h-.75M12.75 3.75H12a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M12 3.75h-.75M15.75 3.75H15a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M15 3.75h-.75M18.75 3.75H18a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M18 3.75h-.75" />
                        </svg>
                        Invoice Information
                    </h3>
                </div>
                <div class="px-6 py-6">
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Invoice Number</dt>
                            <dd class="mt-1 text-sm text-gray-900 font-mono">{{ $invoice->invoice_number }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Invoice Date</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $invoice->invoice_date->format('Y/m/d') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Due Date</dt>
                            <dd class="mt-1 text-sm text-gray-900
                                @if($invoice->isOverdue()) text-red-600 font-medium @endif">
                                {{ $invoice->due_date->format('Y/m/d') }}
                                @if($invoice->isOverdue())
                                    <span class="text-xs text-red-600">(Overdue)</span>
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                    @if($invoice->status === 'paid') bg-green-100 text-green-800
                                    @elseif($invoice->status === 'partially_paid') bg-orange-100 text-orange-800
                                    @elseif($invoice->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($invoice->status === 'overdue') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $invoice->status)) }}
                                </span>
                            </dd>
                        </div>
                        @if($invoice->jobCard)
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Related Job Card</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <a href="{{ route('job-cards.show', $invoice->jobCard) }}" class="text-blue-600 hover:text-blue-500">
                                    {{ $invoice->jobCard->job_number ?? '#' . $invoice->jobCard->id }} - {{ $invoice->jobCard->service_type ?? 'General Service' }}
                                </a>
                            </dd>
                        </div>
                        @endif
                        @if($invoice->description)
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Description</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $invoice->description }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>

            <!-- Services and Materials Section -->
            @if($invoice->jobCard)
            <div class="enterprise-card rounded-xl">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <svg class="mr-2 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z" />
                        </svg>
                        Services & Materials
                    </h3>
                </div>
                <div class="px-6 py-6 space-y-6">
                    <!-- Services Section -->
                    @if($invoice->jobCard->items && $invoice->jobCard->items->count() > 0)
                    <div>
                        <h4 class="text-md font-semibold text-gray-800 mb-4">Services Performed</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Price</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($invoice->jobCard->items->unique('service_type_id') as $item)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item->serviceType->name ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ $item->description ?? 'Service performed' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">{{ $item->quantity ?? 1 }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-right">LKR {{ number_format($item->unit_price ?? 0, 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right font-medium">LKR {{ number_format($item->total_price ?? 0, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif

                    <!-- Materials Section -->
                    @if($invoice->jobCard->materials && $invoice->jobCard->materials->count() > 0)
                    <div>
                        <h4 class="text-md font-semibold text-gray-800 mb-4">Materials Used</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Material</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Cost</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($invoice->jobCard->materials as $material)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $material->product->name ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ $material->product->code ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">{{ $material->quantity_used ?? 1 }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-right">LKR {{ number_format($material->unit_cost ?? 0, 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right font-medium">LKR {{ number_format($material->total_cost ?? 0, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Amount Breakdown -->
            <div class="enterprise-card rounded-xl">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <svg class="mr-2 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Amount Breakdown
                    </h3>
                </div>
                <div class="px-6 py-6">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center py-2 border-b border-gray-200">
                            <span class="text-sm text-gray-600">Subtotal</span>
                            <span class="text-sm font-medium text-gray-900">LKR {{ number_format($invoice->subtotal, 2) }}</span>
                        </div>
                        @if($invoice->tax_amount > 0)
                        <div class="flex justify-between items-center py-2 border-b border-gray-200">
                            <span class="text-sm text-gray-600">Tax</span>
                            <span class="text-sm font-medium text-gray-900">LKR {{ number_format($invoice->tax_amount, 2) }}</span>
                        </div>
                        @endif
                        @if($invoice->discount_amount > 0)
                        <div class="flex justify-between items-center py-2 border-b border-gray-200">
                            <span class="text-sm text-gray-600">Discount</span>
                            <span class="text-sm font-medium text-red-600">- LKR {{ number_format($invoice->discount_amount, 2) }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between items-center py-3 border-t-2 border-gray-300">
                            <span class="text-lg font-semibold text-gray-900">Total Amount</span>
                            <span class="text-lg font-bold text-gray-900">LKR {{ number_format($invoice->total_amount, 2) }}</span>
                        </div>
                        @if($invoice->paid_amount > 0)
                        <div class="flex justify-between items-center py-2 bg-green-50 px-3 rounded-lg">
                            <span class="text-sm font-medium text-green-800">Paid Amount</span>
                            <span class="text-sm font-bold text-green-800">LKR {{ number_format($invoice->paid_amount, 2) }}</span>
                        </div>
                        @endif
                        @if($invoice->balance > 0)
                        <div class="flex justify-between items-center py-2 bg-orange-50 px-3 rounded-lg">
                            <span class="text-sm font-medium text-orange-800">Balance Due</span>
                            <span class="text-sm font-bold text-orange-800">LKR {{ number_format($invoice->balance, 2) }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Information -->
        <div class="space-y-8">
            <div class="enterprise-card rounded-xl">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <svg class="mr-2 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                        Customer Information
                    </h3>
                </div>
                <div class="px-6 py-6 space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Name</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $invoice->customer->name ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Phone</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            @if($invoice->customer && $invoice->customer->phone)
                                <a href="tel:{{ $invoice->customer->phone }}" class="text-blue-600 hover:text-blue-500">
                                    {{ $invoice->customer->phone }}
                                </a>
                            @else
                                N/A
                            @endif
                        </dd>
                    </div>
                    @if($invoice->customer && $invoice->customer->email)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Email</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <a href="mailto:{{ $invoice->customer->email }}" class="text-blue-600 hover:text-blue-500">
                                {{ $invoice->customer->email }}
                            </a>
                        </dd>
                    </div>
                    @endif
                    @if($invoice->customer && $invoice->customer->address)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Address</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $invoice->customer->address }}</dd>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Payment History -->
    @if(false) <!-- Payment history not yet implemented -->
    <div class="enterprise-card rounded-xl">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <svg class="mr-2 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 5.25v-.75m0 0V3a.75.75 0 01.75-.75h.75M3 3.75h-.75M8.25 3.75H9a.75.75 0 01.75.75v.75M9 4.5v-.75m0 0V3a.75.75 0 01.75-.75h.75M9 3.75h-.75M12.75 3.75H12a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M12 3.75h-.75M15.75 3.75H15a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M15 3.75h-.75M18.75 3.75H18a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M18 3.75h-.75" />
                </svg>
                Payment History
            </h3>
        </div>
        <div class="px-6 py-6">
            <div class="overflow-x-auto">
                <table class="enterprise-table">
                    <thead class="enterprise-table-header">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Method</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reference</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notes</th>
                        </tr>
                    </thead>
                    <tbody class="enterprise-table-body">
                        @foreach($invoice->payments as $payment)
                            <tr class="enterprise-table-row">
                                <td class="enterprise-table-cell">
                                    <div class="text-sm text-gray-900">
                                        {{ $payment->payment_date->format('Y/m/d') }}
                                    </div>
                                    <div class="text-xs text-gray-400">
                                        {{ $payment->payment_date->format('g:i A') }}
                                    </div>
                                </td>
                                <td class="enterprise-table-cell">
                                    <span class="text-sm font-semibold text-green-600">
                                        LKR {{ number_format($payment->amount, 2) }}
                                    </span>
                                </td>
                                <td class="enterprise-table-cell">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                                    </span>
                                </td>
                                <td class="enterprise-table-cell">
                                    <span class="text-sm text-gray-900">{{ $payment->reference_number ?? 'N/A' }}</span>
                                </td>
                                <td class="enterprise-table-cell">
                                    <span class="text-sm text-gray-900">{{ $payment->notes ?? 'N/A' }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection