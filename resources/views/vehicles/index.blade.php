@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Vehicle Management
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m6.75 4.5v-3a1.5 1.5 0 011.5-1.5h3a1.5 1.5 0 011.5 1.5v3m-6 0a1.5 1.5 0 001.5 1.5h3a1.5 1.5 0 001.5-1.5m-6 0h6" />
                </svg>
                Vehicle Registration & Management
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('vehicles.create') }}" class="enterprise-btn-primary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                </svg>
                Add Vehicle
            </a>
        </span>
    </div>
@endsection

@section('content')
<!-- Search and Filters -->
<div class="enterprise-card mb-8">
    <div class="enterprise-card-header">
        <h3 class="text-lg font-semibold text-gray-900">Search & Filters</h3>
        <p class="mt-1 text-sm text-gray-600">Find vehicles using advanced search options</p>
    </div>
    <div class="enterprise-card-body">
        <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <div class="sm:col-span-2">
                <label for="search" class="enterprise-label">Search Vehicles</label>
                <div class="search-box">
                    <input type="text" 
                           id="search" 
                           name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Search by registration, make, model..."
                           class="search-input">
                    <div class="search-icon">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div>
                <label for="make" class="enterprise-label">Make</label>
                <select id="make" name="make" class="enterprise-select">
                    <option value="">All Makes</option>
                    <option value="Maruti Suzuki" {{ request('make') === 'Maruti Suzuki' ? 'selected' : '' }}>Maruti Suzuki</option>
                    <option value="Hyundai" {{ request('make') === 'Hyundai' ? 'selected' : '' }}>Hyundai</option>
                    <option value="Tata" {{ request('make') === 'Tata' ? 'selected' : '' }}>Tata</option>
                    <option value="Mahindra" {{ request('make') === 'Mahindra' ? 'selected' : '' }}>Mahindra</option>
                    <option value="Honda" {{ request('make') === 'Honda' ? 'selected' : '' }}>Honda</option>
                    <option value="Toyota" {{ request('make') === 'Toyota' ? 'selected' : '' }}>Toyota</option>
                    <option value="Ford" {{ request('make') === 'Ford' ? 'selected' : '' }}>Ford</option>
                </select>
            </div>

            <div>
                <label for="fuel_type" class="enterprise-label">Fuel Type</label>
                <select id="fuel_type" name="fuel_type" class="enterprise-select">
                    <option value="">All Types</option>
                    <option value="petrol" {{ request('fuel_type') === 'petrol' ? 'selected' : '' }}>Petrol</option>
                    <option value="diesel" {{ request('fuel_type') === 'diesel' ? 'selected' : '' }}>Diesel</option>
                    <option value="cng" {{ request('fuel_type') === 'cng' ? 'selected' : '' }}>CNG</option>
                    <option value="electric" {{ request('fuel_type') === 'electric' ? 'selected' : '' }}>Electric</option>
                    <option value="hybrid" {{ request('fuel_type') === 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit" class="enterprise-btn-primary w-full">
                    <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                    Search
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Quick Stats -->
<div class="grid-responsive mb-8">
    <div class="dashboard-stat">
        <div class="flex items-center">
            <div class="dashboard-stat-icon">
                <div class="metric-icon-blue">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m6.75 4.5v-3a1.5 1.5 0 011.5-1.5h3a1.5 1.5 0 011.5 1.5v3m-6 0a1.5 1.5 0 001.5 1.5h3a1.5 1.5 0 001.5-1.5m-6 0h6" />
                    </svg>
                </div>
            </div>
            <div class="dashboard-stat-content">
                <dt class="dashboard-stat-title">Total Vehicles</dt>
                <dd class="dashboard-stat-value">{{ number_format($vehicles->total()) }}</dd>
            </div>
        </div>
    </div>

    <div class="dashboard-stat">
        <div class="flex items-center">
            <div class="dashboard-stat-icon">
                <div class="metric-icon-green">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="dashboard-stat-content">
                <dt class="dashboard-stat-title">Active Vehicles</dt>
                <dd class="dashboard-stat-value">{{ $stats['active_vehicles'] ?? 0 }}</dd>
            </div>
        </div>
    </div>

    <div class="dashboard-stat">
        <div class="flex items-center">
            <div class="dashboard-stat-icon">
                <div class="metric-icon-orange">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </div>
            </div>
            <div class="dashboard-stat-content">
                <dt class="dashboard-stat-title">Service Due</dt>
                <dd class="dashboard-stat-value">{{ $stats['service_due'] ?? 0 }}</dd>
            </div>
        </div>
    </div>

    <div class="dashboard-stat">
        <div class="flex items-center">
            <div class="dashboard-stat-icon">
                <div class="metric-icon-purple">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5a2.25 2.25 0 002.25-2.25m-18 0v-7.5A2.25 2.25 0 005.25 9h13.5a2.25 2.25 0 002.25 2.25v7.5" />
                    </svg>
                </div>
            </div>
            <div class="dashboard-stat-content">
                <dt class="dashboard-stat-title">This Month</dt>
                <dd class="dashboard-stat-value">{{ $stats['new_this_month'] ?? 0 }}</dd>
            </div>
        </div>
    </div>
</div>

<!-- Vehicles Table -->
<div class="enterprise-card">
    <div class="enterprise-card-header">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Registered Vehicles</h3>
            <div class="flex items-center space-x-2">
                <span class="text-sm text-gray-500">{{ $vehicles->firstItem() }}-{{ $vehicles->lastItem() }} of {{ $vehicles->total() }}</span>
            </div>
        </div>
    </div>

    @if($vehicles->count() > 0)
    <div class="overflow-x-auto">
        <table class="enterprise-table">
            <thead class="enterprise-table-header">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vehicle Details</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Owner</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service Info</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="enterprise-table-body">
                @foreach($vehicles as $vehicle)
                <tr class="enterprise-table-row">
                    <td class="enterprise-table-cell">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-12 w-12">
                                <div class="h-12 w-12 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m6.75 4.5v-3a1.5 1.5 0 011.5-1.5h3a1.5 1.5 0 011.5 1.5v3m-6 0a1.5 1.5 0 001.5 1.5h3a1.5 1.5 0 001.5-1.5m-6 0h6" />
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">{{ $vehicle->make }} {{ $vehicle->model }}</div>
                                <div class="text-sm text-gray-500">{{ $vehicle->license_plate }}</div>
                                <div class="text-xs text-gray-400">{{ $vehicle->year ?? 'Year N/A' }} • {{ ucfirst($vehicle->fuel_type ?? 'Unknown') }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="enterprise-table-cell">
                        @if($vehicle->customers->count() > 0)
                            <div class="text-sm text-gray-900">{{ $vehicle->customers->first()->name }}</div>
                            <div class="text-sm text-gray-500">{{ $vehicle->customers->first()->phone }}</div>
                            @if($vehicle->customers->count() > 1)
                                <div class="text-xs text-gray-400">+{{ $vehicle->customers->count() - 1 }} more</div>
                            @endif
                        @else
                            <div class="text-sm text-gray-400">No owner</div>
                        @endif
                    </td>
                    <td class="enterprise-table-cell">
                        <div class="text-sm text-gray-900">
                            Last Service: 
                            @if($vehicle->jobCards->count() > 0)
                                {{ $vehicle->jobCards->first()->completed_at ? $vehicle->jobCards->first()->completed_at->format('M j, Y') : 'In Progress' }}
                            @else
                                <span class="text-gray-400">Never</span>
                            @endif
                        </div>
                        <div class="text-sm text-gray-500">
                            Total Jobs: {{ $vehicle->jobCards->count() }}
                        </div>
                    </td>
                    <td class="enterprise-table-cell">
                        @if($vehicle->service_due_soon)
                            <span class="status-badge-warning">
                                Service Due
                            </span>
                        @else
                            <span class="status-badge-success">
                                Good
                            </span>
                        @endif
                    </td>
                    <td class="enterprise-table-cell text-sm font-medium space-x-2">
                        <a href="{{ route('vehicles.show', $vehicle) }}" class="text-blue-600 hover:text-blue-900">View</a>
                        <a href="{{ route('vehicles.edit', $vehicle) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                        <a href="{{ route('job-cards.create', ['vehicle_id' => $vehicle->id]) }}" class="text-green-600 hover:text-green-900">Service</a>
                        @if(Auth::user()->isAdmin())
                            <form method="POST" action="{{ route('vehicles.destroy', $vehicle) }}" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this vehicle? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
        <div class="flex-1 flex justify-between sm:hidden">
            @if($vehicles->onFirstPage())
                <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-500 bg-white cursor-not-allowed">
                    Previous
                </span>
            @else
                <a href="{{ $vehicles->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Previous
                </a>
            @endif

            @if($vehicles->hasMorePages())
                <a href="{{ $vehicles->nextPageUrl() }}" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Next
                </a>
            @else
                <span class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-500 bg-white cursor-not-allowed">
                    Next
                </span>
            @endif
        </div>
        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-gray-700">
                    Showing <span class="font-medium">{{ $vehicles->firstItem() }}</span> to <span class="font-medium">{{ $vehicles->lastItem() }}</span> of <span class="font-medium">{{ $vehicles->total() }}</span> results
                </p>
            </div>
            <div>
                {{ $vehicles->links() }}
            </div>
        </div>
    </div>

    @else
    <div class="text-center py-12">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m6.75 4.5v-3a1.5 1.5 0 011.5-1.5h3a1.5 1.5 0 011.5 1.5v3m-6 0a1.5 1.5 0 001.5 1.5h3a1.5 1.5 0 001.5-1.5m-6 0h6" />
        </svg>
        <h3 class="mt-2 text-sm font-semibold text-gray-900">No vehicles found</h3>
        <p class="mt-1 text-sm text-gray-500">Get started by registering a new vehicle.</p>
        <div class="mt-6">
            <a href="{{ route('vehicles.create') }}" class="enterprise-btn-primary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                </svg>
                Add Vehicle
            </a>
        </div>
    </div>
    @endif
</div>
@endsection