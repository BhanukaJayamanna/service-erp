@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Register New Vehicle
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m6.75 4.5v-3a1.5 1.5 0 011.5-1.5h3a1.5 1.5 0 011.5 1.5v3m-6 0a1.5 1.5 0 001.5 1.5h3a1.5 1.5 0 001.5-1.5m-6 0h6" />
                </svg>
                Vehicle Registration System
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('vehicles.index') }}" class="enterprise-btn-secondary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Back to Vehicles
            </a>
        </span>
    </div>
@endsection

@section('content')
<div x-data="vehicleForm()" class="max-w-4xl mx-auto">
    <form @submit.prevent="submitForm" class="space-y-8">
        @csrf
        
        <!-- Customer Selection -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Customer Information</h3>
                <p class="mt-1 text-sm text-gray-600">Select the vehicle owner</p>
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
                                    <option value="{{ $customer->id }}" 
                                            {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }} - {{ $customer->phone }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mt-2">
                            <a href="{{ route('customers.create') }}" class="text-sm text-blue-600 hover:text-blue-500">
                                + Add New Customer
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vehicle Basic Information -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Basic Vehicle Information</h3>
                <p class="mt-1 text-sm text-gray-600">Enter vehicle identification and basic details</p>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="license_plate" class="block text-sm font-medium text-gray-700 mb-2">License Plate *</label>
                        <input type="text" 
                               id="license_plate" 
                               name="license_plate" 
                               x-model="form.license_plate"
                               class="enterprise-input" 
                               placeholder="e.g., MH12AB1234"
                               style="text-transform: uppercase;"
                               required>
                    </div>

                    <div>
                        <label for="make" class="block text-sm font-medium text-gray-700 mb-2">Make *</label>
                        <select id="make" 
                                name="make" 
                                x-model="form.make"
                                @change="updateModels()"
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
                        <label for="vehicle_type" class="block text-sm font-medium text-gray-700 mb-2">Vehicle Type *</label>
                        <select id="vehicle_type" 
                                name="vehicle_type" 
                                x-model="form.vehicle_type"
                                class="enterprise-input" 
                                required>
                            <option value="">Select Vehicle Type</option>
                            <option value="sedan">Sedan</option>
                            <option value="suv">SUV</option>
                            <option value="hatchback">Hatchback</option>
                            <option value="pickup">Pickup Truck</option>
                            <option value="van">Van</option>
                            <option value="truck">Truck</option>
                            <option value="motorcycle">Motorcycle</option>
                            <option value="other">Other</option>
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
                        <label for="vin" class="block text-sm font-medium text-gray-700 mb-2">VIN (Vehicle Identification Number)</label>
                        <input type="text" 
                               id="vin" 
                               name="vin" 
                               x-model="form.vin"
                               class="enterprise-input" 
                               placeholder="Vehicle identification number">
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                        <select id="status" 
                                name="status" 
                                x-model="form.status"
                                class="enterprise-input" 
                                required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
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
                        <label for="mileage" class="block text-sm font-medium text-gray-700 mb-2">Current Mileage (KM)</label>
                        <input type="number" 
                               id="mileage" 
                               name="mileage" 
                               x-model="form.mileage"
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
                               class="enterprise-input">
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

        <!-- Action Buttons -->
        <div class="flex justify-end space-x-4 pt-6">
            <a href="{{ route('vehicles.index') }}" 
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
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.75V16.5L12 14.25 7.5 16.5V3.75a2.25 2.25 0 012.25-2.25h4.5a2.25 2.25 0 012.25 2.25z" />
                    </svg>
                    Register Vehicle
                </span>
                <span x-show="loading" class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Registering...
                </span>
            </button>
        </div>
    </form>
</div>

<script>
function vehicleForm() {
    return {
        loading: false,
        form: {
            customer_id: @json(request('customer_id', '')),
            license_plate: '',
            make: '',
            model: '',
            year: '',
            fuel_type: '',
            vin: '',
            color: '',
            mileage: '',
            purchase_date: '',
            status: 'active',
            notes: ''
        },

        updateModels() {
            // This could be enhanced to show make-specific models
            // For now, it's just a placeholder for future enhancement
        },

        async submitForm() {
            this.loading = true;
            
            // Create form data from the form object
            const formData = new FormData();
            
            // Add CSRF token
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
            
            // Add all form fields
            Object.keys(this.form).forEach(key => {
                if (this.form[key] !== null && this.form[key] !== '') {
                    formData.append(key, this.form[key]);
                }
            });
            
            try {
                const response = await fetch('{{ route("vehicles.store") }}', {
                    method: 'POST',
                    body: formData
                });

                if (response.ok) {
                    // Redirect to vehicles index on success
                    window.location.href = '{{ route("vehicles.index") }}';
                } else {
                    const text = await response.text();
                    console.error('Server response:', text);
                    alert('Failed to register vehicle. Please check all required fields.');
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