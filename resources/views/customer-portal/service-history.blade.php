@extends('layouts.app')

@section('title', 'Service History')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Service History</h1>
            <p class="mt-2 text-gray-600">View all your vehicle service records and maintenance history.</p>
        </div>

        @if($jobCards->count() > 0)
            <div class="space-y-6">
                @foreach($jobCards as $jobCard)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <!-- Job Card Header -->
                    <div class="px-6 py-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-lg font-semibold">Job Card #{{ $jobCard->id }}</h3>
                                <p class="text-blue-100">
                                    {{ $jobCard->vehicle->make }} {{ $jobCard->vehicle->model }} • {{ $jobCard->vehicle->license_plate }}
                                </p>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($jobCard->status === 'completed') bg-green-100 text-green-800
                                    @elseif($jobCard->status === 'in_progress') bg-yellow-100 text-yellow-800
                                    @elseif($jobCard->status === 'pending') bg-blue-100 text-blue-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $jobCard->status)) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Job Card Details -->
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <!-- Service Date -->
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Service Date</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $jobCard->created_at->format('Y/m/d') }}</dd>
                            </div>

                            <!-- Total Amount -->
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Total Amount</dt>
                                <dd class="mt-1 text-sm text-gray-900">LKR {{ number_format($jobCard->total_amount, 2) }}</dd>
                            </div>

                            <!-- Technician -->
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Technician</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    @if($jobCard->assigned_to)
                                        {{ $jobCard->employee->name ?? 'N/A' }}
                                    @else
                                        Not assigned
                                    @endif
                                </dd>
                            </div>
                        </div>

                        <!-- Services Performed -->
                        @if($jobCard->items->count() > 0)
                            <div class="mb-6">
                                <h4 class="text-sm font-medium text-gray-900 mb-3">Services Performed</h4>
                                <div class="space-y-2">
                                    @foreach($jobCard->items as $item)
                                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-md">
                                        <div>
                                            <span class="text-sm font-medium text-gray-900">{{ $item->serviceType->name }}</span>
                                            @if($item->description)
                                                <p class="text-sm text-gray-600">{{ $item->description }}</p>
                                            @endif
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">LKR {{ number_format($item->price, 2) }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Materials Used -->
                        @if($jobCard->materials->count() > 0)
                            <div class="mb-6">
                                <h4 class="text-sm font-medium text-gray-900 mb-3">Materials Used</h4>
                                <div class="space-y-2">
                                    @foreach($jobCard->materials as $material)
                                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-md">
                                        <div>
                                            <span class="text-sm font-medium text-gray-900">{{ $material->product->name }}</span>
                                            <p class="text-sm text-gray-600">Quantity: {{ $material->quantity }}</p>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">LKR {{ number_format($material->total_price, 2) }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Notes -->
                        @if($jobCard->notes)
                            <div class="mb-6">
                                <h4 class="text-sm font-medium text-gray-900 mb-2">Service Notes</h4>
                                <p class="text-sm text-gray-700 bg-gray-50 p-3 rounded-md">{{ $jobCard->notes }}</p>
                            </div>
                        @endif

                        <!-- Actions -->
                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('customer.job-card-details', $jobCard->id) }}"
                               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                                View Details
                            </a>
                            @if($jobCard->status === 'completed')
                                <a href="{{ route('customer.download-invoice', $jobCard->id) }}"
                                   class="inline-flex items-center px-4 py-2 border border-blue-300 rounded-md text-sm font-medium text-blue-700 bg-blue-50 hover:bg-blue-100">
                                    <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Download Invoice
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $jobCards->links() }}
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900">No service history</h3>
                <p class="mt-2 text-gray-600">You haven't had any services performed yet. Schedule your first service appointment.</p>
                <div class="mt-6">
                    <a href="{{ route('customer.vehicles') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                        <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Book Service
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection