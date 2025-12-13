@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Customer Management
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                </svg>
                Comprehensive customer relationship management
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="hidden sm:block">            <a href="{{ route('customer-groups.index') }}" class="enterprise-btn-secondary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                </svg>
                Customer Groups
            </a>
        </span>

        <span class="ml-3 hidden sm:block">            <button @click="importCustomers()" class="enterprise-btn-secondary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                </svg>
                Import CSV
            </button>
        </span>

        <span class="ml-3 hidden sm:block">
            <button @click="exportSelected()" class="enterprise-btn-secondary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                Export Selected
            </button>
        </span>

        <span class="ml-3 hidden sm:block">
            <button @click="sendBulkSms()" :disabled="selectedCustomers.length === 0" 
                    :class="selectedCustomers.length === 0 ? 'opacity-50 cursor-not-allowed' : ''" 
                    class="enterprise-btn-secondary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                </svg>
                Bulk SMS (<span x-text="selectedCustomers.length"></span>)
            </button>
        </span>

        <span class="ml-3">
            <button @click="window.location.href='/customers/create'" class="enterprise-btn-primary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add Customer
            </button>
        </span>
    </div>
@endsection

@section('content')
<div x-data="customersIndex()" class="section-spacing">
    <!-- Statistics Cards -->
    <div class="grid-responsive">
        <!-- Total Customers -->
        <div class="dashboard-stat">
            <div class="flex items-center">
                <div class="dashboard-stat-icon">
                    <div class="metric-icon-blue">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
                <div class="dashboard-stat-content">
                    <dl>
                        <dt class="dashboard-stat-title">Total Customers</dt>
                        <dd class="flex items-baseline">
                            <div class="dashboard-stat-value">{{ $stats['total_customers'] ?? 0 }}</div>
                            @if(($stats['total_customers'] ?? 0) > 0)
                            <div class="dashboard-stat-change-positive">
                                <svg class="self-center flex-shrink-0 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                </svg>
                                Active
                            </div>
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Active Services -->
        <div class="enterprise-card rounded-xl">
            <div class="px-5 py-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-10 w-10 rounded-md bg-green-500 text-white">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Active Job Cards</dt>
                            <dd class="text-2xl font-semibold text-gray-900">{{ $stats['active_job_cards'] ?? 0 }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Average Spend -->
        <div class="enterprise-card rounded-xl">
            <div class="px-5 py-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-10 w-10 rounded-md bg-yellow-500 text-white">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Avg. Customer Value</dt>
                            <dd class="text-2xl font-semibold text-gray-900">LKR {{ number_format($stats['avg_customer_value'] ?? 0, 2) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Satisfaction -->
        <div class="enterprise-card rounded-xl">
            <div class="px-5 py-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-10 w-10 rounded-md bg-purple-500 text-white">
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Satisfaction Rating</dt>
                            <dd class="text-2xl font-semibold text-gray-900">
                                @if(($stats['satisfaction_rating'] ?? 0) > 0)
                                    {{ number_format($stats['satisfaction_rating'], 1) }}/5
                                @else
                                    No ratings yet
                                @endif
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="enterprise-card">
        <div class="enterprise-card-body">
            <div class="grid-responsive-3 gap-4">
                <!-- Search -->
                <div class="lg:col-span-2">
                    <label for="search" class="sr-only">Search customers</label>
                    <div class="search-box">
                        <div class="search-icon">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input x-model="filters.search" 
                               @input.debounce.300ms="filterCustomers()"
                               id="search" 
                               type="text" 
                               placeholder="Search by name, phone, email, or vehicle..." 
                               class="search-input">
                    </div>
                </div>

                <!-- Status Filter -->
                <div>
                    <select x-model="filters.status" @change="filterCustomers()" 
                            class="enterprise-select">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="vip">VIP</option>
                        <option value="blocked">Blocked</option>
                    </select>
                </div>

                <!-- Sort By -->
                <div>
                    <select x-model="filters.sort" @change="filterCustomers()" 
                            class="enterprise-select">
                        <option value="name">Sort by Name</option>
                        <option value="created_at">Recent First</option>
                        <option value="last_service">Last Service</option>
                        <option value="total_spent">Total Spent</option>
                        <option value="job_count">Most Jobs</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Actions Bar -->
    <div x-show="selectedCustomers.length > 0" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="transform opacity-0 translate-y-1"
         x-transition:enter-end="transform opacity-0 translate-y-0"
         class="enterprise-card rounded-xl border-blue-200 bg-blue-50">
        <div class="px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <span class="text-sm font-medium text-blue-900">
                        <span x-text="selectedCustomers.length"></span> customer(s) selected
                    </span>
                </div>
                <div class="flex space-x-3">
                    <button @click="sendBulkSms()" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded text-blue-700 bg-blue-100 hover:bg-blue-200">
                        <svg class="mr-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        Send SMS
                    </button>
                    <button @click="exportSelected()" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded text-blue-700 bg-blue-100 hover:bg-blue-200">
                        <svg class="mr-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Export
                    </button>
                    <button @click="clearSelection()" class="inline-flex items-center px-3 py-1.5 border border-gray-300 text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50">
                        Clear
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Customers Table -->
    <div class="enterprise-card rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">
                    Customer Directory 
                    <span class="text-sm font-normal text-gray-500">
                        (<span x-text="filteredCustomers.length"></span> of {{ count($customers ?? []) }})
                    </span>
                </h3>
                <div class="flex space-x-2">
                    <button @click="toggleView()" class="inline-flex items-center px-3 py-1.5 border border-gray-300 shadow-sm text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50">
                        <svg x-show="viewMode === 'table'" class="mr-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <svg x-show="viewMode === 'grid'" class="mr-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                        </svg>
                        <span x-text="viewMode === 'table' ? 'Grid View' : 'Table View'"></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Table View -->
        <div x-show="viewMode === 'table'" class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left">
                            <input type="checkbox" @change="toggleAllSelection($event.target.checked)" 
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Group</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vehicles</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Spent</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Service</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @if(isset($customers) && count($customers) > 0)
                        @foreach($customers as $customer)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <input type="checkbox" value="{{ $customer->id ?? '' }}" 
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center text-white font-semibold text-sm">
                                                {{ substr($customer->name ?? 'C', 0, 1) }}
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $customer->name ?? 'Unknown' }}</div>
                                            <div class="text-sm text-gray-500">ID: #{{ $customer->customer_id ?? $customer->id ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($customer->group)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium text-white" 
                                              style="background-color: {{ $customer->group->color }}">
                                            {{ $customer->group->name }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            No Group
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $customer->phone ?? '' }}</div>
                                    <div class="text-sm text-gray-500">{{ $customer->email ?? '' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        {{ $customer->vehicles->count() }} vehicle(s)
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        @if($customer->vehicles->count() > 0)
                                            {{ $customer->vehicles->first()->make }} {{ $customer->vehicles->first()->model }}
                                        @else
                                            No vehicles
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                        {{ (($customer->status ?? 'active') === 'active') ? 'bg-green-100 text-green-800' : 
                                           ((($customer->status ?? 'active') === 'inactive') ? 'bg-yellow-100 text-yellow-800' : 
                                           ((($customer->status ?? 'active') === 'vip') ? 'bg-purple-100 text-purple-800' : 
                                           'bg-red-100 text-red-800')) }}">
                                        {{ ucfirst($customer->status ?? 'Active') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    LKR {{ number_format($customer->total_spent ?? 0) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $customer->last_service_date ?? 'Never' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                    <a href="{{ isset($customer->id) ? '/customers/' . $customer->id : '#' }}" class="text-blue-600 hover:text-blue-900">View</a>
                                    <a href="{{ isset($customer->id) ? '/customers/' . $customer->id . '/edit' : '#' }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                    <a href="{{ isset($customer->id) ? '/job-cards/create?customer_id=' . $customer->id : '#' }}" class="text-green-600 hover:text-green-900">Service</a>
                                    @if(Auth::user()->isAdmin())
                                        <form method="POST" action="{{ route('customers.destroy', $customer) }}" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this customer? This action cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No customers found</h3>
                                <p class="mt-1 text-sm text-gray-500">Start by adding your first customer to the system.</p>
                                <div class="mt-6">
                                    <a href="/customers/create" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                        <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                        Add Customer
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Grid View -->
        <div x-show="viewMode === 'grid'" class="p-6">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @if(isset($customers) && count($customers) > 0)
                    @foreach($customers as $customer)
                        <div class="relative group bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition-shadow duration-200">
                            <div class="absolute top-3 right-3">
                                <input type="checkbox" value="{{ $customer->id ?? '' }}" 
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            </div>
                            <div class="p-6">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div class="h-12 w-12 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center text-white font-semibold">
                                            {{ substr($customer->name ?? 'C', 0, 1) }}
                                        </div>
                                    </div>
                                    <div class="ml-4 flex-1 min-w-0">
                                        <h3 class="text-lg font-medium text-gray-900 truncate">{{ $customer->name ?? 'Unknown' }}</h3>
                                        <p class="text-sm text-gray-500">#{{ $customer->customer_id ?? $customer->id ?? '' }}</p>
                                    </div>
                                </div>
                                <div class="mt-4 space-y-2">
                                    <div class="flex items-center text-sm text-gray-500">
                                        <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                        <span>{{ $customer->phone ?? 'No phone' }}</span>
                                    </div>
                                    <div class="flex items-center text-sm text-gray-500">
                                        <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                        <span>{{ $customer->vehicles->count() }} vehicles</span>
                                    </div>
                                </div>
                                <div class="mt-4 flex items-center justify-between">
                                    <div>
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                            {{ (($customer->status ?? 'active') === 'active') ? 'bg-green-100 text-green-800' : 
                                               ((($customer->status ?? 'active') === 'inactive') ? 'bg-yellow-100 text-yellow-800' : 
                                               ((($customer->status ?? 'active') === 'vip') ? 'bg-purple-100 text-purple-800' : 
                                               'bg-red-100 text-red-800')) }}">
                                            {{ ucfirst($customer->status ?? 'Active') }}
                                        </span>
                                    </div>
                                    <div class="text-sm font-medium text-gray-900">
                                        LKR {{ number_format($customer->total_spent ?? 0) }}
                                    </div>
                                </div>
                                <div class="mt-4 flex space-x-2">
                                    <a href="{{ isset($customer->id) ? '/customers/' . $customer->id : '#' }}" 
                                       class="flex-1 bg-blue-600 text-white text-xs font-medium px-3 py-2 rounded hover:bg-blue-700 text-center">
                                        View
                                    </a>
                                    <a href="{{ isset($customer->id) ? '/job-cards/create?customer_id=' . $customer->id : '#' }}" 
                                       class="flex-1 bg-green-600 text-white text-xs font-medium px-3 py-2 rounded hover:bg-green-700 text-center">
                                        Service
                                    </a>
                                    @if(Auth::user()->isAdmin())
                                        <form method="POST" action="{{ route('customers.destroy', $customer) }}" class="flex-1" onsubmit="return confirm('Are you sure you want to delete this customer? This action cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-full bg-red-600 text-white text-xs font-medium px-3 py-2 rounded hover:bg-red-700">Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-span-full text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No customers found</h3>
                        <p class="mt-1 text-sm text-gray-500">Start by adding your first customer to the system.</p>
                        <div class="mt-6">
                            <a href="/customers/create" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                Add Customer
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function customersIndex() {
    return {
        customers: @json($customers ?? []),
        filteredCustomers: [],
        selectedCustomers: [],
        viewMode: 'table',
        
        filters: {
            search: '',
            status: '',
            sort: 'name'
        },

        init() {
            this.filteredCustomers = [...this.customers];
        },

        filterCustomers() {
            let filtered = [...this.customers];

            // Search filter
            if (this.filters.search) {
                const search = this.filters.search.toLowerCase();
                filtered = filtered.filter(customer => 
                    customer.name?.toLowerCase().includes(search) ||
                    customer.phone?.includes(search) ||
                    customer.email?.toLowerCase().includes(search)
                );
            }

            // Status filter
            if (this.filters.status) {
                filtered = filtered.filter(customer => 
                    (customer.status || 'active') === this.filters.status
                );
            }

            // Sort
            filtered.sort((a, b) => {
                switch (this.filters.sort) {
                    case 'name':
                        return (a.name || '').localeCompare(b.name || '');
                    case 'created_at':
                        return new Date(b.created_at) - new Date(a.created_at);
                    default:
                        return 0;
                }
            });

            this.filteredCustomers = filtered;
        },

        toggleView() {
            this.viewMode = this.viewMode === 'table' ? 'grid' : 'table';
        },

        toggleAllSelection(checked) {
            if (checked) {
                this.selectedCustomers = [...this.filteredCustomers.map(c => c.id)];
            } else {
                this.selectedCustomers = [];
            }
        },

        clearSelection() {
            this.selectedCustomers = [];
            document.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = false);
        },

        sendBulkSms() {
            if (this.selectedCustomers.length === 0) {
                alert('Please select customers first');
                return;
            }
            window.location.href = `/sms/compose?customers=${this.selectedCustomers.join(',')}`;
        },

        exportSelected() {
            if (this.selectedCustomers.length === 0) {
                window.location.href = '/customers/export';
            } else {
                window.location.href = `/customers/export?ids=${this.selectedCustomers.join(',')}`;
            }
        },

        importCustomers() {
            window.location.href = '/customers/import';
        }
    }
}
</script>
@endsection