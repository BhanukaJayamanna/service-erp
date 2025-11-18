@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Service Station Dashboard
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                </svg>
                Real-time business intelligence and performance analytics
            </div>
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Last updated: {{ now()->format('M d, Y H:i') }}
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="hidden sm:block">
            <button @click="refreshDashboard()" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                </svg>
                Refresh Data
            </button>
        </span>

        <span class="ml-3 hidden sm:block">
            <button @click="exportReport()" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                Export Report
            </button>
        </span>

        <span class="ml-3 hidden sm:block">
            <button @click="customizeView()" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Customize
            </button>
        </span>

        <span class="ml-3">
            <button @click="quickActions()" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                </svg>
                Quick Actions
            </button>
        </span>
    </div>
@endsection

@section('content')
<div x-data="dashboard()" class="space-y-8">
    <!-- Time Period Selector -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <select x-model="selectedPeriod" @change="updateDashboard()" 
                    class="block px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <option value="today">Today</option>
                <option value="week">This Week</option>
                <option value="month" selected>This Month</option>
                <option value="quarter">This Quarter</option>
                <option value="year">This Year</option>
                <option value="custom">Custom Range</option>
            </select>
            
            <div x-show="selectedPeriod === 'custom'" x-collapse class="flex items-center space-x-2">
                <input type="date" x-model="customDateFrom" @change="updateDashboard()"
                       class="block px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <span class="text-gray-500">to</span>
                <input type="date" x-model="customDateTo" @change="updateDashboard()"
                       class="block px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>
        </div>
        
        <div class="flex items-center space-x-2 text-sm text-gray-500">
            <div class="flex items-center">
                <div class="h-3 w-3 bg-green-400 rounded-full mr-2"></div>
                System Online
            </div>
            <div class="h-4 w-px bg-gray-300"></div>
            <div>Auto-refresh: <span x-text="autoRefresh ? 'ON' : 'OFF'"></span></div>
            <button @click="toggleAutoRefresh()" class="text-blue-600 hover:text-blue-800">
                <span x-text="autoRefresh ? 'Disable' : 'Enable'"></span>
            </button>
        </div>
    </div>

    <!-- Key Performance Indicators -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Total Revenue -->
        <div class="enterprise-card rounded-xl">
            <div class="px-5 py-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-10 w-10 rounded-md bg-green-500 text-white">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Revenue</dt>
                            <dd class="flex items-baseline">
                                <div class="text-2xl font-semibold text-gray-900" x-text="formatCurrency(kpis.revenue)"></div>
                                <div class="ml-2 flex items-baseline text-sm font-semibold" 
                                     :class="kpis.revenue_growth >= 0 ? 'text-green-600' : 'text-red-600'">
                                    <svg x-show="kpis.revenue_growth >= 0" class="self-center flex-shrink-0 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    <svg x-show="kpis.revenue_growth < 0" class="self-center flex-shrink-0 h-5 w-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    <span x-text="Math.abs(kpis.revenue_growth) + '%'"></span>
                                </div>
                            </dd>
                        </dl>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="text-xs text-gray-500">
                        Target: <span x-text="formatCurrency(kpis.revenue_target)"></span>
                    </div>
                    <div class="mt-1 w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-600 h-2 rounded-full" 
                             :style="`width: ${Math.min((kpis.revenue / kpis.revenue_target) * 100, 100)}%`"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Job Cards -->
        <div class="enterprise-card rounded-xl">
            <div class="px-5 py-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-10 w-10 rounded-md bg-blue-500 text-white">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Active Jobs</dt>
                            <dd class="flex items-baseline">
                                <div class="text-2xl font-semibold text-gray-900" x-text="kpis.active_jobs"></div>
                                <div class="ml-2 flex items-baseline text-sm font-semibold text-gray-600">
                                    <span x-text="kpis.pending_jobs + ' pending'"></span>
                                </div>
                            </dd>
                        </dl>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="text-xs text-gray-500 space-x-4">
                        <span class="flex items-center">
                            <div class="w-2 h-2 bg-yellow-400 rounded-full mr-1"></div>
                            In Progress: <span x-text="kpis.in_progress_jobs"></span>
                        </span>
                        <span class="flex items-center">
                            <div class="w-2 h-2 bg-green-400 rounded-full mr-1"></div>
                            Completed Today: <span x-text="kpis.completed_today"></span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Satisfaction -->
        <div class="enterprise-card rounded-xl">
            <div class="px-5 py-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-10 w-10 rounded-md bg-yellow-500 text-white">
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Customer Rating</dt>
                            <dd class="flex items-baseline">
                                <div class="text-2xl font-semibold text-gray-900" x-text="kpis.customer_rating"></div>
                                <div class="ml-2 text-sm text-gray-500">/5.0</div>
                            </dd>
                        </dl>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="flex items-center">
                        <div class="flex-1">
                            <div class="flex justify-between text-xs text-gray-500 mb-1">
                                <span>Satisfaction Score</span>
                                <span x-text="kpis.customer_rating * 20 + '%'"></span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-yellow-500 h-2 rounded-full" 
                                     :style="`width: ${kpis.customer_rating * 20}%`"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Inventory Alert -->
        <div class="enterprise-card rounded-xl">
            <div class="px-5 py-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-10 w-10 rounded-md bg-red-500 text-white">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Low Stock Items</dt>
                            <dd class="flex items-baseline">
                                <div class="text-2xl font-semibold text-gray-900" x-text="kpis.low_stock_items"></div>
                                <div class="ml-2 flex items-baseline text-sm font-semibold text-red-600">
                                    <span>items</span>
                                </div>
                            </dd>
                        </dl>
                    </div>
                </div>
                <div class="mt-3">
                    <button @click="viewInventory()" class="text-xs text-blue-600 hover:text-blue-800 font-medium">
                        View Inventory Details →
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3 lg:grid-cols-6">
        <div class="enterprise-card rounded-lg p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-900" x-text="kpis.total_customers"></p>
                    <p class="text-xs text-gray-500">Total Customers</p>
                </div>
            </div>
        </div>

        <div class="enterprise-card rounded-lg p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-900" x-text="kpis.total_vehicles"></p>
                    <p class="text-xs text-gray-500">Registered Vehicles</p>
                </div>
            </div>
        </div>

        <div class="enterprise-card rounded-lg p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-900" x-text="kpis.total_employees"></p>
                    <p class="text-xs text-gray-500">Team Members</p>
                </div>
            </div>
        </div>

        <div class="enterprise-card rounded-lg p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-900" x-text="kpis.total_products"></p>
                    <p class="text-xs text-gray-500">Products & Parts</p>
                </div>
            </div>
        </div>

        <div class="enterprise-card rounded-lg p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m6.75 4.5v-3a1.5 1.5 0 011.5-1.5h3a1.5 1.5 0 011.5 1.5v3m-6 0a1.5 1.5 0 001.5 1.5h3a1.5 1.5 0 001.5-1.5m-6 0h6" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-900" x-text="kpis.active_suppliers"></p>
                    <p class="text-xs text-gray-500">Active Suppliers</p>
                </div>
            </div>
        </div>

        <div class="enterprise-card rounded-lg p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-900" x-text="kpis.sms_sent_today"></p>
                    <p class="text-xs text-gray-500">SMS Sent Today</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Analytics -->
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
        <!-- Revenue Chart -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Revenue Trend</h3>
                    <select x-model="revenueChartPeriod" @change="updateRevenueChart()" 
                            class="text-sm border-gray-300 rounded-md">
                        <option value="7days">Last 7 Days</option>
                        <option value="30days">Last 30 Days</option>
                        <option value="12months">Last 12 Months</option>
                    </select>
                </div>
            </div>
            <div class="p-6">
                <div class="h-64 flex items-end justify-between space-x-2">
                    <template x-for="(value, index) in revenueData" :key="index">
                        <div class="flex flex-col items-center space-y-2">
                            <div class="bg-blue-500 rounded-t" 
                                 :style="`height: ${(value / Math.max(...revenueData)) * 200}px; width: 20px`"
                                 :title="`LKR ${value.toLocaleString()}`"></div>
                            <span class="text-xs text-gray-500" x-text="revenueLabels[index]"></span>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Service Performance -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Service Performance</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <template x-for="service in servicePerformance" :key="service.name">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-gray-700" x-text="service.name"></span>
                                <span class="text-sm text-gray-500" x-text="service.count + ' jobs'"></span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="h-3 rounded-full" 
                                     :class="service.color"
                                     :style="`width: ${(service.count / Math.max(...servicePerformance.map(s => s.count))) * 100}%`"></div>
                            </div>
                            <div class="flex items-center justify-between mt-1">
                                <span class="text-xs text-gray-500" x-text="`Avg: LKR ${service.avgRevenue.toLocaleString()}`"></span>
                                <span class="text-xs text-gray-500" x-text="`${service.efficiency}% efficiency`"></span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities and Alerts -->
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
        <!-- Recent Activities -->
        <div class="lg:col-span-2 enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Recent Activities</h3>
            </div>
            <div class="p-6">
                <div class="flow-root">
                    <ul class="-mb-8">
                        <template x-for="(activity, index) in recentActivities" :key="index">
                            <li>
                                <div class="relative pb-8" x-show="index < recentActivities.length - 1">
                                    <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200"></span>
                                </div>
                                <div class="relative flex space-x-3">
                                    <div>
                                        <span class="h-8 w-8 rounded-full flex items-center justify-center ring-8 ring-white"
                                              :class="activity.iconBg">
                                            <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="activity.iconPath" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                        <div>
                                            <p class="text-sm text-gray-500" x-html="activity.description"></p>
                                        </div>
                                        <div class="text-right text-sm whitespace-nowrap text-gray-500">
                                            <span x-text="activity.time"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>
        </div>

        <!-- System Alerts -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">System Alerts</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <template x-for="alert in systemAlerts" :key="alert.id">
                        <div class="p-3 rounded-lg border" :class="alert.bgColor">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5" :class="alert.iconColor" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" :d="alert.iconPath" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3 flex-1">
                                    <p class="text-sm font-medium" :class="alert.textColor" x-text="alert.title"></p>
                                    <p class="text-xs" :class="alert.textColor + ' opacity-75'" x-text="alert.message"></p>
                                </div>
                                <div class="ml-4">
                                    <button @click="dismissAlert(alert.id)" class="text-xs" :class="alert.textColor + ' hover:opacity-75'">
                                        Dismiss
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                    
                    <div x-show="systemAlerts.length === 0" class="text-center py-4">
                        <svg class="mx-auto h-8 w-8 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="mt-2 text-sm text-gray-500">All systems operational</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Action Cards -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <button @click="createJobCard()" class="enterprise-card rounded-xl p-6 text-left hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-500 text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                    </div>
                </div>
                <div class="ml-5">
                    <h3 class="text-lg font-medium text-gray-900">New Job Card</h3>
                    <p class="text-sm text-gray-500">Create a new service job</p>
                </div>
            </div>
        </button>

        <button @click="addCustomer()" class="enterprise-card rounded-xl p-6 text-left hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="flex items-center justify-center h-12 w-12 rounded-md bg-green-500 text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </div>
                </div>
                <div class="ml-5">
                    <h3 class="text-lg font-medium text-gray-900">Add Customer</h3>
                    <p class="text-sm text-gray-500">Register new customer</p>
                </div>
            </div>
        </button>

        <button @click="manageInventory()" class="enterprise-card rounded-xl p-6 text-left hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="flex items-center justify-center h-12 w-12 rounded-md bg-yellow-500 text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                        </svg>
                    </div>
                </div>
                <div class="ml-5">
                    <h3 class="text-lg font-medium text-gray-900">Inventory</h3>
                    <p class="text-sm text-gray-500">Manage stock levels</p>
                </div>
            </div>
        </button>

        <button @click="viewReports()" class="enterprise-card rounded-xl p-6 text-left hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="flex items-center justify-center h-12 w-12 rounded-md bg-purple-500 text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
                <div class="ml-5">
                    <h3 class="text-lg font-medium text-gray-900">Reports</h3>
                    <p class="text-sm text-gray-500">Business analytics</p>
                </div>
            </div>
        </button>
    </div>
