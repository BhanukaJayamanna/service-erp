@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            {{ $vehicle->registration_number }} - {{ $vehicle->make }} {{ $vehicle->model }}
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                </svg>
                Owner: {{ $vehicle->getPrimaryCustomer() ? $vehicle->getPrimaryCustomer()->name : 'No Owner Assigned' }}
            </div>
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5a2.25 2.25 0 002.25-2.25m-18 0v-7.5A2.25 2.25 0 005.25 9h13.5a2.25 2.25 0 002.25 2.25v7.5" />
                </svg>
                Registered: {{ $vehicle->created_at->format('Y/m/d') }}
            </div>
            @if($vehicle->last_service_date)
                <div class="mt-2 flex items-center text-sm text-gray-500">
                    <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z" />
                    </svg>
                    Last Service: {{ \Carbon\Carbon::parse($vehicle->last_service_date)->format('Y/m/d') }}
                </div>
            @endif
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="hidden sm:block">
            <button type="button" onclick="window.print()" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                </svg>
                Print Details
            </button>
        </span>
        
        <span class="ml-3 hidden sm:block">
            <a href="{{ route('job-cards.create', ['vehicle_id' => $vehicle->id]) }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                New Job Card
            </a>
        </span>

        <!-- Dropdown -->
        <div class="relative ml-3 sm:hidden">
            <button type="button" class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:ring-gray-400" id="mobile-menu-button" aria-expanded="false" aria-haspopup="true">
                More
                <svg class="-mr-1 ml-1.5 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>

        <span class="ml-3">
            <a href="{{ route('vehicles.edit', $vehicle->id) }}" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
                Edit
            </a>
        </span>
    </div>
@endsection

