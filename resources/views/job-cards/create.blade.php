@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Create New Job Card
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                </svg>
                Service Management System
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('job-cards.index') }}" class="enterprise-btn-secondary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Back to Job Cards
            </a>
        </span>
    </div>
@endsection

@section('content')
<div x-data="jobCardForm()" class="max-w-6xl mx-auto">
    <form @submit.prevent="submitForm" class="space-y-8">
        @csrf
        
        <!-- Customer & Vehicle Information -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Customer & Vehicle Information</h3>
                <p class="mt-1 text-sm text-gray-600">Select customer and vehicle details for the service</p>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <!-- Customer Selection -->
                    <div>
                        <label for="customer_id" class="block text-sm font-medium text-gray-700 mb-2">Customer *</label>
                        <div class="relative">
                            <select id="customer_id" 
                                    name="customer_id" 
                                    x-model="form.customer_id"
                                    @change="onCustomerChange()"
                                    class="enterprise-input" 
                                    required>
                                <option value="">Select Customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ $selectedCustomerId == $customer->id ? 'selected' : '' }}>{{ $customer->name }} - {{ $customer->phone }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mt-2">
                            <a href="{{ route('customers.create') }}" class="text-sm text-blue-600 hover:text-blue-500">
                                + Add New Customer
                            </a>
                        </div>
                    </div>

                    <!-- Vehicle Selection -->
                    <div>
                        <label for="vehicle_id" class="block text-sm font-medium text-gray-700 mb-2">Vehicle *</label>
                        <div class="relative">
                            <select id="vehicle_id" 
                                    name="vehicle_id" 
                                    x-model="form.vehicle_id"
                                    @change="onVehicleChange()"
                                    class="enterprise-input" 
                                    required
                                    :disabled="!form.customer_id || loadingVehicles">
                                <option value="" x-show="!form.customer_id">Select Customer First</option>
                                <option value="" x-show="form.customer_id && loadingVehicles">Loading vehicles...</option>
                                <option value="" x-show="form.customer_id && !loadingVehicles && customerVehicles.length === 0">No vehicles found - Add vehicle below</option>
                                <option value="" x-show="form.customer_id && !loadingVehicles && customerVehicles.length > 0">Select Vehicle</option>
                                <template x-for="vehicle in customerVehicles" :key="vehicle.id">
                                    <option :value="vehicle.id" x-text="vehicle.display_name"></option>
                                </template>
                            </select>
                        </div>
                        
                        <!-- Show when customer selected but no vehicles -->
                        <div class="mt-2" x-show="form.customer_id && !loadingVehicles && customerVehicles.length === 0">
                            <div class="text-sm text-amber-600 mb-2">
                                <svg class="inline h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                                This customer has no vehicles registered.
                            </div>
                            <a :href="`{{ route('vehicles.create') }}?customer_id=${form.customer_id}`" 
                               class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-500">
                                <svg class="-ml-0.5 mr-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                Register Vehicle for this Customer
                            </a>
                        </div>
                        
                        <!-- Show when customer has vehicles -->
                        <div class="mt-2" x-show="form.customer_id && customerVehicles.length > 0">
                            <a :href="`{{ route('vehicles.create') }}?customer_id=${form.customer_id}`" 
                               class="text-sm text-blue-600 hover:text-blue-500">
                                + Add Another Vehicle
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Service History & Material Suggestions -->
                <div x-show="form.vehicle_id" class="space-y-6">
                    <!-- Service History -->
                    <div class="enterprise-card rounded-xl">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">Service History</h3>
                                    <p class="mt-1 text-sm text-gray-600">Previous services for this vehicle</p>
                                </div>
                                <div class="flex items-center text-sm text-gray-500" x-show="serviceHistory.length > 0">
                                    <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span x-text="serviceHistory.length"></span> previous services
                                </div>
                            </div>
                        </div>
                        <div class="px-6 py-4">
                            <div x-show="loadingHistory" class="text-center py-4 text-gray-500">
                                <div class="flex items-center justify-center">
                                    <svg class="animate-spin h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Loading service history...
                                </div>
                            </div>
                            
                            <div x-show="!loadingHistory && serviceHistory.length === 0 && form.vehicle_id" class="text-center py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No service history</h3>
                                <p class="mt-1 text-sm text-gray-500">This vehicle has no previous service records.</p>
                            </div>
                            
                            <div x-show="!loadingHistory && serviceHistory.length > 0" class="space-y-3">
                                <template x-for="service in serviceHistory.slice(0, 3)" :key="service.id">
                                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                                        <div class="flex items-center justify-between">
                                            <div class="flex-1">
                                                <div class="flex items-center space-x-3">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                                          :class="{
                                                              'bg-green-100 text-green-800': service.status === 'completed',
                                                              'bg-blue-100 text-blue-800': service.status === 'approved',
                                                              'bg-yellow-100 text-yellow-800': service.status === 'in_progress'
                                                          }"
                                                          x-text="service.status.replace('_', ' ').toUpperCase()"></span>
                                                    <span class="text-sm font-medium text-gray-900" x-text="service.job_number || 'JOB-' + service.id"></span>
                                                </div>
                                                <p class="mt-1 text-sm text-gray-600" x-text="service.customer_complaints || 'General service'"></p>
                                                <div class="mt-2 flex items-center space-x-4 text-xs text-gray-500">
                                                    <span x-text="new Date(service.created_at).toLocaleDateString()"></span>
                                                    <span x-show="service.current_mileage" x-text="'Mileage: ' + service.current_mileage.toLocaleString() + ' km'"></span>
                                                    <span x-show="service.total_amount" x-text="'LKR ' + parseFloat(service.total_amount).toLocaleString()"></span>
                                                </div>
                                            </div>
                                            <button type="button" 
                                                    @click="loadServiceDetails(service.id)"
                                                    class="text-blue-600 hover:text-blue-500 text-sm font-medium">
                                                View Details
                                            </button>
                                        </div>
                                    </div>
                                </template>
                                <div x-show="serviceHistory.length > 3" class="text-center">
                                    <button type="button" 
                                            @click="showAllHistory = !showAllHistory"
                                            class="text-blue-600 hover:text-blue-500 text-sm font-medium">
                                        <span x-show="!showAllHistory" x-text="'Show all ' + serviceHistory.length + ' services'"></span>
                                        <span x-show="showAllHistory">Show less</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Material Suggestions -->
                    <div class="enterprise-card rounded-xl">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">Suggested Materials</h3>
                                    <p class="mt-1 text-sm text-gray-600">Common materials for this vehicle type</p>
                                </div>
                                <button type="button" 
                                        @click="refreshMaterials()"
                                        class="text-blue-600 hover:text-blue-500 text-sm font-medium flex items-center">
                                    <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                                    </svg>
                                    Refresh
                                </button>
                            </div>
                        </div>
                        <div class="px-6 py-4">
                            <div x-show="loadingMaterials" class="text-center py-4 text-gray-500">
                                <div class="flex items-center justify-center">
                                    <svg class="animate-spin h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Loading material suggestions...
                                </div>
                            </div>
                            
                            <div x-show="!loadingMaterials && suggestedMaterials.length === 0" class="text-center py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No material suggestions</h3>
                                <p class="mt-1 text-sm text-gray-500">Materials will be suggested based on service type selection.</p>
                            </div>
                            
                            <div x-show="!loadingMaterials && suggestedMaterials.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                <template x-for="material in suggestedMaterials" :key="material.id">
                                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200 hover:border-blue-300 transition-colors">
                                        <div class="flex items-center justify-between">
                                            <div class="flex-1">
                                                <h4 class="text-sm font-medium text-gray-900" x-text="material.name"></h4>
                                                <p class="text-xs text-gray-500" x-text="material.category"></p>
                                                <div class="mt-2 flex items-center space-x-2">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium"
                                                          :class="material.current_stock > material.minimum_stock ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                                                          x-text="material.current_stock > material.minimum_stock ? 'In Stock' : 'Low Stock'"></span>
                                                    <span class="text-xs text-gray-500" x-text="'Stock: ' + material.current_stock"></span>
                                                </div>
                                            </div>
                                            <button type="button" 
                                                    @click="addToMaterialList(material)"
                                                    class="ml-2 inline-flex items-center px-2.5 py-1.5 border border-transparent text-xs font-medium rounded text-blue-700 bg-blue-100 hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                                Add
                                            </button>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Service Details -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div>
                        <label for="service_type" class="block text-sm font-medium text-gray-700 mb-2">Service Type *</label>
                        <select id="service_type" 
                                name="service_type" 
                                x-model="form.service_type"
                                class="enterprise-input" 
                                required>
                            <option value="">Select Service Type</option>
                            <option value="regular_service">Regular Service</option>
                            <option value="major_service">Major Service</option>
                            <option value="repair">Repair</option>
                            <option value="oil_change">Oil Change</option>
                            <option value="brake_service">Brake Service</option>
                            <option value="tire_service">Tire Service</option>
                            <option value="electrical">Electrical</option>
                            <option value="engine">Engine</option>
                            <option value="transmission">Transmission</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div>
                        <label for="priority" class="block text-sm font-medium text-gray-700 mb-2">Priority</label>
                        <select id="priority" 
                                name="priority" 
                                x-model="form.priority"
                                class="enterprise-input">
                            <option value="normal">Normal</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>

                    <div>
                        <label for="assigned_to" class="block text-sm font-medium text-gray-700 mb-2">Assign to Technician</label>
                        <select id="assigned_to" 
                                name="assigned_to" 
                                x-model="form.assigned_to"
                                class="enterprise-input">
                            <option value="">Select Technician</option>
                            @foreach($technicians as $technician)
                                <option value="{{ $technician->id }}">{{ $technician->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Service Selection -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Service Selection</h3>
                <p class="mt-1 text-sm text-gray-600">Select the services to be performed on this vehicle</p>
            </div>
            <div class="px-6 py-6">
                <div class="space-y-4">
                    <!-- Service Type Selection -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Available Services</label>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach($serviceTypes->groupBy('category') as $category => $services)
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <h4 class="font-medium text-gray-900 mb-2">{{ $category }}</h4>
                                    <div class="space-y-2">
                                        @foreach($services as $service)
                                            <label class="flex items-center">
                                                <input type="checkbox"
                                                       name="services[]"
                                                       value="{{ $service->id }}"
                                                       x-model="selectedServices"
                                                       @change="toggleService({{ $service->id }}, '{{ $service->name }}', {{ $service->price }}, {{ $service->estimated_time }})"
                                                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                                <span class="ml-2 text-sm text-gray-700">{{ $service->name }}</span>
                                                <span class="ml-auto text-xs text-gray-500">LKR {{ number_format($service->price, 2) }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Selected Services Summary -->
                    <div x-show="selectedServicesData.length > 0" class="border-t pt-4">
                        <h4 class="font-medium text-gray-900 mb-3">Selected Services</h4>
                        <div class="space-y-2">
                            <template x-for="(service, index) in selectedServicesData" :key="index">
                                <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                                    <div class="flex-1">
                                        <span class="font-medium text-gray-900" x-text="service.name"></span>
                                        <span class="text-sm text-gray-500 ml-2" x-text="'(' + service.time + ' min)'"></span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-sm font-medium text-green-600" x-text="'LKR ' + service.price.toFixed(2)"></span>
                                        <button @click="removeService(index)" class="text-red-500 hover:text-red-700">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <div class="mt-4 pt-3 border-t border-gray-200">
                            <div class="flex justify-between items-center">
                                <span class="font-medium text-gray-900">Total Service Cost:</span>
                                <span class="font-bold text-lg text-green-600" x-text="'LKR ' + calculateServiceTotal().toFixed(2)"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Service Description -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Service Description</h3>
                <p class="mt-1 text-sm text-gray-600">Describe the service requirements and customer complaints</p>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Service Description *</label>
                    <textarea id="description" 
                              name="description" 
                              x-model="form.description"
                              rows="4" 
                              class="enterprise-input" 
                              placeholder="Describe the service to be performed..."
                              required></textarea>
                </div>

                <div>
                    <label for="customer_complaint" class="block text-sm font-medium text-gray-700 mb-2">Customer Complaint</label>
                    <textarea id="customer_complaint" 
                              name="customer_complaint" 
                              x-model="form.customer_complaint"
                              rows="3" 
                              class="enterprise-input" 
                              placeholder="Any specific issues reported by the customer..."></textarea>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="estimated_hours" class="block text-sm font-medium text-gray-700 mb-2">Estimated Hours</label>
                        <input type="number" 
                               id="estimated_hours" 
                               name="estimated_hours" 
                               x-model="form.estimated_hours"
                               step="0.5" 
                               min="0" 
                               class="enterprise-input" 
                               placeholder="0.0">
                    </div>

                    <div>
                        <label for="expected_delivery" class="block text-sm font-medium text-gray-700 mb-2">Expected Delivery</label>
                        <input type="datetime-local" 
                               id="expected_delivery" 
                               name="expected_delivery" 
                               x-model="form.expected_delivery"
                               class="enterprise-input">
                    </div>
                </div>
            </div>
        </div>

        <!-- Material Management -->
        <div x-show="form.vehicle_id" class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Material Management</h3>
                        <p class="mt-1 text-sm text-gray-600">Scan barcodes or select materials for this job</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-gray-500" x-text="'Selected: ' + selectedMaterials.length + ' items'"></span>
                    </div>
                </div>
            </div>
            <div class="px-6 py-6 space-y-6">
                <!-- Barcode Scanner -->
                <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-sm font-medium text-blue-900">Barcode Scanner</h4>
                        <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75h-.75v-.75zM13.5 13.5h4.5v4.5h-4.5v-4.5z" />
                        </svg>
                    </div>
                    <div class="flex space-x-3">
                        <div class="flex-1">
                            <input type="text" 
                                   x-model="barcodeInput"
                                   @keyup.enter="scanBarcode()"
                                   @input="barcodeInput = $event.target.value.toUpperCase()"
                                   placeholder="Scan or enter barcode..."
                                   class="enterprise-input text-center font-mono tracking-wider"
                                   autocomplete="off">
                        </div>
                        <button type="button" 
                                @click="scanBarcode()"
                                :disabled="!barcodeInput || scanningBarcode"
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:bg-gray-300 disabled:cursor-not-allowed flex items-center">
                            <span x-show="!scanningBarcode">Scan</span>
                            <span x-show="scanningBarcode" class="flex items-center">
                                <svg class="animate-spin h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Scanning...
                            </span>
                        </button>
                    </div>
                    <div x-show="scanMessage" class="mt-2 p-2 rounded text-sm"
                         :class="scanSuccess ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                         x-text="scanMessage"></div>
                </div>

                <!-- Selected Materials List -->
                <div x-show="selectedMaterials.length > 0">
                    <h4 class="text-sm font-medium text-gray-900 mb-3">Selected Materials</h4>
                    <div class="space-y-2">
                        <template x-for="(material, index) in selectedMaterials" :key="material.id">
                            <div class="bg-gray-50 rounded-lg p-3 border border-gray-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-3">
                                            <h5 class="text-sm font-medium text-gray-900" x-text="material.name"></h5>
                                            <span class="text-xs text-gray-500" x-text="material.category"></span>
                                        </div>
                                        <div class="mt-1 flex items-center space-x-4 text-xs text-gray-500">
                                            <span x-text="'Unit Cost: LKR ' + parseFloat(material.unit_cost).toFixed(2)"></span>
                                            <span x-text="'Subtotal: LKR ' + (parseFloat(material.unit_cost) * parseInt(material.quantity)).toFixed(2)"></span>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <label class="text-xs text-gray-500">Qty:</label>
                                        <input type="number" 
                                               x-model="material.quantity"
                                               @input="updateMaterialCost()"
                                               min="1" 
                                               class="w-16 px-2 py-1 text-sm border border-gray-300 rounded text-center">
                                        <button type="button" 
                                                @click="removeMaterial(material.id)"
                                                class="text-red-600 hover:text-red-500 p-1">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="flex flex-wrap gap-2">
                    <button type="button" 
                            @click="clearAllMaterials()"
                            x-show="selectedMaterials.length > 0"
                            class="text-sm px-3 py-1 text-red-600 border border-red-300 rounded hover:bg-red-50">
                        Clear All Materials
                    </button>
                    <button type="button" 
                            @click="refreshMaterials()"
                            x-show="form.vehicle_id"
                            class="text-sm px-3 py-1 text-blue-600 border border-blue-300 rounded hover:bg-blue-50">
                        Refresh Suggestions
                    </button>
                </div>
            </div>
        </div>

        <!-- Cost Estimation -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Cost Estimation</h3>
                <p class="mt-1 text-sm text-gray-600">Provide estimated costs for the service</p>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div>
                        <label for="service_cost" class="block text-sm font-medium text-gray-700 mb-2">Service Cost (LKR)</label>
                        <input type="number" 
                               id="service_cost" 
                               name="service_cost" 
                               x-model="form.service_cost"
                               @input="calculateTotal()"
                               step="0.01" 
                               min="0" 
                               class="enterprise-input" 
                               placeholder="0.00">
                    </div>

                    <div>
                        <label for="material_cost" class="block text-sm font-medium text-gray-700 mb-2">Material Cost (LKR)</label>
                        <input type="number" 
                               id="material_cost" 
                               name="material_cost" 
                               x-model="form.material_cost"
                               @input="calculateTotal()"
                               step="0.01" 
                               min="0" 
                               class="enterprise-input" 
                               placeholder="0.00">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Total Amount (LKR)</label>
                        <div class="enterprise-input bg-gray-50 font-semibold text-lg" x-text="'LKR ' + parseFloat(form.total_amount || 0).toFixed(2)"></div>
                        <input type="hidden" name="total_amount" x-model="form.total_amount">
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end space-x-4 pt-6">
            <a href="{{ route('job-cards.index') }}" 
               class="enterprise-btn-secondary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Cancel
            </a>
            <button type="submit" 
                    :disabled="loading"
                    class="enterprise-btn-primary">
                <span x-show="!loading" class="flex items-center">
                    <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Create Job Card
                </span>
                <span x-show="loading" class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Creating...
                </span>
            </button>
        </div>
    </form>
</div>

<script>
function jobCardForm() {
    return {
        loading: false,
        loadingVehicles: false,
        form: {
            customer_id: '{{ $selectedCustomerId ?? "" }}',
            vehicle_id: '',
            service_type: '',
            priority: 'normal',
            assigned_to: '',
            description: '',
            customer_complaint: '',
            estimated_hours: '',
            expected_delivery: '',
            service_cost: 0,
            material_cost: 0,
            total_amount: 0
        },
        customerVehicles: [],
        serviceHistory: [],
        suggestedMaterials: [],
        selectedMaterials: [],
        loadingHistory: false,
        loadingMaterials: false,
        showAllHistory: false,
        // Barcode scanning properties
        barcodeInput: '',
        scanningBarcode: false,
        scanMessage: '',
        scanSuccess: false,
        // Service selection properties
        selectedServices: [],
        selectedServicesData: [],

        init() {
            console.log('JobCard form initialized');
            console.log('Initial customer_id:', this.form.customer_id);
            // Load vehicles if customer is already selected
            if (this.form.customer_id) {
                this.onCustomerChange();
            }
        },

        onCustomerChange() {
            console.log('Customer changed to:', this.form.customer_id);
            
            if (this.form.customer_id) {
                this.loadingVehicles = true;
                // Reset vehicles array
                this.customerVehicles = [];
                
                // Fetch customer vehicles from API route
                const url = `/api/customers/${this.form.customer_id}/vehicles`;
                console.log('Fetching from URL:', url);
                
                // Get CSRF token
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                console.log('CSRF token element found:', !!csrfToken);
                console.log('CSRF token value:', csrfToken ? csrfToken.getAttribute('content') : 'Not found');
                
                fetch(url, {
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken ? csrfToken.getAttribute('content') : '',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'  // Include cookies for authentication
                })
                    .then(response => {
                        console.log('API response status:', response.status);
                        console.log('API response status text:', response.statusText);
                        console.log('API response headers content-type:', response.headers.get('content-type'));
                        
                        if (!response.ok) {
                            return response.text().then(text => {
                                console.error('Response body:', text);
                                throw new Error(`HTTP error! status: ${response.status} - ${response.statusText}`);
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('Raw API response:', data);
                        console.log('Response type:', typeof data);
                        console.log('Has vehicles property:', data.hasOwnProperty('vehicles'));
                        
                        // Ensure we have an array
                        if (data && data.vehicles) {
                            this.customerVehicles = Array.isArray(data.vehicles) ? data.vehicles : [];
                        } else {
                            console.warn('No vehicles property in response');
                            this.customerVehicles = [];
                        }
                        
                        this.form.vehicle_id = '';
                        console.log('Customer vehicles loaded:', this.customerVehicles.length);
                        console.log('Vehicles array:', this.customerVehicles);
                        
                        if (this.customerVehicles.length === 0) {
                            console.log('No vehicles found for customer');
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching vehicles:', error);
                        console.error('Error details:', error.message);
                        this.customerVehicles = [];
                        
                        // Show user-friendly error
                        const errorMessage = error.message.includes('401') ? 
                            'Authentication required. Please refresh the page and try again.' :
                            'Error loading vehicles: ' + error.message;
                        alert(errorMessage);
                    })
                    .finally(() => {
                        this.loadingVehicles = false;
                        console.log('Loading complete. Final vehicle count:', this.customerVehicles.length);
                    });
            } else {
                this.customerVehicles = [];
                this.form.vehicle_id = '';
                this.loadingVehicles = false;
                this.serviceHistory = [];
                this.suggestedMaterials = [];
            }
        },

        // Load service history when vehicle is selected
        onVehicleChange() {
            console.log('Vehicle changed to:', this.form.vehicle_id);
            if (this.form.vehicle_id) {
                // Clear previous materials when changing vehicle
                this.selectedMaterials = [];
                this.suggestedMaterials = [];
                this.loadServiceHistory();
                this.loadSuggestedMaterials();
            } else {
                this.serviceHistory = [];
                this.suggestedMaterials = [];
                this.selectedMaterials = [];
            }
        },

        loadServiceHistory() {
            this.loadingHistory = true;
            fetch(`/api/vehicles/${this.form.vehicle_id}/service-history`, {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
                .then(response => response.json())
                .then(data => {
                    this.serviceHistory = data.history || [];
                    console.log('Service history loaded:', this.serviceHistory.length);
                })
                .catch(error => {
                    console.error('Error loading service history:', error);
                    this.serviceHistory = [];
                })
                .finally(() => {
                    this.loadingHistory = false;
                });
        },

        loadSuggestedMaterials() {
            this.loadingMaterials = true;
            
            // First, try to load default materials for the vehicle
            fetch(`/api/vehicles/${this.form.vehicle_id}/default-materials`, {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            })
                .then(response => {
                    if (!response.ok) {
                        console.warn('Default materials API returned:', response.status);
                        // Don't throw error, just fall back
                        return { materials: [] };
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.materials && data.materials.length > 0) {
                        // Automatically add default materials to selected materials
                        data.materials.forEach(material => {
                            this.addToMaterialList({
                                id: material.id,
                                name: material.name,
                                category: 'Default Material',
                                cost_price: material.unit_price,
                                selling_price: material.unit_price
                            }, material.default_quantity);
                        });
                        
                        // Also show them in suggestions for reference
                        this.suggestedMaterials = data.materials.map(material => ({
                            id: material.id,
                            name: material.name,
                            sku: material.sku,
                            suggested_quantity: material.default_quantity,
                            unit_price: material.unit_price,
                            stock_quantity: material.stock_quantity
                        }));
                        console.log('Default materials loaded and added to job card:', this.suggestedMaterials.length);
                    } else {
                        // Fall back to existing suggestion logic
                        this.loadFallbackMaterials();
                    }
                })
                .catch(error => {
                    console.warn('Error loading default materials, falling back:', error);
                    // Don't show alert, just fall back silently
                    this.loadFallbackMaterials();
                })
                .finally(() => {
                    this.loadingMaterials = false;
                });
        },

        loadFallbackMaterials() {
            // Get vehicle details for material suggestions
            const vehicle = this.customerVehicles.find(v => v.id == this.form.vehicle_id);
            const params = new URLSearchParams({
                vehicle_id: this.form.vehicle_id,
                make: vehicle?.make || '',
                model: vehicle?.model || '',
                year: vehicle?.year || '',
                service_type: this.form.service_type || ''
            });
            
            fetch(`/api/materials/suggestions?${params}`, {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
                .then(response => response.json())
                .then(data => {
                    this.suggestedMaterials = data.materials || [];
                    console.log('Fallback material suggestions loaded:', this.suggestedMaterials.length);
                })
                .catch(error => {
                    console.error('Error loading fallback material suggestions:', error);
                    this.suggestedMaterials = [];
                });
        },

        refreshMaterials() {
            if (this.form.vehicle_id) {
                this.loadSuggestedMaterials();
            }
        },

        loadServiceDetails(serviceId) {
            // This could open a modal or expand details
            console.log('Loading details for service:', serviceId);
            // For now, just log - could implement modal later
        },

        addToMaterialList(material, quantity = 1) {
            if (!this.selectedMaterials.find(m => m.id === material.id)) {
                this.selectedMaterials.push({
                    id: material.id,
                    name: material.name,
                    category: material.category,
                    unit_cost: material.cost_price || material.selling_price,
                    quantity: quantity
                });
                console.log('Material added:', material.name, 'Quantity:', quantity);
                // Update material cost
                this.updateMaterialCost();
            } else {
                console.log('Material already in list:', material.name);
                // If already exists, add the quantity
                const existingMaterial = this.selectedMaterials.find(m => m.id === material.id);
                existingMaterial.quantity = parseInt(existingMaterial.quantity) + parseInt(quantity);
                this.updateMaterialCost();
            }
        },

        removeMaterial(materialId) {
            this.selectedMaterials = this.selectedMaterials.filter(m => m.id !== materialId);
            this.updateMaterialCost();
        },

        updateMaterialCost() {
            const total = this.selectedMaterials.reduce((sum, material) => {
                return sum + (parseFloat(material.unit_cost || 0) * parseInt(material.quantity || 1));
            }, 0);
            this.form.material_cost = total.toFixed(2);
            this.calculateTotal();
        },

        // Barcode scanning functions
        async scanBarcode() {
            if (!this.barcodeInput.trim()) return;
            
            this.scanningBarcode = true;
            this.scanMessage = '';
            this.scanSuccess = false;

            try {
                const response = await fetch('/api/materials/scan', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        barcode: this.barcodeInput,
                        job_card_id: this.form.id || null
                    })
                });

                const data = await response.json();
                
                if (data.success) {
                    this.addToMaterialList(data.product);
                    this.scanMessage = `✓ ${data.product.name} added successfully!`;
                    this.scanSuccess = true;
                    this.barcodeInput = ''; // Clear input after successful scan
                } else {
                    this.scanMessage = data.message || 'Failed to scan barcode';
                    this.scanSuccess = false;
                }
            } catch (error) {
                console.error('Barcode scan error:', error);
                this.scanMessage = 'Network error during barcode scan';
                this.scanSuccess = false;
            } finally {
                this.scanningBarcode = false;
                // Clear message after 3 seconds
                setTimeout(() => {
                    this.scanMessage = '';
                }, 3000);
            }
        },

        clearAllMaterials() {
            if (confirm('Are you sure you want to clear all selected materials?')) {
                this.selectedMaterials = [];
                this.updateMaterialCost();
            }
        },

        calculateTotal() {
            const serviceAmount = parseFloat(this.form.service_cost || 0);
            const materialAmount = parseFloat(this.form.material_cost || 0);
            this.form.total_amount = (serviceAmount + materialAmount).toFixed(2);
        },

        // Service selection methods
        toggleService(serviceId, serviceName, servicePrice, serviceTime) {
            const index = this.selectedServices.indexOf(serviceId);
            if (index > -1) {
                // Remove service
                this.selectedServices.splice(index, 1);
                this.selectedServicesData.splice(index, 1);
            } else {
                // Add service
                this.selectedServices.push(serviceId);
                this.selectedServicesData.push({
                    id: serviceId,
                    name: serviceName,
                    price: parseFloat(servicePrice),
                    time: serviceTime
                });
            }
            this.updateServiceCost();
        },

        removeService(index) {
            this.selectedServices.splice(index, 1);
            this.selectedServicesData.splice(index, 1);
            this.updateServiceCost();
        },

        calculateServiceTotal() {
            return this.selectedServicesData.reduce((total, service) => total + service.price, 0);
        },

        updateServiceCost() {
            const totalServiceCost = this.calculateServiceTotal();
            this.form.service_cost = totalServiceCost.toFixed(2);
            this.calculateTotal();
        },

        async submitForm() {
            this.loading = true;
            
            // Create form data
            const formData = new FormData();
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
            
            // Add all form fields
            Object.keys(this.form).forEach(key => {
                if (this.form[key] !== null && this.form[key] !== '') {
                    formData.append(key, this.form[key]);
                }
            });

            // Add selected services
            this.selectedServices.forEach(serviceId => {
                formData.append('services[]', serviceId);
            });

            // Add selected materials
            this.selectedMaterials.forEach((material, index) => {
                formData.append(`materials[${index}][product_id]`, material.id);
                formData.append(`materials[${index}][quantity]`, material.quantity);
                formData.append(`materials[${index}][unit_cost]`, material.unit_cost);
            });
            
            try {
                const response = await fetch('{{ route("job-cards.store") }}', {
                    method: 'POST',
                    body: formData
                });

                if (response.ok) {
                    window.location.href = '{{ route("job-cards.index") }}';
                } else {
                    // Handle validation errors
                    if (response.status === 422) {
                        const errorData = await response.json();
                        console.error('Validation errors:', errorData);
                        let errorMessage = 'Please fix the following errors:\n';
                        if (errorData.errors) {
                            Object.keys(errorData.errors).forEach(field => {
                                errorData.errors[field].forEach(error => {
                                    errorMessage += `• ${field}: ${error}\n`;
                                });
                            });
                        }
                        alert(errorMessage);
                    } else {
                        const text = await response.text();
                        console.error('Server response:', text);
                        alert('Failed to create job card. Please check all required fields.');
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Network error. Please try again.');
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endsection