@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Dashboard Overview
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                </svg>
                {{ now()->format('l, F j, Y') }}
            </div>
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <div class="mr-1.5 h-2 w-2 rounded-full bg-green-400"></div>
                All systems operational
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('job-cards.create') }}" class="enterprise-btn-primary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                </svg>
                New Job Card
            </a>
        </span>
    </div>
@endsection

@section('content')

<!-- Stats -->
<div class="grid-responsive mb-8">
    <!-- Total Revenue -->
    <div class="dashboard-stat">
        <div class="flex items-center">
            <div class="dashboard-stat-icon">
                <div class="metric-icon-blue">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 01-1.21 3.04L9.75 21.75l-4.32-2.16a.75.75 0 01-.375-.65v-1.44zM2.25 18l7.5-7.5M18 13.5v3L9.75 21.75l-1.44-.72a.75.75 0 01-.375-.65v-1.44l7.5-7.5M9 11.25L18 2.25" />
                    </svg>
                </div>
            </div>
            <div class="dashboard-stat-content">
                <dl>
                    <dt class="dashboard-stat-title">Total Revenue</dt>
                    <dd class="flex items-baseline">
                        <div class="dashboard-stat-value">LKR {{ number_format($stats['total_revenue'] ?? 0, 0) }}</div>
                        <div class="dashboard-stat-change-positive">
                            <svg class="h-4 w-4 flex-shrink-0 self-center text-green-500" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 17a.75.75 0 01-.75-.75V5.612L5.29 9.77a.75.75 0 01-1.08-1.04l5.25-5.5a.75.75 0 011.08 0l5.25 5.5a.75.75 0 11-1.08 1.04L10.75 5.612V16.25A.75.75 0 0110 17z" clip-rule="evenodd" />
                            </svg>
                            <span class="sr-only">Increased by</span>
                            12%
                        </div>
                    </dd>
                </dl>
            </div>
        </div>
    </div>

    <!-- Active Jobs -->
    <div class="dashboard-stat">
        <div class="flex items-center">
            <div class="dashboard-stat-icon">
                <div class="metric-icon-orange">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                    </svg>
                </div>
            </div>
            <div class="dashboard-stat-content">
                <dl>
                    <dt class="dashboard-stat-title">Active Jobs</dt>
                    <dd class="flex items-baseline">
                        <div class="dashboard-stat-value">{{ $stats['active_job_cards'] ?? 0 }}</div>
                        <div class="dashboard-stat-change text-orange-600">
                            <svg class="h-4 w-4 flex-shrink-0 self-center text-orange-500" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-13a.75.75 0 00-1.5 0v5c0 .414.336.75.75.75h4a.75.75 0 000-1.5h-3.25V5z" clip-rule="evenodd" />
                            </svg>
                            In Progress
                        </div>
                    </dd>
                </dl>
            </div>
        </div>
    </div>

    <!-- Total Customers -->
    <div class="dashboard-stat">
        <div class="flex items-center">
            <div class="dashboard-stat-icon">
                <div class="metric-icon-green">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                </div>
            </div>
            <div class="dashboard-stat-content">
                <dl>
                    <dt class="dashboard-stat-title">Total Customers</dt>
                    <dd class="flex items-baseline">
                        <div class="dashboard-stat-value">{{ $stats['total_customers'] ?? 0 }}</div>
                        <div class="dashboard-stat-change-positive">
                            <svg class="h-4 w-4 flex-shrink-0 self-center text-green-500" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10 5a3 3 0 11-6 0 3 3 0 016 0zM6 8a2 2 0 11-4 0 2 2 0 014 0zM1.49 15.326a.78.78 0 01-.358-.442 3 3 0 014.308-3.516 6.484 6.484 0 00-1.905 3.959c-.023.222-.014.442.025.654a4.97 4.97 0 01-2.07-.655zM16.44 15.98a4.97 4.97 0 002.07-.654.78.78 0 00.357-.442 3 3 0 00-4.308-3.517 6.484 6.484 0 011.907 3.96 2.32 2.32 0 01-.026.654zM18 8a2 2 0 11-4 0 2 2 0 014 0zM5.304 16.19a.844.844 0 01-.277-.71 5 5 0 019.947 0 .843.843 0 01-.277.71A6.975 6.975 0 0110 18a6.974 6.974 0 01-4.696-1.81z" />
                            </svg>
                            +{{ $stats['new_customers_this_month'] ?? 0 }}
                        </div>
                    </dd>
                </dl>
            </div>
        </div>
    </div>

    <!-- Low Stock -->
    <div class="dashboard-stat {{ ($stats['low_stock_products'] ?? 0) > 0 ? 'ring-2 ring-red-200' : '' }}">
        <div class="flex items-center">
            <div class="dashboard-stat-icon">
                <div class="metric-icon-red">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </div>
            </div>
            <div class="dashboard-stat-content">
                <dl>
                    <dt class="dashboard-stat-title">Low Stock Alert</dt>
                    <dd class="flex items-baseline">
                        <div class="dashboard-stat-value">{{ $stats['low_stock_products'] ?? 0 }}</div>
                        <div class="dashboard-stat-change text-red-600">
                            Items
                        </div>
                    </dd>
                </dl>
            </div>
        </div>
    </div>
</div>

