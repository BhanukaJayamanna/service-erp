@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Data Management
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
                Administrator Data Control Center
            </div>
        </div>
    </div>
@endsection

@section('content')
<div x-data="dataManagement()" class="max-w-7xl mx-auto space-y-8">
    <!-- Warning Banner -->
    <div class="rounded-lg bg-red-50 border border-red-200 p-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-lg font-semibold text-red-800">⚠️ DANGER ZONE - Administrative Data Control</h3>
                <div class="mt-2 text-sm text-red-700">
                    <p>These actions will permanently delete data from your service station system.</p>
                    <ul class="mt-2 list-disc pl-5 space-y-1">
                        <li><strong>All deletions are IRREVERSIBLE</strong> - deleted data cannot be recovered</li>
                        <li>Password confirmation is required for all deletion operations</li>
                        <li>Admin user accounts will be preserved during employee deletions</li>
                        <li>All actions are logged for security purposes</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Overview -->
    <div class="grid-responsive">
        <div class="dashboard-stat">
            <div class="flex items-center">
                <div class="dashboard-stat-icon">
                    <div class="metric-icon-blue">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                    </div>
                </div>
                <div class="dashboard-stat-content">
                    <dt class="dashboard-stat-title">Customers</dt>
                    <dd class="dashboard-stat-value">{{ number_format($stats['customers']) }}</dd>
                </div>
            </div>
        </div>

        <div class="dashboard-stat">
            <div class="flex items-center">
                <div class="dashboard-stat-icon">
                    <div class="metric-icon-green">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0V8.25a1.5 1.5 0 013 0v10.5zM12 12.75a1.5 1.5 0 01-3 0V8.25a1.5 1.5 0 013 0v4.5zM15.75 16.5a1.5 1.5 0 01-3 0V8.25a1.5 1.5 0 013 0v8.25z" />
                        </svg>
                    </div>
                </div>
                <div class="dashboard-stat-content">
                    <dt class="dashboard-stat-title">Vehicles</dt>
                    <dd class="dashboard-stat-value">{{ number_format($stats['vehicles']) }}</dd>
                </div>
            </div>
        </div>

        <div class="dashboard-stat">
            <div class="flex items-center">
                <div class="dashboard-stat-icon">
                    <div class="metric-icon-yellow">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                        </svg>
                    </div>
                </div>
                <div class="dashboard-stat-content">
                    <dt class="dashboard-stat-title">Job Cards</dt>
                    <dd class="dashboard-stat-value">{{ number_format($stats['job_cards']) }}</dd>
                </div>
            </div>
        </div>

        <div class="dashboard-stat">
            <div class="flex items-center">
                <div class="dashboard-stat-icon">
                    <div class="metric-icon-purple">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.985 2.985 0 01-.184 1.034L15.75 18.75l-7.5-7.5 3.066-5.066A2.985 2.985 0 0112 6.75a3 3 0 117.5-0z" />
                        </svg>
                    </div>
                </div>
                <div class="dashboard-stat-content">
                    <dt class="dashboard-stat-title">Employees</dt>
                    <dd class="dashboard-stat-value">{{ number_format($stats['employees']) }}</dd>
                </div>
            </div>
        </div>
    </div>

    <!-- Module-Specific Deletion -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Customer Management Data -->
        <div class="enterprise-card">
            <div class="enterprise-card-header">
                <h3 class="text-lg font-semibold text-gray-900">Customer Management</h3>
                <p class="mt-1 text-sm text-gray-600">Delete all customer and vehicle records</p>
            </div>
            <div class="enterprise-card-body">
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="text-sm font-medium text-gray-700">Total Customers:</span>
                            <span class="ml-2 text-lg font-bold text-blue-600">{{ number_format($stats['customers']) }}</span>
                        </div>
                        <button @click="openDeleteModal('customers', 'customer')" 
                                class="enterprise-btn-danger">
                            <svg class="-ml-0.5 mr-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                            </svg>
                            Delete All Customers
                        </button>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="text-sm font-medium text-gray-700">Total Vehicles:</span>
                            <span class="ml-2 text-lg font-bold text-green-600">{{ number_format($stats['vehicles']) }}</span>
                        </div>
                        <button @click="openDeleteModal('vehicles', 'vehicle')" 
                                class="enterprise-btn-danger">
                            <svg class="-ml-0.5 mr-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                            </svg>
                            Delete All Vehicles
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Operations Data -->
        <div class="enterprise-card">
            <div class="enterprise-card-header">
                <h3 class="text-lg font-semibold text-gray-900">Operations</h3>
                <p class="mt-1 text-sm text-gray-600">Delete service operations and job records</p>
            </div>
            <div class="enterprise-card-body">
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="text-sm font-medium text-gray-700">Job Cards:</span>
                            <span class="ml-2 text-lg font-bold text-yellow-600">{{ number_format($stats['job_cards']) }}</span>
                        </div>
                        <button @click="openDeleteModal('job-cards', 'job card')" 
                                class="enterprise-btn-danger">
                            <svg class="-ml-0.5 mr-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                            </svg>
                            Delete All Job Cards
                        </button>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="text-sm font-medium text-gray-700">Invoices:</span>
                            <span class="ml-2 text-lg font-bold text-purple-600">{{ number_format($stats['invoices']) }}</span>
                        </div>
                        <button @click="openDeleteModal('job-cards', 'invoice')" 
                                class="enterprise-btn-danger">
                            <svg class="-ml-0.5 mr-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                            </svg>
                            Delete All Invoices
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Employee Data -->
        <div class="enterprise-card">
            <div class="enterprise-card-header">
                <h3 class="text-lg font-semibold text-gray-900">Employee Management</h3>
                <p class="mt-1 text-sm text-gray-600">Delete employee records (admin accounts preserved)</p>
            </div>
            <div class="enterprise-card-body">
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="text-sm font-medium text-gray-700">Employees:</span>
                            <span class="ml-2 text-lg font-bold text-purple-600">{{ number_format($stats['employees']) }}</span>
                        </div>
                        <button @click="openDeleteModal('employees', 'employee')" 
                                class="enterprise-btn-danger">
                            <svg class="-ml-0.5 mr-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                            </svg>
                            Delete Employees
                        </button>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="text-sm font-medium text-gray-700">Attendance Records:</span>
                            <span class="ml-2 text-lg font-bold text-blue-600">{{ number_format($stats['attendances']) }}</span>
                        </div>
                        <button @click="openDeleteModal('system-logs', 'attendance')" 
                                class="enterprise-btn-danger">
                            <svg class="-ml-0.5 mr-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                            </svg>
                            Delete Attendance
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Inventory Data -->
        <div class="enterprise-card">
            <div class="enterprise-card-header">
                <h3 class="text-lg font-semibold text-gray-900">Inventory Management</h3>
                <p class="mt-1 text-sm text-gray-600">Delete inventory and supplier data</p>
            </div>
            <div class="enterprise-card-body">
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="text-sm font-medium text-gray-700">Products:</span>
                            <span class="ml-2 text-lg font-bold text-green-600">{{ number_format($stats['products']) }}</span>
                        </div>
                        <button @click="openDeleteModal('inventory', 'inventory')" 
                                class="enterprise-btn-danger">
                            <svg class="-ml-0.5 mr-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                            </svg>
                            Delete Inventory
                        </button>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="text-sm font-medium text-gray-700">Suppliers:</span>
                            <span class="ml-2 text-lg font-bold text-orange-600">{{ number_format($stats['suppliers']) }}</span>
                        </div>
                        <button @click="openDeleteModal('inventory', 'supplier')" 
                                class="enterprise-btn-danger">
                            <svg class="-ml-0.5 mr-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                            </svg>
                            Delete Suppliers
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Nuclear Option -->
    <div class="enterprise-card border-red-300 bg-red-50">
        <div class="enterprise-card-header bg-red-100">
            <h3 class="text-lg font-semibold text-red-900">🚨 NUCLEAR OPTION - Complete Data Reset</h3>
            <p class="mt-1 text-sm text-red-700">Delete ALL data from ALL modules (admin accounts preserved)</p>
        </div>
        <div class="enterprise-card-body">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-red-700">This will delete ALL data across all modules. This action cannot be undone.</p>
                    <p class="text-xs text-red-600 mt-1">Total records that will be deleted: {{ array_sum($stats) - $stats['employees'] }}</p>
                </div>
                <button @click="openNuclearModal()" 
                        class="enterprise-btn-danger">
                    <svg class="-ml-0.5 mr-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                    DELETE ALL DATA
                </button>
            </div>
        </div>
    </div>

    <!-- Regular Delete Modal -->
    <div x-show="showModal" 
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto" 
         style="display: none;">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
            
            <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                <form :action="`/admin/data-management/delete-${deleteAction}`" method="POST">
                    @csrf
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                                <h3 class="text-base font-semibold leading-6 text-gray-900">Confirm Data Deletion</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500" x-text="`Are you sure you want to delete all ${deleteType} data? This action cannot be undone.`"></p>
                                    
                                    <div class="mt-4">
                                        <label for="password" class="block text-sm font-medium text-gray-700">Enter your password to confirm</label>
                                        <input type="password" 
                                               name="password" 
                                               required
                                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <button type="submit" 
                                class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">
                            Delete Data
                        </button>
                        <button type="button" 
                                @click="showModal = false"
                                class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Nuclear Delete Modal -->
    <div x-show="showNuclearModal" 
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto" 
         style="display: none;">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
            
            <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                <form action="/admin/data-management/delete-all" method="POST">
                    @csrf
                    <div class="bg-red-50 px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                                <h3 class="text-base font-semibold leading-6 text-red-900">🚨 COMPLETE DATA DELETION</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-red-700 font-medium">You are about to delete ALL DATA from the entire system!</p>
                                    <ul class="mt-2 text-xs text-red-600 list-disc list-inside">
                                        <li>All customers, vehicles, and job cards</li>
                                        <li>All inventory, suppliers, and products</li>
                                        <li>All employee records (except admin accounts)</li>
                                        <li>All attendance and system logs</li>
                                        <li>This action is IRREVERSIBLE</li>
                                    </ul>
                                    
                                    <div class="mt-4 space-y-3">
                                        <div>
                                            <label for="confirmation" class="block text-sm font-medium text-red-700">Type "DELETE ALL DATA" to confirm</label>
                                            <input type="text" 
                                                   name="confirmation" 
                                                   required
                                                   class="mt-1 block w-full rounded-md border-red-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm"
                                                   placeholder="DELETE ALL DATA">
                                        </div>
                                        
                                        <div>
                                            <label for="nuclear_password" class="block text-sm font-medium text-red-700">Enter your password</label>
                                            <input type="password" 
                                                   name="password" 
                                                   required
                                                   class="mt-1 block w-full rounded-md border-red-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-red-100 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <button type="submit" 
                                class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">
                            🚨 DELETE EVERYTHING
                        </button>
                        <button type="button" 
                                @click="showNuclearModal = false"
                                class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function dataManagement() {
    return {
        showModal: false,
        showNuclearModal: false,
        deleteAction: '',
        deleteType: '',
        
        openDeleteModal(action, type) {
            this.deleteAction = action;
            this.deleteType = type;
            this.showModal = true;
        },
        
        openNuclearModal() {
            this.showNuclearModal = true;
        }
    }
}
</script>
@endsection