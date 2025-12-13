@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Add New Customer
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.674-1.334c.343.061.672.133.99.21m-13.087.704l4.341.58m.682-4.341l.424-.453a6.472 6.472 0 01.682-.453m3.001-.208a5.379 5.379 0 011.271-1.103" />
                </svg>
                Create a new customer profile in your database
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('customers.index') }}" class="enterprise-btn-secondary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Back to Customers
            </a>
        </span>
    </div>
@endsection

@section('content')
<div class="container-responsive">
    <div class="max-w-4xl mx-auto">
        <div class="enterprise-card">
            <div class="enterprise-card-header">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="metric-icon-green">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.674-1.334c.343.061.672.133.99.21m-13.087.704l4.341.58m.682-4.341l.424-.453a6.472 6.472 0 01.682-.453m3.001-.208a5.379 5.379 0 011.271-1.103" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">Customer Information</h3>
                        <p class="mt-1 text-sm text-gray-600">Fill in the details to create a new customer profile</p>
                    </div>
                </div>
            </div>
            <div class="enterprise-card-body">
            <form method="POST" action="{{ route('customers.store') }}" class="space-y-6">
                @csrf
                
                <!-- Customer Type & Basic Info Section -->
                <div>
                    <h4 class="text-md font-medium text-gray-900 mb-4">Basic Information</h4>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <!-- Customer Group -->
                        <div>
                            <label for="customer_group_id" class="enterprise-label">
                                Customer Group
                            </label>
                            <select id="customer_group_id" 
                                    name="customer_group_id" 
                                    class="enterprise-select @error('customer_group_id') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror">
                                <option value="">Select Group (Optional)</option>
                                @foreach($groups as $group)
                                    <option value="{{ $group->id }}" {{ old('customer_group_id') == $group->id ? 'selected' : '' }}>
                                        {{ $group->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_group_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Customer Type -->
                        <div>
                            <label for="customer_type" class="enterprise-label">
                                Customer Type <span class="text-red-500">*</span>
                            </label>
                            <select id="customer_type" 
                                    name="customer_type" 
                                    class="enterprise-select @error('customer_type') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                                    required>
                                <option value="">Select Type</option>
                                <option value="individual" {{ old('customer_type') == 'individual' ? 'selected' : '' }}>Individual</option>
                                <option value="corporate" {{ old('customer_type') == 'corporate' ? 'selected' : '' }}>Corporate</option>
                            </select>
                            @error('customer_type')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Name -->
                        <div>
                            <label for="name" class="enterprise-label">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   class="enterprise-input @error('name') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                                   placeholder="Enter customer's full name"
                                   required>
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label for="phone" class="enterprise-label">
                                Phone Number <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" 
                                   id="phone" 
                                   name="phone" 
                                   value="{{ old('phone') }}" 
                                   class="enterprise-input @error('phone') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                                   placeholder="+94 XX XXX XXXX"
                                   required>
                            @error('phone')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="enterprise-label">Email Address</label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   class="enterprise-input @error('email') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror"
                                   placeholder="customer@example.com">
                            @error('email')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Date of Birth -->
                        <div>
                            <label for="date_of_birth" class="enterprise-label">Date of Birth</label>
                            <input type="date"
                                   id="date_of_birth"
                                   name="date_of_birth"
                                   value="{{ old('date_of_birth') }}"
                                   class="enterprise-input @error('date_of_birth') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror"
                                   placeholder="yyyy/mm/dd">
                            @error('date_of_birth')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Company Name (for corporate) -->
                        <div id="company_field" style="display: none;">
                            <label for="company_name" class="enterprise-label">Company Name</label>
                            <input type="text" 
                                   id="company_name" 
                                   name="company_name" 
                                   value="{{ old('company_name') }}" 
                                   class="enterprise-input @error('company_name') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror"
                                   placeholder="Enter company name">
                            @error('company_name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- GST Number (for corporate) -->
                        <div id="gst_field" style="display: none;">
                            <label for="gst_number" class="enterprise-label">GST Number</label>
                            <input type="text" 
                                   id="gst_number" 
                                   name="gst_number" 
                                   value="{{ old('gst_number') }}" 
                                   class="enterprise-input @error('gst_number') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror"
                                   placeholder="Enter GST number">
                            @error('gst_number')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Address Section -->
                <div class="border-t border-gray-200 pt-6">
                    <h4 class="text-md font-medium text-gray-900 mb-4">Contact Information</h4>
                    <div>
                        <label for="address" class="enterprise-label">Address</label>
                        <textarea id="address" 
                                  name="address" 
                                  rows="3" 
                                  class="enterprise-textarea @error('address') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror"
                                  placeholder="Enter complete address including city and postal code">{{ old('address') }}</textarea>
                        @error('address')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="border-t border-gray-200 pt-6">
                    <div class="flex flex-col sm:flex-row sm:justify-end sm:space-x-4 space-y-3 sm:space-y-0">
                        <a href="{{ route('customers.index') }}" 
                           class="enterprise-btn-secondary w-full sm:w-auto text-center">
                            <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Cancel
                        </a>
                        <button type="submit" 
                                class="enterprise-btn-primary w-full sm:w-auto">
                            <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.674-1.334c.343.061.672.133.99.21m-13.087.704l4.341.58m.682-4.341l.424-.453a6.472 6.472 0 01.682-.453m3.001-.208a5.379 5.379 0 011.271-1.103" />
                            </svg>
                            Create Customer
                        </button>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('customer_type').addEventListener('change', function() {
        const companyField = document.getElementById('company_field');
        const gstField = document.getElementById('gst_field');

        if (this.value === 'corporate') {
            companyField.style.display = 'block';
            gstField.style.display = 'block';
        } else {
            companyField.style.display = 'none';
            gstField.style.display = 'none';
        }
    });

    // Trigger on page load if corporate is pre-selected
    if (document.getElementById('customer_type').value === 'corporate') {
        document.getElementById('company_field').style.display = 'block';
        document.getElementById('gst_field').style.display = 'block';
    }

    // Ensure date input works with yyyy-mm-dd format
    document.getElementById('date_of_birth').addEventListener('change', function() {
        // The HTML date input automatically handles yyyy-mm-dd format
        // This ensures the value is stored correctly
        const value = this.value;
        if (value) {
            // Validate the date format (should be yyyy-mm-dd)
            const dateRegex = /^\d{4}-\d{2}-\d{2}$/;
            if (!dateRegex.test(value)) {
                console.warn('Date format might not be correct:', value);
            }
        }
    });
</script>
@endsection