@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Edit Vehicle-Material Compatibility
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
                Edit compatibility rule for {{ $compatibility->vehicle_make }} {{ $compatibility->vehicle_model ? $compatibility->vehicle_model : 'All Models' }}
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('admin.vehicle-material-compatibility.index') }}" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Back to Compatibility Rules
            </a>
        </span>
    </div>
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white shadow rounded-lg">
        <form method="POST" action="{{ route('admin.vehicle-material-compatibility.update', $compatibility) }}" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="px-6 py-6">
                <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">
                    <!-- Vehicle Make -->
                    <div class="sm:col-span-1">
                        <label for="vehicle_make" class="block text-sm font-medium text-gray-700">Vehicle Make <span class="text-red-500">*</span></label>
                        <select name="vehicle_make" id="vehicle_make" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('vehicle_make') border-red-300 @enderror">
                            <option value="">Select Make</option>
                            @foreach($vehicleMakes as $make)
                                <option value="{{ $make }}" {{ (old('vehicle_make', $compatibility->vehicle_make) == $make) ? 'selected' : '' }}>
                                    {{ ucfirst($make) }}
                                </option>
                            @endforeach
                            @if(!in_array($compatibility->vehicle_make, $vehicleMakes))
                                <option value="{{ $compatibility->vehicle_make }}" selected>
                                    {{ ucfirst($compatibility->vehicle_make) }} (Custom)
                                </option>
                            @endif
                            <option value="other" {{ old('vehicle_make') == 'other' ? 'selected' : '' }}>Other (Enter Custom)</option>
                        </select>
                        @error('vehicle_make')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Custom Vehicle Make -->
                    <div class="sm:col-span-1" id="custom_make_div" style="display: none;">
                        <label for="custom_vehicle_make" class="block text-sm font-medium text-gray-700">Custom Vehicle Make</label>
                        <input type="text" name="custom_vehicle_make" id="custom_vehicle_make" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Enter custom make">
                    </div>

                    <!-- Vehicle Model -->
                    <div class="sm:col-span-1">
                        <label for="vehicle_model" class="block text-sm font-medium text-gray-700">Vehicle Model</label>
                        <input type="text" name="vehicle_model" id="vehicle_model" value="{{ old('vehicle_model', $compatibility->vehicle_model) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('vehicle_model') border-red-300 @enderror" placeholder="Leave blank for all models or use * for wildcard">
                        <p class="mt-1 text-sm text-gray-500">Leave blank for all models, use * for wildcard, or specify exact model</p>
                        @error('vehicle_model')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Year From -->
                    <div class="sm:col-span-1">
                        <label for="vehicle_year_from" class="block text-sm font-medium text-gray-700">Year From</label>
                        <input type="number" name="vehicle_year_from" id="vehicle_year_from" value="{{ old('vehicle_year_from', $compatibility->vehicle_year_from) }}" min="1900" max="{{ date('Y') + 5 }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('vehicle_year_from') border-red-300 @enderror" placeholder="e.g., 2015">
                        @error('vehicle_year_from')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Year To -->
                    <div class="sm:col-span-1">
                        <label for="vehicle_year_to" class="block text-sm font-medium text-gray-700">Year To</label>
                        <input type="number" name="vehicle_year_to" id="vehicle_year_to" value="{{ old('vehicle_year_to', $compatibility->vehicle_year_to) }}" min="1900" max="{{ date('Y') + 5 }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('vehicle_year_to') border-red-300 @enderror" placeholder="e.g., 2020">
                        @error('vehicle_year_to')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Engine Type -->
                    <div class="sm:col-span-1">
                        <label for="engine_type" class="block text-sm font-medium text-gray-700">Engine Type</label>
                        <select name="engine_type" id="engine_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('engine_type') border-red-300 @enderror">
                            <option value="">Any Engine Type</option>
                            <option value="petrol" {{ old('engine_type', $compatibility->engine_type) == 'petrol' ? 'selected' : '' }}>Petrol</option>
                            <option value="diesel" {{ old('engine_type', $compatibility->engine_type) == 'diesel' ? 'selected' : '' }}>Diesel</option>
                            <option value="hybrid" {{ old('engine_type', $compatibility->engine_type) == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                            <option value="electric" {{ old('engine_type', $compatibility->engine_type) == 'electric' ? 'selected' : '' }}>Electric</option>
                        </select>
                        @error('engine_type')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Engine Capacity -->
                    <div class="sm:col-span-1">
                        <label for="engine_capacity" class="block text-sm font-medium text-gray-700">Engine Capacity</label>
                        <input type="text" name="engine_capacity" id="engine_capacity" value="{{ old('engine_capacity', $compatibility->engine_capacity) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('engine_capacity') border-red-300 @enderror" placeholder="e.g., 1.6L, 2.0L">
                        @error('engine_capacity')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Transmission -->
                    <div class="sm:col-span-1">
                        <label for="transmission" class="block text-sm font-medium text-gray-700">Transmission</label>
                        <select name="transmission" id="transmission" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('transmission') border-red-300 @enderror">
                            <option value="">Any Transmission</option>
                            <option value="manual" {{ old('transmission', $compatibility->transmission) == 'manual' ? 'selected' : '' }}>Manual</option>
                            <option value="automatic" {{ old('transmission', $compatibility->transmission) == 'automatic' ? 'selected' : '' }}>Automatic</option>
                            <option value="cvt" {{ old('transmission', $compatibility->transmission) == 'cvt' ? 'selected' : '' }}>CVT</option>
                        </select>
                        @error('transmission')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Product -->
                    <div class="sm:col-span-1">
                        <label for="product_id" class="block text-sm font-medium text-gray-700">Product <span class="text-red-500">*</span></label>
                        <select name="product_id" id="product_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('product_id') border-red-300 @enderror">
                            <option value="">Select Product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id', $compatibility->product_id) == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }}{{ $product->code ? ' (' . $product->code . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Compatibility Type -->
                    <div class="sm:col-span-1">
                        <label for="compatibility_type" class="block text-sm font-medium text-gray-700">Compatibility Type <span class="text-red-500">*</span></label>
                        <select name="compatibility_type" id="compatibility_type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('compatibility_type') border-red-300 @enderror">
                            <option value="">Select Type</option>
                            <option value="required" {{ old('compatibility_type', $compatibility->compatibility_type) == 'required' ? 'selected' : '' }}>Required</option>
                            <option value="recommended" {{ old('compatibility_type', $compatibility->compatibility_type) == 'recommended' ? 'selected' : '' }}>Recommended</option>
                            <option value="alternative" {{ old('compatibility_type', $compatibility->compatibility_type) == 'alternative' ? 'selected' : '' }}>Alternative</option>
                            <option value="incompatible" {{ old('compatibility_type', $compatibility->compatibility_type) == 'incompatible' ? 'selected' : '' }}>Incompatible</option>
                        </select>
                        @error('compatibility_type')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Quantity Min -->
                    <div class="sm:col-span-1">
                        <label for="quantity_min" class="block text-sm font-medium text-gray-700">Minimum Quantity</label>
                        <input type="number" name="quantity_min" id="quantity_min" value="{{ old('quantity_min', $compatibility->quantity_min) }}" step="0.01" min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('quantity_min') border-red-300 @enderror">
                        @error('quantity_min')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Quantity Max -->
                    <div class="sm:col-span-1">
                        <label for="quantity_max" class="block text-sm font-medium text-gray-700">Maximum Quantity</label>
                        <input type="number" name="quantity_max" id="quantity_max" value="{{ old('quantity_max', $compatibility->quantity_max) }}" step="0.01" min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('quantity_max') border-red-300 @enderror">
                        @error('quantity_max')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Specification -->
                    <div class="sm:col-span-2">
                        <label for="specification" class="block text-sm font-medium text-gray-700">Specification</label>
                        <input type="text" name="specification" id="specification" value="{{ old('specification', $compatibility->specification) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('specification') border-red-300 @enderror" placeholder="e.g., 5W-30, DOT 4, etc.">
                        @error('specification')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div class="sm:col-span-2">
                        <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                        <textarea name="notes" id="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('notes') border-red-300 @enderror" placeholder="Additional notes about this compatibility rule">{{ old('notes', $compatibility->notes) }}</textarea>
                        @error('notes')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Active Status -->
                    <div class="sm:col-span-2">
                        <div class="relative flex items-start">
                            <div class="flex items-center h-5">
                                <input id="is_active" name="is_active" type="checkbox" {{ old('is_active', $compatibility->is_active) ? 'checked' : '' }} class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="is_active" class="font-medium text-gray-700">Active</label>
                                <p class="text-gray-500">When checked, this compatibility rule will be active and used in recommendations.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-6 py-3 bg-gray-50 text-right space-x-3">
                <a href="{{ route('admin.vehicle-material-compatibility.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Cancel
                </a>
                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Update Compatibility Rule
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const makeSelect = document.getElementById('vehicle_make');
    const customMakeDiv = document.getElementById('custom_make_div');
    const customMakeInput = document.getElementById('custom_vehicle_make');

    makeSelect.addEventListener('change', function() {
        if (this.value === 'other') {
            customMakeDiv.style.display = 'block';
            customMakeInput.required = true;
        } else {
            customMakeDiv.style.display = 'none';
            customMakeInput.required = false;
            customMakeInput.value = '';
        }
    });

    // Handle form submission for custom make
    document.querySelector('form').addEventListener('submit', function(e) {
        if (makeSelect.value === 'other' && customMakeInput.value) {
            makeSelect.value = customMakeInput.value;
        }
    });
});
</script>
@endsection