</div>

<script>
function dashboard() {
    return {
        selectedPeriod: 'month',
        customDateFrom: '',
        customDateTo: '',
        autoRefresh: true,
        refreshInterval: null,
        revenueChartPeriod: '30days',
        
        kpis: {
            revenue: 285000,
            revenue_growth: 12.5,
            revenue_target: 300000,
            active_jobs: 23,
            pending_jobs: 8,
            in_progress_jobs: 15,
            completed_today: 12,
            customer_rating: 4.7,
            low_stock_items: 5,
            total_customers: 342,
            total_vehicles: 487,
            total_employees: 12,
            total_products: 1205,
            active_suppliers: 18,
            sms_sent_today: 45
        },

        revenueData: [45000, 52000, 48000, 61000, 55000, 67000, 72000],
        revenueLabels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],

        servicePerformance: [
            { name: 'Oil Change', count: 45, avgRevenue: 1200, efficiency: 95, color: 'bg-blue-500' },
            { name: 'Brake Service', count: 32, avgRevenue: 3500, efficiency: 89, color: 'bg-green-500' },
            { name: 'AC Service', count: 28, avgRevenue: 2800, efficiency: 92, color: 'bg-yellow-500' },
            { name: 'General Service', count: 67, avgRevenue: 4200, efficiency: 87, color: 'bg-purple-500' },
            { name: 'Tire Service', count: 21, avgRevenue: 5500, efficiency: 91, color: 'bg-indigo-500' }
        ],

        recentActivities: [
            {
                description: '<strong>John Doe</strong> completed oil change for <strong>KA-01-AB-1234</strong>',
                time: '2 min ago',
                iconBg: 'bg-green-500',
                iconPath: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'
            },
            {
                description: 'New customer <strong>Sarah Wilson</strong> registered with <strong>HR-26-CD-5678</strong>',
                time: '15 min ago',
                iconBg: 'bg-blue-500',
                iconPath: 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z'
            },
            {
                description: '<strong>Engine Oil 5W-30</strong> stock level is running low',
                time: '1 hour ago',
                iconBg: 'bg-yellow-500',
                iconPath: 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z'
            },
            {
                description: 'Payment of <strong>LKR 12,500</strong> received from <strong>ABC Motors</strong>',
                time: '2 hours ago',
                iconBg: 'bg-green-500',
                iconPath: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1'
            }
        ],

        systemAlerts: [
            {
                id: 1,
                title: 'Low Stock Alert',
                message: '5 products are running low on stock',
                bgColor: 'bg-yellow-50 border-yellow-200',
                textColor: 'text-yellow-800',
                iconColor: 'text-yellow-400',
                iconPath: 'M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z'
            },
            {
                id: 2,
                title: 'Backup Completed',
                message: 'Daily database backup completed successfully',
                bgColor: 'bg-green-50 border-green-200',
                textColor: 'text-green-800',
                iconColor: 'text-green-400',
                iconPath: 'M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z'
            }
        ],

        init() {
            this.setupAutoRefresh();
            this.loadDashboardData();
        },

        setupAutoRefresh() {
            if (this.autoRefresh) {
                this.refreshInterval = setInterval(() => {
                    this.loadDashboardData();
                }, 60000); // Refresh every minute
            }
        },

        toggleAutoRefresh() {
            this.autoRefresh = !this.autoRefresh;
            if (this.autoRefresh) {
                this.setupAutoRefresh();
            } else if (this.refreshInterval) {
                clearInterval(this.refreshInterval);
                this.refreshInterval = null;
            }
        },

        updateDashboard() {
            this.loadDashboardData();
        },

        updateRevenueChart() {
            // Implementation for updating revenue chart based on period
            // This would typically fetch new data from the server
        },

        async loadDashboardData() {
            try {
                // Simulate API call to refresh data
                // In real implementation, this would fetch from server
                console.log('Refreshing dashboard data...');
            } catch (error) {
                console.error('Error loading dashboard data:', error);
            }
        },

        formatCurrency(amount) {
            return 'LKR ' + amount.toLocaleString();
        },

        dismissAlert(alertId) {
            this.systemAlerts = this.systemAlerts.filter(alert => alert.id !== alertId);
        },

        // Navigation methods
        createJobCard() {
            window.location.href = '/job-cards/create';
        },

        addCustomer() {
            window.location.href = '/customers/create';
        },

        manageInventory() {
            window.location.href = '/products';
        },

        viewInventory() {
            window.location.href = '/products?filter=low_stock';
        },

        viewReports() {
            window.location.href = '/reports';
        },

        refreshDashboard() {
            this.loadDashboardData();
            window.location.reload();
        },

        exportReport() {
            window.location.href = '/dashboard/export';
        },

        customizeView() {
            alert('Dashboard customization feature coming soon!');
        },

        quickActions() {
            // Implementation for quick actions dropdown/modal
            alert('Quick actions menu');
        }
    }
}
</script>
@endsection