@section('content')
<div class="max-w-7xl mx-auto space-y-8">
    <!-- Vehicle Information Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Vehicle Details -->
        <div class="lg:col-span-2">
            <div class="enterprise-card rounded-xl">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Vehicle Details</h3>
                </div>
                <div class="px-6 py-6">
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Registration Number</dt>
                            <dd class="mt-1 text-sm text-gray-900 font-mono text-lg">{{ $vehicle->registration_number }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Make & Model</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $vehicle->make }} {{ $vehicle->model }}</dd>
                        </div>
                        @if($vehicle->year)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Year</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $vehicle->year }}</dd>
                        </div>
                        @endif
                        @if($vehicle->color)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Color</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $vehicle->color }}</dd>
                        </div>
                        @endif
                        @if($vehicle->fuel_type)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Fuel Type</dt>
                            <dd class="mt-1 text-sm text-gray-900 capitalize">{{ $vehicle->fuel_type }}</dd>
                        </div>
                        @endif
                        @if($vehicle->transmission)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Transmission</dt>
                            <dd class="mt-1 text-sm text-gray-900 capitalize">{{ $vehicle->transmission }}</dd>
                        </div>
                        @endif
                        @if($vehicle->engine_capacity)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Engine Capacity</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $vehicle->engine_capacity }} CC</dd>
                        </div>
                        @endif
                        @if($vehicle->current_mileage)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Current Mileage</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ number_format($vehicle->current_mileage) }} KM</dd>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>

            @if($vehicle->engine_number || $vehicle->chassis_number)
            <!-- Technical Information -->
            <div class="enterprise-card rounded-xl mt-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Technical Information</h3>
                </div>
                <div class="px-6 py-6">
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        @if($vehicle->engine_number)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Engine Number</dt>
                            <dd class="mt-1 text-sm text-gray-900 font-mono">{{ $vehicle->engine_number }}</dd>
                        </div>
                        @endif
                        @if($vehicle->chassis_number)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Chassis Number</dt>
                            <dd class="mt-1 text-sm text-gray-900 font-mono">{{ $vehicle->chassis_number }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>
            @endif

            @if($vehicle->notes)
            <!-- Notes -->
            <div class="enterprise-card rounded-xl mt-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Notes</h3>
                </div>
                <div class="px-6 py-6">
                    <p class="text-sm text-gray-900">{{ $vehicle->notes }}</p>
                </div>
            </div>
            @endif

            <!-- Default Materials -->
            <div class="enterprise-card rounded-xl mt-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Default Service Materials</h3>
                    <p class="mt-1 text-sm text-gray-600">Materials commonly used for servicing this vehicle</p>
                </div>
                <div class="px-6 py-6">
                    @if($vehicle->activeDefaultMaterials->count() > 0)
                        <div class="space-y-3">
                            @foreach($vehicle->activeDefaultMaterials as $defaultMaterial)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-3">
                                            <div class="flex-shrink-0">
                                                <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center">
                                                    <svg class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                                    </svg>
                                                </div>
                                            </div>
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">{{ $defaultMaterial->product->name }}</p>
                                                <p class="text-xs text-gray-500">SKU: {{ $defaultMaterial->product->sku }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-900">{{ $defaultMaterial->default_quantity }}</p>
                                        <p class="text-xs text-gray-500">units</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('vehicles.edit', $vehicle->id) }}" class="text-sm text-blue-600 hover:text-blue-500">
                                Edit default materials →
                            </a>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No default materials</h3>
                            <p class="mt-1 text-sm text-gray-500">Add default materials for faster job card creation.</p>
                            <div class="mt-4">
                                <a href="{{ route('vehicles.edit', $vehicle->id) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <svg class="-ml-0.5 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    Add Materials
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="space-y-6">
            <!-- Customer Information -->
            <div class="enterprise-card rounded-xl">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Customer Information</h3>
                </div>
                <div class="px-6 py-6">
                    @if($vehicle->getPrimaryCustomer())
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0">
                                <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                                    <span class="text-sm font-medium text-white">{{ substr($vehicle->getPrimaryCustomer()->name, 0, 1) }}</span>
                                </div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-gray-900">
                                    <a href="{{ route('customers.show', $vehicle->getPrimaryCustomer()->id) }}" class="hover:underline">{{ $vehicle->getPrimaryCustomer()->name }}</a>
                                </p>
                                @if($vehicle->getPrimaryCustomer()->phone)
                                    <p class="text-sm text-gray-500">{{ $vehicle->getPrimaryCustomer()->phone }}</p>
                                @endif
                                @if($vehicle->getPrimaryCustomer()->email)
                                    <p class="text-sm text-gray-500">{{ $vehicle->getPrimaryCustomer()->email }}</p>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No Owner Assigned</h3>
                            <p class="mt-1 text-sm text-gray-500">This vehicle has not been assigned to any customer yet.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Insurance Information -->
            @if($vehicle->insurance_company || $vehicle->insurance_expiry)
            <div class="enterprise-card rounded-xl">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Insurance</h3>
                </div>
                <div class="px-6 py-6">
                    @if($vehicle->insurance_company)
                        <div class="mb-3">
                            <dt class="text-sm font-medium text-gray-500">Insurance Company</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $vehicle->insurance_company }}</dd>
                        </div>
                    @endif
                    @if($vehicle->insurance_expiry)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Expiry Date</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ \Carbon\Carbon::parse($vehicle->insurance_expiry)->format('Y/m/d') }}
                                @if(\Carbon\Carbon::parse($vehicle->insurance_expiry)->isPast())
                                    <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10">Expired</span>
                                @elseif(\Carbon\Carbon::parse($vehicle->insurance_expiry)->diffInDays() <= 30)
                                    <span class="inline-flex items-center rounded-md bg-yellow-50 px-2 py-1 text-xs font-medium text-yellow-800 ring-1 ring-inset ring-yellow-600/20">Expiring Soon</span>
                                @endif
                            </dd>
                        </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Quick Stats -->
            <div class="enterprise-card rounded-xl">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Service Statistics</h3>
                </div>
                <div class="px-6 py-6">
                    <dl class="space-y-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Total Job Cards</dt>
                            <dd class="mt-1 text-2xl font-semibold text-gray-900">{{ $vehicle->jobCards->count() }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Completed Services</dt>
                            <dd class="mt-1 text-2xl font-semibold text-green-600">{{ $vehicle->jobCards->where('status', 'completed')->count() }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Pending Services</dt>
                            <dd class="mt-1 text-2xl font-semibold text-yellow-600">{{ $vehicle->jobCards->whereIn('status', ['pending', 'in_progress'])->count() }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Total Spent</dt>
                            <dd class="mt-1 text-2xl font-semibold text-gray-900">LKR {{ number_format($vehicle->jobCards->where('status', 'completed')->sum('total_amount'), 2) }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Job Cards -->
    <div class="enterprise-card rounded-xl">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">Recent Job Cards</h3>
            <a href="{{ route('job-cards.create', ['vehicle_id' => $vehicle->id]) }}" class="text-sm text-blue-600 hover:text-blue-500">+ Create New Job Card</a>
        </div>
        <div class="overflow-hidden">
            @if($vehicle->jobCards->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Job Card #</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($vehicle->jobCards->take(10) as $jobCard)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <a href="{{ route('job-cards.show', $jobCard->id) }}" class="text-blue-600 hover:text-blue-900">
                                        #{{ $jobCard->job_card_number }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $jobCard->created_at->format('Y/m/d') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $jobCard->service_type ?? 'General Service' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($jobCard->status === 'completed')
                                        <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Completed</span>
                                    @elseif($jobCard->status === 'in_progress')
                                        <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10">In Progress</span>
                                    @elseif($jobCard->status === 'pending')
                                        <span class="inline-flex items-center rounded-md bg-yellow-50 px-2 py-1 text-xs font-medium text-yellow-800 ring-1 ring-inset ring-yellow-600/20">Pending</span>
                                    @else
                                        <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">{{ ucfirst($jobCard->status) }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    LKR {{ number_format($jobCard->total_amount, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('job-cards.show', $jobCard->id) }}" class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                                    @if($jobCard->status !== 'completed')
                                        <a href="{{ route('job-cards.edit', $jobCard->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No job cards yet</h3>
                    <p class="mt-1 text-sm text-gray-500">Get started by creating a new job card for this vehicle.</p>
                    <div class="mt-6">
                        <a href="{{ route('job-cards.create', ['vehicle_id' => $vehicle->id]) }}" class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                            <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                            </svg>
                            New Job Card
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection