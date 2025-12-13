@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Edit Customer
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0z" />
                </svg>
                Update customer information
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('customers.index') }}" class="enterprise-btn-secondary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3" />
                </svg>
                Back to Customers
            </a>
        </span>
    </div>
@endsection

@section('content')
<div class="container-responsive">
    <div class="max-w-4xl mx-auto">
        <!-- Customer Information Card -->
        <div class="enterprise-card">
            <div class="enterprise-card-header">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="metric-icon-blue">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">Customer Information</h3>
                        <p class="mt-1 text-sm text-gray-600">Update customer details and contact information</p>
                    </div>
                </div>
            </div>
            
            <div class="enterprise-card-body">
                <form action="{{ route('customers.update', $customer) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Personal Information Section -->
                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-4">Personal Information</h4>
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <!-- Customer Group -->
                            <div>
                                <label for="customer_group_id" class="enterprise-label">
                                    Customer Group
                                </label>
                                <select id="customer_group_id" 
                                        name="customer_group_id" 
                                        class="enterprise-select @error('customer_group_id') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror">
                                    <option value="">No Group</option>
                                    @foreach($groups as $group)
                                        <option value="{{ $group->id }}" {{ old('customer_group_id', $customer->customer_group_id) == $group->id ? 'selected' : '' }}>
                                            {{ $group->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('customer_group_id')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="name" class="enterprise-label">
                                    Full Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', $customer->name) }}" 
                                       required
                                       class="enterprise-input @error('name') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror"
                                       placeholder="Enter customer's full name">
                                @error('name')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="enterprise-label">
                                    Phone Number <span class="text-red-500">*</span>
                                </label>
                                <input type="tel" 
                                       id="phone" 
                                       name="phone" 
                                       value="{{ old('phone', $customer->phone) }}" 
                                       required
                                       class="enterprise-input @error('phone') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror"
                                       placeholder="+94 XX XXX XXXX">
                                @error('phone')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="enterprise-label">Email Address</label>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email', $customer->email) }}"
                                       class="enterprise-input @error('email') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror"
                                       placeholder="customer@example.com">
                                @error('email')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="id_number" class="enterprise-label">ID Number</label>
                                <input type="text" 
                                       id="id_number" 
                                       name="id_number" 
                                       value="{{ old('id_number', $customer->id_number) }}"
                                       class="enterprise-input @error('id_number') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror"
                                       placeholder="NIC or Passport Number">
                                @error('id_number')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="date_of_birth" class="enterprise-label">Date of Birth</label>
                                <input type="date"
                                       id="date_of_birth"
                                       name="date_of_birth"
                                       value="{{ old('date_of_birth', $customer->date_of_birth?->format('Y-m-d')) }}"
                                       class="enterprise-input @error('date_of_birth') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror"
                                       placeholder="yyyy/mm/dd">
                                @error('date_of_birth')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="gender" class="enterprise-label">Gender</label>
                                <select id="gender" 
                                        name="gender" 
                                        class="enterprise-select @error('gender') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror">
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('gender', $customer->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', $customer->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender', $customer->gender) == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('gender')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Contact & Address Section -->
                    <div class="border-t border-gray-200 pt-6">
                        <h4 class="text-md font-medium text-gray-900 mb-4">Contact & Address</h4>
                        <div class="space-y-6">
                            <div>
                                <label for="address" class="enterprise-label">Address</label>
                                <textarea id="address" 
                                          name="address" 
                                          rows="3"
                                          class="enterprise-textarea @error('address') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror"
                                          placeholder="Enter complete address including city and postal code">{{ old('address', $customer->address) }}</textarea>
                                @error('address')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <div>
                                    <label for="status" class="enterprise-label">Customer Status</label>
                                    <select id="status" 
                                            name="status" 
                                            class="enterprise-select @error('status') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror">
                                        <option value="active" {{ old('status', $customer->status) == 'active' ? 'selected' : '' }}>
                                            <span class="flex items-center">
                                                Active
                                            </span>
                                        </option>
                                        <option value="inactive" {{ old('status', $customer->status) == 'inactive' ? 'selected' : '' }}>
                                            <span class="flex items-center">
                                                Inactive
                                            </span>
                                        </option>
                                    </select>
                                    @error('status')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex items-end">
                                    <div class="w-full">
                                        <label class="enterprise-label">Current Status</label>
                                        <div class="mt-2">
                                            @if($customer->status === 'active')
                                                <span class="status-badge-active">
                                                    <svg class="-ml-0.5 mr-1.5 h-2 w-2 text-green-400" fill="currentColor" viewBox="0 0 8 8">
                                                        <circle cx="4" cy="4" r="3" />
                                                    </svg>
                                                    Active Customer
                                                </span>
                                            @else
                                                <span class="status-badge-inactive">
                                                    <svg class="-ml-0.5 mr-1.5 h-2 w-2 text-gray-400" fill="currentColor" viewBox="0 0 8 8">
                                                        <circle cx="4" cy="4" r="3" />
                                                    </svg>
                                                    Inactive Customer
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="border-t border-gray-200 pt-6">
                        <div class="flex flex-col sm:flex-row sm:justify-end sm:space-x-4 space-y-3 sm:space-y-0">
                            <a href="{{ route('customers.show', $customer) }}" 
                               class="enterprise-btn-secondary w-full sm:w-auto text-center">
                                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Cancel Changes
                            </a>
                            <button type="submit" 
                                    class="enterprise-btn-primary w-full sm:w-auto">
                                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.75V16.5L12 14.25 7.5 16.5V3.75a2.25 2.25 0 012.25-2.25h4.5a2.25 2.25 0 012.25 2.25z" />
                                </svg>
                                Update Customer
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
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
