@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Job Card #{{ $jobCard->id }}
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium 
                    @if($jobCard->status === 'completed') bg-green-100 text-green-800
                    @elseif($jobCard->status === 'in_progress') bg-orange-100 text-orange-800
                    @elseif($jobCard->status === 'approved') bg-blue-100 text-blue-800
                    @elseif($jobCard->status === 'created') bg-yellow-100 text-yellow-800
                    @else bg-gray-100 text-gray-800 @endif">
                    {{ ucwords(str_replace('_', ' ', $jobCard->status)) }}
                </span>
            </div>
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5a2.25 2.25 0 002.25-2.25m-18 0v-7.5A2.25 2.25 0 005.25 9h13.5a2.25 2.25 0 002.25 2.25v7.5" />
                </svg>
                Created {{ $jobCard->created_at->format('M j, Y g:i A') }}
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0 space-x-3">
        <a href="{{ route('job-cards.edit', $jobCard) }}" 
           class="enterprise-button inline-flex items-center rounded-lg px-4 py-2 text-sm font-semibold text-white shadow-sm">
            <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
            </svg>
            Edit Job Card
        </a>
        
        @if(in_array($jobCard->status, ['created', 'waiting_approval']))
        <button onclick="updateStatus('approved')" 
                class="inline-flex items-center rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500">
            <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
            </svg>
            Approve Job
        </button>
        @elseif($jobCard->status === 'approved')
        <button onclick="updateStatus('in_progress')" 
                class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500">
            <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.348a1.125 1.125 0 010 1.971l-11.54 6.347a1.125 1.125 0 01-1.667-.986V5.653z" />
            </svg>
            Start Work
        </button>
        @elseif($jobCard->status === 'in_progress')
        <button onclick="updateStatus('completed')" 
                class="inline-flex items-center rounded-lg bg-purple-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-purple-500">
            <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.25-4.97v1.375c0 .621.504 1.125 1.125 1.125h2.25c.621 0 1.125-.504 1.125-1.125V3.25c0-.621-.504-1.125-1.125-1.125H15.75c-.621 0-1.125.504-1.125 1.125z" />
            </svg>
            Complete Job
        </button>
        @elseif($jobCard->status === 'completed' && !$jobCard->invoice)
        <a href="{{ route('invoices.create', ['job_card_id' => $jobCard->id]) }}" 
           class="inline-flex items-center rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500">
            <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 5.25v-.75m0 0V3a.75.75 0 01.75-.75h.75M3 3.75h-.75M8.25 3.75H9a.75.75 0 01.75.75v.75M9 4.5v-.75m0 0V3a.75.75 0 01.75-.75h.75M9 3.75h-.75M12.75 3.75H12a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M12 3.75h-.75M15.75 3.75H15a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M15 3.75h-.75M18.75 3.75H18a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M18 3.75h-.75" />
            </svg>
            Create Invoice
        </a>
        @elseif($jobCard->status === 'completed' && $jobCard->invoice)
        <a href="{{ route('job-cards.generate-invoice', $jobCard) }}" 
           class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500">
            <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.06-.48.12-.72.18m.72-.18L3.11 9.444a1.83 1.83 0 011.61-2.835l1.662-.505a.2.2 0 01.255.127c.059.183.085.371.085.56m-.72.18c.24-.06.48-.12.72-.18m0 0l3.11-4.385a1.83 1.83 0 00-1.61-2.835L6.72 4.829m0 9c0 .665-.106 1.319-.314 1.952m0 0c-.24.06-.48.12-.72.18m.72-.18a29.085 29.085 0 01-4.157-1.372c-.836-.46-1.443-1.375-1.443-2.407 0-1.032.607-1.947 1.443-2.407a29.085 29.085 0 014.157-1.372m0 9c0 .665.106 1.319.314 1.952m0 0c.24.06.48.12.72.18" />
            </svg>
            View Invoice
        </a>
        @endif

        <a href="{{ route('job-cards.index') }}" 
           class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
            Back to List
        </a>
    </div>
@endsection

