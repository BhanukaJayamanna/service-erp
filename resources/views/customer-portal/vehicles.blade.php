@extends('layouts.app')

@section('title', 'My Vehicles')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">My Vehicles</h1>
            <p class="mt-2 text-gray-600">Manage your registered vehicles and service schedules.</p>
        </div>

        @if($vehicles->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($vehicles as $vehicle)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <!-- Vehicle Header -->
                    <div class="px-6 py-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white">
                        <h3 class="text-lg font-semibold">{{ $vehicle->make }} {{ $vehicle->model }}</h3>
                        <p class="text-blue-100">{{ $vehicle->year }} • {{ $vehicle->license_plate }}</p>
                    </div>

                    <!-- Vehicle Details -->
                    <div class="p-6 space-y-4">
                        <!-- Service Information -->
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Last Service</span>
                                <span class="text-sm font-medium">
                                    @if($vehicle->pivot->last_service_date)
                                        {{ \Carbon\Carbon::parse($vehicle->pivot->last_service_date)->format('Y/m/d') }}
                                    @else
                                        Never
                                    @endif
                                </span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Next Service</span>
                                <span class="text-sm font-medium">
                                    @if($vehicle->pivot->next_service_date)
                                        {{ \Carbon\Carbon::parse($vehicle->pivot->next_service_date)->format('Y/m/d') }}
                                    @else
                                        Not scheduled
                                    @endif
                                </span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Last Mileage</span>
                                <span class="text-sm font-medium">
                                    @if($vehicle->pivot->last_service_mileage)
                                        {{ number_format($vehicle->pivot->last_service_mileage) }} km
                                    @else
                                        N/A
                                    @endif
                                </span>
                            </div>
                        </div>

                        <!-- Service Status -->
                        @php
                            $nextService = $vehicle->pivot->next_service_date ? \Carbon\Carbon::parse($vehicle->pivot->next_service_date) : null;
                            $isOverdue = $nextService && $nextService->isPast();
                            $isDueSoon = $nextService && $nextService->diffInDays() <= 7 && !$nextService->isPast();
                        @endphp

                        @if($isOverdue)
                            <div class="p-3 bg-red-50 border border-red-200 rounded-md">
                                <div class="flex items-center">
                                    <svg class="h-5 w-5 text-red-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                    </svg>
                                    <span class="text-sm font-medium text-red-800">Service Overdue</span>
                                </div>
                            </div>
                        @elseif($isDueSoon)
                            <div class="p-3 bg-yellow-50 border border-yellow-200 rounded-md">
                                <div class="flex items-center">
                                    <svg class="h-5 w-5 text-yellow-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                    </svg>
                                    <span class="text-sm font-medium text-yellow-800">Service Due Soon</span>
                                </div>
                            </div>
                        @else
                            <div class="p-3 bg-green-50 border border-green-200 rounded-md">
                                <div class="flex items-center">
                                    <svg class="h-5 w-5 text-green-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="text-sm font-medium text-green-800">Up to Date</span>
                                </div>
                            </div>
                        @endif

                        <!-- Notes -->
                        @if($vehicle->pivot->notes)
                            <div class="p-3 bg-gray-50 border border-gray-200 rounded-md">
                                <p class="text-sm text-gray-700">{{ $vehicle->pivot->notes }}</p>
                            </div>
                        @endif

                        <!-- Actions -->
                        <div class="flex space-x-2 pt-2">
                            <a href="{{ route('customer.job-card-details', ['id' => $vehicle->id]) }}"
                               class="flex-1 text-center px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                                Service History
                            </a>
                            <button onclick="scheduleService({{ $vehicle->id }})"
                                    class="flex-1 text-center px-3 py-2 border border-blue-300 rounded-md text-sm font-medium text-blue-700 bg-blue-50 hover:bg-blue-100">
                                Book Service
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900">No vehicles registered</h3>
                <p class="mt-2 text-gray-600">You haven't registered any vehicles yet. Contact our service station to register your vehicle.</p>
                <div class="mt-6">
                    <a href="tel:+1234567890" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                        <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        Call to Register
                    </a>
                </div>
            </div>
        @endif

        <!-- Service Reminder -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800">Regular Maintenance Reminder</h3>
                    <p class="mt-1 text-sm text-blue-700">
                        Regular vehicle maintenance helps prevent breakdowns and extends your vehicle's lifespan.
                        Schedule your next service appointment today.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function scheduleService(vehicleId) {
    // Implement service scheduling functionality
    alert('Service scheduling will be available soon. Please contact our service station directly.');
}
</script>
@endsection