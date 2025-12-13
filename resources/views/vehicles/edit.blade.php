@extends('layouts.enterprise')

@php
    $primaryCustomer = $vehicle->getPrimaryCustomer();
@endphp

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Edit Vehicle - {{ $vehicle->registration_number }}
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
                {{ $vehicle->make }} {{ $vehicle->model }} - {{ $primaryCustomer ? $primaryCustomer->name : 'No Owner' }}
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('vehicles.show', $vehicle->id) }}" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M7.72 12.53a.75.75 0 010-1.06L10.94 8.25H6.5a.75.75 0 010-1.5h6.44l-3.22-3.22a.75.75 0 111.06-1.06l4.5 4.5a.75.75 0 010 1.06l-4.5 4.5a.75.75 0 01-1.06 0z" clip-rule="evenodd" />
                </svg>
                Back to Vehicle
            </a>
        </span>
    </div>
@endsection

@section('content')
<div x-data="vehicleEditForm()" class="max-w-4xl mx-auto">
    <form @submit.prevent="submitForm" class="space-y-8">
        @csrf
        @method('PUT')
        
        <!-- Customer Selection -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Customer Information</h3>
                <p class="mt-1 text-sm text-gray-600">Change vehicle owner if needed</p>
            </div>
            <div class="px-6 py-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="customer_id" class="block text-sm font-medium text-gray-700 mb-2">Customer *</label>
                        <div class="relative">
                            <select id="customer_id" 
                                    name="customer_id" 
                                    x-model="form.customer_id"
                                    class="enterprise-input" 
                                    required>
                                <option value="">Select Customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}">
                                        {{ $customer->name }} - {{ $customer->phone }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vehicle Basic Information -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Basic Vehicle Information</h3>
                <p class="mt-1 text-sm text-gray-600">Update vehicle identification and basic details</p>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="registration_number" class="block text-sm font-medium text-gray-700 mb-2">Registration Number *</label>
                        <input type="text" 
                               id="registration_number" 
                               name="registration_number" 
                               x-model="form.registration_number"
                               @input="formatLicensePlate($event)"
                               class="enterprise-input" 
                               placeholder="e.g., CAA-1234"
                               maxlength="8"
                               style="text-transform: uppercase;"
                               required>
                        <p class="mt-1 text-xs text-gray-500">Format: XXX-XXXX (3 letters, dash, 4 numbers)</p>
                    </div>

                    <div>
                        <label for="make" class="block text-sm font-medium text-gray-700 mb-2">Make *</label>
                        <select id="make" 
                                name="make" 
                                x-model="form.make"
                                class="enterprise-input" 
                                required>
                            <option value="">Select Make</option>
                            <option value="Maruti Suzuki">Maruti Suzuki</option>
                            <option value="Hyundai">Hyundai</option>
                            <option value="Tata">Tata</option>
                            <option value="Mahindra">Mahindra</option>
                            <option value="Honda">Honda</option>
                            <option value="Toyota">Toyota</option>
                            <option value="Ford">Ford</option>
                            <option value="Chevrolet">Chevrolet</option>
                            <option value="Nissan">Nissan</option>
                            <option value="Volkswagen">Volkswagen</option>
                            <option value="Skoda">Skoda</option>
                            <option value="BMW">BMW</option>
                            <option value="Mercedes-Benz">Mercedes-Benz</option>
                            <option value="Audi">Audi</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div>
                        <label for="model" class="block text-sm font-medium text-gray-700 mb-2">Model *</label>
                        <input type="text" 
                               id="model" 
                               name="model" 
                               x-model="form.model"
                               class="enterprise-input" 
                               placeholder="e.g., Swift, i20, Nexon"
                               required>
                    </div>

                    <div>
                        <label for="year" class="block text-sm font-medium text-gray-700 mb-2">Manufacturing Year</label>
                        <select id="year" 
                                name="year" 
                                x-model="form.year"
                                class="enterprise-input">
                            <option value="">Select Year</option>
                            @for($year = date('Y'); $year >= 1990; $year--)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Engine & Technical Details -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Engine & Technical Details</h3>
                <p class="mt-1 text-sm text-gray-600">Engine and technical specifications</p>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div>
                        <label for="fuel_type" class="block text-sm font-medium text-gray-700 mb-2">Fuel Type</label>
                        <select id="fuel_type" 
                                name="fuel_type" 
                                x-model="form.fuel_type"
                                class="enterprise-input">
                            <option value="">Select Fuel Type</option>
                            <option value="petrol">Petrol</option>
                            <option value="diesel">Diesel</option>
                            <option value="cng">CNG</option>
                            <option value="electric">Electric</option>
                            <option value="hybrid">Hybrid</option>
                        </select>
                    </div>

                    <div>
                        <label for="engine_capacity" class="block text-sm font-medium text-gray-700 mb-2">Engine Capacity (CC)</label>
                        <input type="number" 
                               id="engine_capacity" 
                               name="engine_capacity" 
                               x-model="form.engine_capacity"
                               class="enterprise-input" 
                               placeholder="e.g., 1200"
                               min="0">
                    </div>

                    <div>
                        <label for="transmission" class="block text-sm font-medium text-gray-700 mb-2">Transmission</label>
                        <select id="transmission" 
                                name="transmission" 
                                x-model="form.transmission"
                                class="enterprise-input">
                            <option value="">Select Transmission</option>
                            <option value="manual">Manual</option>
                            <option value="automatic">Automatic</option>
                            <option value="cvt">CVT</option>
                            <option value="amt">AMT</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="engine_number" class="block text-sm font-medium text-gray-700 mb-2">Engine Number</label>
                        <input type="text" 
                               id="engine_number" 
                               name="engine_number" 
                               x-model="form.engine_number"
                               class="enterprise-input" 
                               placeholder="Engine identification number">
                    </div>

                    <div>
                        <label for="chassis_number" class="block text-sm font-medium text-gray-700 mb-2">Chassis Number</label>
                        <input type="text" 
                               id="chassis_number" 
                               name="chassis_number" 
                               x-model="form.chassis_number"
                               class="enterprise-input" 
                               placeholder="Vehicle identification number (VIN)">
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Details -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Additional Details</h3>
                <p class="mt-1 text-sm text-gray-600">Color, mileage, and other information</p>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div>
                        <label for="color" class="block text-sm font-medium text-gray-700 mb-2">Color</label>
                        <input type="text" 
                               id="color" 
                               name="color" 
                               x-model="form.color"
                               class="enterprise-input" 
                               placeholder="e.g., White, Red, Silver">
                    </div>

                    <div>
                        <label for="current_mileage" class="block text-sm font-medium text-gray-700 mb-2">Current Mileage (KM)</label>
                        <input type="number" 
                               id="current_mileage" 
                               name="current_mileage" 
                               x-model="form.current_mileage"
                               class="enterprise-input" 
                               placeholder="e.g., 25000"
                               min="0">
                    </div>

                    <div>
                        <label for="purchase_date" class="block text-sm font-medium text-gray-700 mb-2">Purchase Date</label>
                        <input type="date" 
                               id="purchase_date" 
                               name="purchase_date" 
                               x-model="form.purchase_date"
                               class="enterprise-input"
                               placeholder="yyyy/mm/dd">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="insurance_company" class="block text-sm font-medium text-gray-700 mb-2">Insurance Company</label>
                        <input type="text" 
                               id="insurance_company" 
                               name="insurance_company" 
                               x-model="form.insurance_company"
                               class="enterprise-input" 
                               placeholder="e.g., ICICI Lombard, HDFC ERGO">
                    </div>

                    <div>
                        <label for="insurance_expiry" class="block text-sm font-medium text-gray-700 mb-2">Insurance Expiry</label>
                        <input type="date" 
                               id="insurance_expiry" 
                               name="insurance_expiry" 
                               x-model="form.insurance_expiry"
                               class="enterprise-input"
                               placeholder="yyyy/mm/dd">
                        @if($vehicle->insurance_expiry && \Carbon\Carbon::parse($vehicle->insurance_expiry)->isPast())
                            <p class="mt-1 text-sm text-red-600">⚠ Insurance has expired</p>
                        @elseif($vehicle->insurance_expiry && \Carbon\Carbon::parse($vehicle->insurance_expiry)->diffInDays() <= 30)
                            <p class="mt-1 text-sm text-yellow-600">⚠ Insurance expires in {{ \Carbon\Carbon::parse($vehicle->insurance_expiry)->diffInDays() }} days</p>
                        @endif
                    </div>
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea id="notes" 
                              name="notes" 
                              x-model="form.notes"
                              rows="3" 
                              class="enterprise-input" 
                              placeholder="Any additional notes or special instructions..."></textarea>
                </div>
            </div>
        </div>

        <!-- Default Materials Section -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Default Service Materials</h3>
                <p class="mt-1 text-sm text-gray-600">Manage materials that are commonly used for servicing this vehicle</p>
            </div>
            <div class="px-6 py-6">
                <div x-show="defaultMaterials.length === 0" class="text-center py-8">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No materials added</h3>
                    <p class="mt-1 text-sm text-gray-500">Get started by adding default materials for this vehicle.</p>
                </div>

                <div x-show="defaultMaterials.length > 0" class="space-y-4">
                    <template x-for="(material, index) in defaultMaterials" :key="index">
                        <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                            <div class="flex-1">
                                <label :for="'product_' + index" class="block text-sm font-medium text-gray-700 mb-1">Product</label>
                                <select :id="'product_' + index"
                                        x-model="material.product_id"
                                        class="enterprise-input"
                                        required>
                                    <option value="">Select Product</option>
                                    @foreach(\App\Models\Product::where('status', 'active')->orderBy('name')->get() as $product)
                                        <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->sku }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="w-32">
                                <label :for="'quantity_' + index" class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                                <input type="number"
                                       :id="'quantity_' + index"
                                       x-model="material.quantity"
                                       class="enterprise-input"
                                       min="0.01"
                                       step="0.01"
                                       placeholder="1.00"
                                       required>
                            </div>
                            <div class="flex items-end">
                                <button type="button"
                                        @click="removeMaterial(index)"
                                        class="inline-flex items-center px-3 py-2 border border-red-300 text-sm font-medium rounded-md text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="mt-6">
                    <button type="button"
                            @click="addMaterial"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Add Material
                    </button>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-between pt-6">
            <div>
                @if($vehicle->jobCards->whereIn('status', ['pending', 'in_progress'])->count() === 0)
                    <button type="button" 
                            @click="confirmDelete()"
                            class="inline-flex items-center px-6 py-3 border border-red-300 shadow-sm text-base font-medium rounded-lg text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Delete Vehicle
                    </button>
                @endif
            </div>
            
            <div class="flex space-x-4">
                <a href="{{ route('vehicles.show', $vehicle->id) }}" 
                   class="inline-flex items-center px-6 py-3 border border-gray-300 shadow-sm text-base font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Cancel
                </a>
                <button type="submit" 
                        :disabled="loading"
                        class="enterprise-button inline-flex items-center px-6 py-3 text-base font-medium rounded-lg text-white shadow-sm">
                    <span x-show="!loading">Update Vehicle</span>
                    <span x-show="loading" class="flex items-center">
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Updating...
                    </span>
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Delete Confirmation Modal -->
<div x-show="showDeleteModal" 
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
            <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                        <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                        </svg>
                    </div>
                    <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                        <h3 class="text-base font-semibold leading-6 text-gray-900">Delete Vehicle</h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">
                                Are you sure you want to delete this vehicle? This action cannot be undone and will remove all associated data.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                <button type="button" 
                        @click="deleteVehicle()"
                        class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">
                    Delete
                </button>
                <button type="button" 
                        @click="showDeleteModal = false"
                        class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function vehicleEditForm() {
    return {
        loading: false,
        showDeleteModal: false,
        form: {
            customer_id: {{ $primaryCustomer ? $primaryCustomer->id : 'null' }},
            registration_number: '{{ $vehicle->registration_number }}',
            make: '{{ $vehicle->make }}',
            model: '{{ $vehicle->model }}',
            year: '{{ $vehicle->year }}',
            fuel_type: '{{ $vehicle->fuel_type }}',
            engine_capacity: {{ $vehicle->engine_capacity ?? 'null' }},
            transmission: '{{ $vehicle->transmission }}',
            engine_number: '{{ $vehicle->engine_number }}',
            chassis_number: '{{ $vehicle->chassis_number }}',
            color: '{{ $vehicle->color }}',
            current_mileage: {{ $vehicle->current_mileage ?? 'null' }},
            purchase_date: '{{ $vehicle->purchase_date ? $vehicle->purchase_date->format('Y-m-d') : '' }}',
            insurance_company: '{{ $vehicle->insurance_company }}',
            insurance_expiry: '{{ $vehicle->insurance_expiry ? \Carbon\Carbon::parse($vehicle->insurance_expiry)->format('Y-m-d') : '' }}',
            notes: '{{ addslashes($vehicle->notes ?? '') }}'
        },
        defaultMaterials: @json($vehicle->activeDefaultMaterials->map(function($material) {
            return [
                'product_id' => $material->product_id,
                'quantity' => $material->default_quantity
            ];
        })),

        addMaterial() {
            this.defaultMaterials.push({
                product_id: '',
                quantity: 1
            });
        },

        formatLicensePlate(event) {
            let value = event.target.value.toUpperCase();
            // Remove all non-alphanumeric characters
            value = value.replace(/[^A-Z0-9]/g, '');
            
            // Format as XXX-XXXX
            if (value.length > 3) {
                value = value.slice(0, 3) + '-' + value.slice(3, 7);
            }
            
            // Update the model and input value
            this.form.registration_number = value;
            event.target.value = value;
        },

        removeMaterial(index) {
            this.defaultMaterials.splice(index, 1);
        },

        async submitForm() {
            this.loading = true;
            
            try {
                // Prepare form data with proper type conversion
                const formData = {
                    ...this.form,
                    year: parseInt(this.form.year) || null,
                    engine_capacity: this.form.engine_capacity ? parseInt(this.form.engine_capacity) : null,
                    current_mileage: this.form.current_mileage ? parseInt(this.form.current_mileage) : null,
                    default_materials: this.defaultMaterials
                };
                
                console.log('Sending form data:', formData);
                
                const response = await fetch('{{ route("vehicles.update", $vehicle->id) }}', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });

                const data = await response.json();
                console.log('Server response:', data);

                if (response.ok && data.success) {
                    window.location.href = '{{ route("vehicles.show", $vehicle->id) }}';
                } else {
                    // Handle validation errors (422) or other errors
                    if (response.status === 422 && data.errors) {
                        let errorMessage = 'Please fix the following errors:\\n\\n';
                        for (const [field, messages] of Object.entries(data.errors)) {
                            errorMessage += `${field.replace('_', ' ').toUpperCase()}: ${messages.join(', ')}\\n`;
                        }
                        alert(errorMessage);
                        
                        // Log detailed error for debugging
                        console.log('Validation errors:', data.errors);
                        console.log('Form data sent:', formData);
                    } else {
                        alert('Error: ' + (data.message || 'Failed to update vehicle'));
                        console.log('Server response:', data);
                    }
                }
            } catch (error) {
                console.error('Network Error:', error);
                console.log('Form data that failed to send:', this.form);
                alert('Network error. Please check your connection and try again.');
            } finally {
                this.loading = false;
            }
        },

        confirmDelete() {
            this.showDeleteModal = true;
        },

        async deleteVehicle() {
            try {
                const response = await fetch('{{ route("vehicles.destroy", $vehicle->id) }}', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                if (response.ok) {
                    window.location.href = '{{ route("vehicles.index") }}';
                } else {
                    const error = await response.json();
                    alert('Error: ' + (error.message || 'Failed to delete vehicle'));
                    this.showDeleteModal = false;
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Network error. Please try again.');
                this.showDeleteModal = false;
            }
        }
    }
}
</script>
@endsection