@section('content')
<div class="space-y-8">
    <!-- Customer & Vehicle Info -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Customer Information -->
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
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Name</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $jobCard->customer->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Phone</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <a href="tel:{{ $jobCard->customer->phone }}" class="text-blue-600 hover:text-blue-500">
                                {{ $jobCard->customer->phone }}
                            </a>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Email</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            @if($jobCard->customer->email)
                                <a href="mailto:{{ $jobCard->customer->email }}" class="text-blue-600 hover:text-blue-500">
                                    {{ $jobCard->customer->email }}
                                </a>
                            @else
                                <span class="text-gray-400">Not provided</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Address</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $jobCard->customer->address ?? 'Not provided' }}</dd>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vehicle Information -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <svg class="mr-2 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m6.75 4.5v-3a1.5 1.5 0 011.5-1.5h3a1.5 1.5 0 011.5 1.5v3m-6 0a1.5 1.5 0 001.5 1.5h3a1.5 1.5 0 001.5-1.5m-6 0h6" />
                    </svg>
                    Vehicle Information
                </h3>
            </div>
            <div class="px-6 py-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Make & Model</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $jobCard->vehicle->make }} {{ $jobCard->vehicle->model }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">License Plate</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-mono bg-gray-100 px-2 py-1 rounded">
                            {{ $jobCard->vehicle->license_plate }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Year</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $jobCard->vehicle->year ?? 'Not specified' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">VIN</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $jobCard->vehicle->vin ?? 'Not specified' }}</dd>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Job Details -->
    <div class="enterprise-card rounded-xl">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Service Details</h3>
        </div>
        <div class="px-6 py-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Service Type</dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center rounded-full bg-blue-100 px-3 py-0.5 text-sm font-medium text-blue-800">
                                General Service
                            </span>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Service Details</dt>
                        <dd class="mt-1 text-sm text-gray-900 whitespace-pre-wrap">{{ $jobCard->customer_complaints ?? 'No description provided' }}</dd>
                    </div>


                </div>

                <div class="space-y-6">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center rounded-full px-3 py-0.5 text-sm font-medium
                                @if($jobCard->status === 'completed') bg-green-100 text-green-800
                                @elseif($jobCard->status === 'in_progress') bg-orange-100 text-orange-800
                                @elseif($jobCard->status === 'approved') bg-blue-100 text-blue-800
                                @else bg-yellow-100 text-yellow-800 @endif">
                                {{ ucwords(str_replace('_', ' ', $jobCard->status)) }}
                            </span>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Cashier</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ $jobCard->cashier->name ?? 'Not assigned' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Job Number</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-mono bg-gray-100 px-2 py-1 rounded">
                            {{ $jobCard->job_number }}
                        </dd>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cost Breakdown -->
    <div class="enterprise-card rounded-xl">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Cost Breakdown</h3>
        </div>
        <div class="px-6 py-6">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <div class="lg:col-span-3">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center py-2 border-b">
                            <span class="text-sm font-medium text-gray-600">Subtotal:</span>
                            <span class="text-sm font-semibold text-gray-900">LKR {{ number_format($jobCard->subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b">
                            <span class="text-sm font-medium text-gray-600">Tax Amount:</span>
                            <span class="text-sm font-semibold text-gray-900">LKR {{ number_format($jobCard->tax_amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center py-3 bg-gray-50 px-4 rounded-lg">
                            <span class="text-base font-semibold text-gray-900">Total Amount:</span>
                            <span class="text-xl font-bold text-blue-600">LKR {{ number_format($jobCard->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>
                
                <div class="flex flex-col justify-center items-center p-6 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg">
                    <div class="text-3xl font-bold text-blue-600">LKR {{ number_format($jobCard->total_amount, 0) }}</div>
                    <div class="text-sm text-gray-600 mt-1">Total Bill</div>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
function updateStatus(newStatus) {
    if (confirm(`Are you sure you want to ${newStatus.replace('_', ' ')} this job card?`)) {
        fetch(`/job-cards/{{ $jobCard->id }}/status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                status: newStatus
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error updating status: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Network error. Please try again.');
        });
    }
}
</script>
@endsection