<!-- Main content grid -->
<div class="grid grid-cols-1 gap-6 lg:gap-8 lg:grid-cols-3">
    <!-- Recent Job Cards -->
    <div class="lg:col-span-2">
        <div class="enterprise-card">
            <div class="enterprise-card-header">
                <h3 class="text-lg font-semibold text-gray-900">Recent Job Cards</h3>
                <p class="mt-1 text-sm text-gray-600">Latest service orders and their current status</p>
            </div>
            <div class="enterprise-card-body">
                @if($recent_job_cards && $recent_job_cards->count() > 0)
                    <div class="flow-root">
                        <ul role="list" class="-my-5 divide-y divide-gray-200">
                            @foreach($recent_job_cards->take(5) as $job_card)
                                <li class="py-4">
                                    <div class="flex items-center space-x-4">
                                        <div class="flex-shrink-0">
                                            <div class="h-10 w-10 rounded-lg bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                                <span class="text-sm font-bold text-white">#{{ $job_card->id }}</span>
                                            </div>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-semibold text-gray-900">{{ $job_card->customer->name ?? 'Unknown Customer' }}</p>
                                            <p class="text-sm text-gray-600">
                                                @if($job_card->vehicle)
                                                    {{ $job_card->vehicle->license_plate ?? 'N/A' }} • {{ $job_card->vehicle->make }} {{ $job_card->vehicle->model }}
                                                @else
                                                    No vehicle assigned
                                                @endif
                                            </p>
                                            <p class="text-xs text-gray-500">{{ $job_card->created_at->diffForHumans() }}</p>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium ring-1 ring-inset
                                                @if($job_card->status === 'completed') bg-green-50 text-green-700 ring-green-600/20
                                                @elseif($job_card->status === 'in_progress') bg-orange-50 text-orange-700 ring-orange-600/20
                                                @elseif($job_card->status === 'approved') bg-blue-50 text-blue-700 ring-blue-600/20
                                                @else bg-gray-50 text-gray-700 ring-gray-600/20 @endif">
                                                {{ ucfirst(str_replace('_', ' ', $job_card->status)) }}
                                            </span>
                                            <span class="text-sm font-semibold text-gray-900">LKR {{ number_format($job_card->total_amount, 0) }}</span>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="mt-6">
                        <a href="{{ route('job-cards.index') }}" class="enterprise-btn-secondary w-full justify-center">
                            View all job cards
                        </a>
                    </div>
                @else
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-semibold text-gray-900">No job cards</h3>
                        <p class="mt-1 text-sm text-gray-500">Get started by creating a new job card.</p>
                        <div class="mt-6">
                            <a href="{{ route('job-cards.create') }}" class="enterprise-btn-primary">
                                <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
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

    <!-- Right sidebar -->
    <div class="section-spacing">
        <!-- Today's Performance -->
        <div class="enterprise-card">
            <div class="enterprise-card-header">
                <h3 class="text-lg font-semibold text-gray-900">Today's Performance</h3>
            </div>
            <div class="enterprise-card-body content-spacing">
                <dl class="space-y-4">
                    <div class="flex justify-between">
                        <dt class="text-sm font-medium text-gray-500">Jobs Completed</dt>
                        <dd class="text-sm font-semibold text-gray-900">{{ $stats['today_jobs'] ?? 0 }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm font-medium text-gray-500">Revenue Generated</dt>
                        <dd class="text-sm font-semibold text-gray-900">LKR {{ number_format($stats['today_revenue'] ?? 0, 0) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm font-medium text-gray-500">Pending Jobs</dt>
                        <dd class="text-sm font-semibold text-gray-900">{{ $stats['pending_jobs'] ?? 0 }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="enterprise-card">
            <div class="enterprise-card-header">
                <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
            </div>
            <div class="enterprise-card-body">
                <div class="content-spacing">
                    <a href="{{ route('customers.create') }}" class="flex items-center justify-between rounded-lg border border-gray-200 p-4 hover:bg-gray-50 transition-colors">
                        <div class="flex items-center space-x-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-green-100">
                                <svg class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.674-1.334c.343.061.672.133.99.21m-13.087.704l4.341.58m.682-4.341l.424-.453a6.472 6.472 0 01.682-.453m3.001-.208a5.379 5.379 0 011.271-1.103" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">Add Customer</p>
                                <p class="text-xs text-gray-500">Register new customer</p>
                            </div>
                        </div>
                        <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                        </svg>
                    </a>

                    <a href="{{ route('products.create') }}" class="flex items-center justify-between rounded-lg border border-gray-200 p-4 hover:bg-gray-50 transition-colors">
                        <div class="flex items-center space-x-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-100">
                                <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">Add Product</p>
                                <p class="text-xs text-gray-500">Manage inventory</p>
                            </div>
                        </div>
                        <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                        </svg>
                    </a>

                    @if(($stats['low_stock_products'] ?? 0) > 0)
                        <a href="{{ route('inventory.low-stock') }}" class="flex items-center justify-between rounded-lg border border-red-200 bg-red-50 p-4 hover:bg-red-100 transition-colors">
                            <div class="flex items-center space-x-3">
                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-red-100">
                                    <svg class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-red-900">Check Low Stock</p>
                                    <p class="text-xs text-red-700">{{ $stats['low_stock_products'] }} items need attention</p>
                                </div>
                            </div>
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection