@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Edit Employee - {{ $employee->name }}
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                </svg>
                {{ $employee->position }} - {{ $employee->employee_id }}
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('employees.show', $employee->id) }}" class="enterprise-btn-secondary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M7.72 12.53a.75.75 0 010-1.06L10.94 8.25H6.5a.75.75 0 010-1.5h6.44l-3.22-3.22a.75.75 0 111.06-1.06l4.5 4.5a.75.75 0 010 1.06l-4.5 4.5a.75.75 0 01-1.06 0z" clip-rule="evenodd" />
                </svg>
                Back to Employee
            </a>
        </span>
    </div>
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <form action="{{ route('employees.update', $employee) }}" method="POST" class="space-y-8">
        @csrf
        @method('PUT')
        
        <!-- Basic Information -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Basic Information</h3>
                <p class="mt-1 text-sm text-gray-600">Update employee's personal and identification details</p>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                        <input type="text" 
                               id="first_name" 
                               name="first_name" 
                               value="{{ old('first_name', $employee->first_name) }}"
                               class="enterprise-input @error('first_name') border-red-300 @enderror" 
                               required>
                        @error('first_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
                        <input type="text" 
                               id="last_name" 
                               name="last_name" 
                               value="{{ old('last_name', $employee->last_name) }}"
                               class="enterprise-input @error('last_name') border-red-300 @enderror" 
                               required>
                        @error('last_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="employee_id" class="block text-sm font-medium text-gray-700 mb-2">Employee ID *</label>
                        <input type="text" 
                               id="employee_id" 
                               name="employee_id" 
                               value="{{ old('employee_id', $employee->employee_id) }}"
                               class="enterprise-input @error('employee_id') border-red-300 @enderror" 
                               required>
                        @error('employee_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="biometric_id" class="block text-sm font-medium text-gray-700 mb-2">Biometric ID</label>
                        <input type="text" 
                               id="biometric_id" 
                               name="biometric_id" 
                               value="{{ old('biometric_id', $employee->biometric_id) }}"
                               class="enterprise-input @error('biometric_id') border-red-300 @enderror">
                        @error('biometric_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email', $employee->email) }}"
                               class="enterprise-input @error('email') border-red-300 @enderror">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                        <input type="text" 
                               id="phone" 
                               name="phone" 
                               value="{{ old('phone', $employee->phone) }}"
                               class="enterprise-input @error('phone') border-red-300 @enderror">
                        @error('phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Employment Details -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Employment Details</h3>
                <p class="mt-1 text-sm text-gray-600">Position, department, and work schedule information</p>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="position" class="block text-sm font-medium text-gray-700 mb-2">Position *</label>
                        <input type="text" 
                               id="position" 
                               name="position" 
                               value="{{ old('position', $employee->position) }}"
                               class="enterprise-input @error('position') border-red-300 @enderror" 
                               required>
                        @error('position')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="department" class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                        <select id="department" 
                                name="department" 
                                class="enterprise-input @error('department') border-red-300 @enderror">
                            <option value="">Select Department</option>
                            <option value="service" {{ old('department', $employee->department) == 'service' ? 'selected' : '' }}>Service</option>
                            <option value="sales" {{ old('department', $employee->department) == 'sales' ? 'selected' : '' }}>Sales</option>
                            <option value="administration" {{ old('department', $employee->department) == 'administration' ? 'selected' : '' }}>Administration</option>
                            <option value="management" {{ old('department', $employee->department) == 'management' ? 'selected' : '' }}>Management</option>
                        </select>
                        @error('department')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="hourly_rate" class="block text-sm font-medium text-gray-700 mb-2">Hourly Rate (LKR) *</label>
                        <input type="number" 
                               step="0.01"
                               id="hourly_rate" 
                               name="hourly_rate" 
                               value="{{ old('hourly_rate', $employee->hourly_rate) }}"
                               class="enterprise-input @error('hourly_rate') border-red-300 @enderror" 
                               required>
                        @error('hourly_rate')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="status" 
                                name="status" 
                                class="enterprise-input @error('status') border-red-300 @enderror">
                            <option value="active" {{ old('status', $employee->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $employee->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="terminated" {{ old('status', $employee->status) == 'terminated' ? 'selected' : '' }}>Terminated</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="normal_start_time" class="block text-sm font-medium text-gray-700 mb-2">Shift Start Time</label>
                        <input type="time" 
                               id="normal_start_time" 
                               name="normal_start_time" 
                               value="{{ old('normal_start_time', $employee->normal_start_time) }}"
                               class="enterprise-input @error('normal_start_time') border-red-300 @enderror">
                        @error('normal_start_time')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="normal_end_time" class="block text-sm font-medium text-gray-700 mb-2">Shift End Time</label>
                        <input type="time" 
                               id="normal_end_time" 
                               name="normal_end_time" 
                               value="{{ old('normal_end_time', $employee->normal_end_time) }}"
                               class="enterprise-input @error('normal_end_time') border-red-300 @enderror">
                        @error('normal_end_time')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="hire_date" class="block text-sm font-medium text-gray-700 mb-2">Hire Date</label>
                        <input type="date" 
                               id="hire_date" 
                               name="hire_date" 
                               value="{{ old('hire_date', $employee->hire_date?->format('Y-m-d')) }}"
                               class="enterprise-input @error('hire_date') border-red-300 @enderror">
                        @error('hire_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row justify-end space-y-3 sm:space-y-0 sm:space-x-4 pt-8">
            <a href="{{ route('employees.show', $employee) }}" 
               class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 shadow-sm text-base font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                Cancel
            </a>
            <button type="submit" 
                    class="enterprise-btn-primary inline-flex items-center justify-center px-6 py-3 text-base font-medium rounded-lg shadow-sm">
                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                </svg>
                Update Employee
            </button>
        </div>
    </form>
</div>
@endsection
