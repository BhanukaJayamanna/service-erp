@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Add New Employee
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM3 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
                </svg>
                Human Resources Management
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('employees.index') }}" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M7.72 12.53a.75.75 0 010-1.06L10.94 8.25H6.5a.75.75 0 010-1.5h6.44l-3.22-3.22a.75.75 0 111.06-1.06l4.5 4.5a.75.75 0 010 1.06l-4.5 4.5a.75.75 0 01-1.06 0z" clip-rule="evenodd" />
                </svg>
                Back to Employees
            </a>
        </span>
    </div>
@endsection

@section('content')
<div class="max-w-6xl mx-auto py-6">
    <form method="POST" action="{{ route('employees.store') }}" enctype="multipart/form-data" class="space-y-8">
        @csrf
        
        <!-- Personal Information -->
        <div class="enterprise-card rounded-xl">
            <div class="enterprise-card-header">
                <h3 class="enterprise-card-title">Personal Information</h3>
                <p class="enterprise-card-subtitle">Enter employee's personal and contact details</p>
            </div>
            <div class="enterprise-card-body">
                <!-- Photo Upload Section -->
                <div class="flex items-center space-x-6 pb-6 border-b border-gray-200 mb-6">
                    <div class="flex-shrink-0">
                        <div class="h-20 w-20 rounded-full bg-gray-100 flex items-center justify-center ring-4 ring-gray-50">
                            <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Employee Photo</label>
                        <input type="file" 
                               name="photo"
                               accept="image/*" 
                               class="enterprise-file-input @error('photo') border-red-300 @enderror">
                        @error('photo')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">JPG, PNG up to 2MB</p>
                    </div>
                </div>

                <!-- Name and ID Row -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3 mb-6">
                    <div>
                        <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                        <input type="text" 
                               id="first_name" 
                               name="first_name" 
                               value="{{ old('first_name') }}"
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
                               value="{{ old('last_name') }}"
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
                               value="{{ old('employee_id', 'EMP' . date('Y') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT)) }}"
                               class="enterprise-input @error('employee_id') border-red-300 @enderror"
                               required>
                        @error('employee_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Personal Details Row -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3 mb-6">
                    <div>
                        <label for="date_of_birth" class="block text-sm font-medium text-gray-700 mb-2">Date of Birth</label>
                        <input type="date"
                               id="date_of_birth"
                               name="date_of_birth"
                               value="{{ old('date_of_birth') }}"
                               class="enterprise-input @error('date_of_birth') border-red-300 @enderror"
                               placeholder="YYYY/MM/DD">
                        @error('date_of_birth')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">Gender</label>
                        <select id="gender" 
                                name="gender" 
                                class="enterprise-input @error('gender') border-red-300 @enderror">
                            <option value="">Select Gender</option>
                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('gender')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
                        <input type="tel" 
                               id="phone" 
                               name="phone" 
                               value="{{ old('phone') }}"
                               class="enterprise-input @error('phone') border-red-300 @enderror" 
                               required>
                        @error('phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Email and Address Row -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 mb-6">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}"
                               class="enterprise-input @error('email') border-red-300 @enderror">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                        <textarea id="address" 
                                  name="address" 
                                  rows="3" 
                                  class="enterprise-input @error('address') border-red-300 @enderror" 
                                  placeholder="Complete residential address...">{{ old('address') }}</textarea>
                        @error('address')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Employment Details -->
        <div class="enterprise-card rounded-xl">
            <div class="enterprise-card-header">
                <h3 class="enterprise-card-title">Employment Details</h3>
                <p class="enterprise-card-subtitle">Job position, department, and employment information</p>
            </div>
            <div class="enterprise-card-body">
                <!-- Position and Department Row -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 mb-6">
                    <div>
                        <label for="position" class="block text-sm font-medium text-gray-700 mb-2">Job Position *</label>
                        <input type="text" 
                               id="position" 
                               name="position" 
                               value="{{ old('position') }}"
                               class="enterprise-input @error('position') border-red-300 @enderror" 
                               placeholder="e.g., Senior Technician, Service Advisor"
                               required>
                        @error('position')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="department" class="block text-sm font-medium text-gray-700 mb-2">Department *</label>
                        <select id="department" 
                                name="department" 
                                class="enterprise-input @error('department') border-red-300 @enderror" 
                                required>
                            <option value="">Select Department</option>
                            <option value="service" {{ old('department') == 'service' ? 'selected' : '' }}>Service Department</option>
                            <option value="sales" {{ old('department') == 'sales' ? 'selected' : '' }}>Sales Department</option>
                            <option value="administration" {{ old('department') == 'administration' ? 'selected' : '' }}>Administration</option>
                            <option value="management" {{ old('department') == 'management' ? 'selected' : '' }}>Management</option>
                        </select>
                        @error('department')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Category and Hire Date Row -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 mb-6">
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                        <select id="category_id" 
                                name="category_id" 
                                class="enterprise-input @error('category_id') border-red-300 @enderror">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Employee classification category</p>
                    </div>

                    <div>
                        <label for="hire_date" class="block text-sm font-medium text-gray-700 mb-2">Hire Date *</label>
                        <input type="date" 
                               id="hire_date" 
                               name="hire_date" 
                               value="{{ old('hire_date') }}"
                               class="enterprise-input @error('hire_date') border-red-300 @enderror" 
                               placeholder="yyyy/mm/dd"
                               required>
                        @error('hire_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Employment Type and Shift Row -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3 mb-6">
                    <div>
                        <label for="employment_type" class="block text-sm font-medium text-gray-700 mb-2">Employment Type</label>
                        <select id="employment_type" 
                                name="employment_type" 
                                class="enterprise-input @error('employment_type') border-red-300 @enderror">
                            <option value="">Select Type</option>
                            <option value="full_time" {{ old('employment_type') == 'full_time' ? 'selected' : '' }}>Full Time</option>
                            <option value="part_time" {{ old('employment_type') == 'part_time' ? 'selected' : '' }}>Part Time</option>
                            <option value="contract" {{ old('employment_type') == 'contract' ? 'selected' : '' }}>Contract</option>
                            <option value="temporary" {{ old('employment_type') == 'temporary' ? 'selected' : '' }}>Temporary</option>
                        </select>
                        @error('employment_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="shift" class="block text-sm font-medium text-gray-700 mb-2">Shift Schedule</label>
                        <select id="shift" 
                                name="shift" 
                                class="enterprise-input @error('shift') border-red-300 @enderror">
                            <option value="">Select Shift</option>
                            <option value="morning" {{ old('shift') == 'morning' ? 'selected' : '' }}>Morning (8 AM - 4 PM)</option>
                            <option value="evening" {{ old('shift') == 'evening' ? 'selected' : '' }}>Evening (4 PM - 12 AM)</option>
                            <option value="night" {{ old('shift') == 'night' ? 'selected' : '' }}>Night (12 AM - 8 AM)</option>
                            <option value="rotating" {{ old('shift') == 'rotating' ? 'selected' : '' }}>Rotating Shifts</option>
                        </select>
                        @error('shift')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="supervisor_id" class="block text-sm font-medium text-gray-700 mb-2">Reports To</label>
                        <select id="supervisor_id" 
                                name="supervisor_id" 
                                class="enterprise-input @error('supervisor_id') border-red-300 @enderror">
                            <option value="">Select Supervisor</option>
                            @foreach($supervisors as $supervisor)
                                <option value="{{ $supervisor->id }}" {{ old('supervisor_id') == $supervisor->id ? 'selected' : '' }}>{{ $supervisor->name }}</option>
                            @endforeach
                        </select>
                        @error('supervisor_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Compensation & Status -->
        <div class="enterprise-card rounded-xl">
            <div class="enterprise-card-header">
                <h3 class="enterprise-card-title">Compensation & Status</h3>
                <p class="enterprise-card-subtitle">Salary, compensation details, and employment status</p>
            </div>
            <div class="enterprise-card-body">
                <!-- Salary Row -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3 mb-6">
                    <div>
                        <label for="basic_salary" class="block text-sm font-medium text-gray-700 mb-2">Monthly Salary (LKR) *</label>
                        <input type="number" 
                               id="basic_salary" 
                               name="basic_salary" 
                               value="{{ old('basic_salary') }}"
                               class="enterprise-input @error('basic_salary') border-red-300 @enderror" 
                               placeholder="0.00"
                               step="0.01"
                               min="0"
                               required>
                        @error('basic_salary')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="hourly_rate" class="block text-sm font-medium text-gray-700 mb-2">Hourly Rate (LKR)</label>
                        <input type="number" 
                               id="hourly_rate" 
                               name="hourly_rate" 
                               value="{{ old('hourly_rate') }}"
                               class="enterprise-input @error('hourly_rate') border-red-300 @enderror" 
                               placeholder="0.00"
                               step="0.01"
                               min="0">
                        @error('hourly_rate')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Employment Status *</label>
                        <select id="status" 
                                name="status" 
                                class="enterprise-input @error('status') border-red-300 @enderror"
                                required>
                            <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="on_leave" {{ old('status') == 'on_leave' ? 'selected' : '' }}>On Leave</option>
                            <option value="terminated" {{ old('status') == 'terminated' ? 'selected' : '' }}>Terminated</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                <!-- Work Schedule Row -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 mb-6">
                    <div>
                        <label for="normal_start_time" class="block text-sm font-medium text-gray-700 mb-2">Normal Start Time *</label>
                        <input type="time" 
                               id="normal_start_time" 
                               name="normal_start_time" 
                               value="{{ old('normal_start_time') }}"
                               class="enterprise-input @error('normal_start_time') border-red-300 @enderror"
                               required>
                        @error('normal_start_time')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="normal_end_time" class="block text-sm font-medium text-gray-700 mb-2">Normal End Time *</label>
                        <input type="time" 
                               id="normal_end_time" 
                               name="normal_end_time" 
                               value="{{ old('normal_end_time') }}"
                               class="enterprise-input @error('normal_end_time') border-red-300 @enderror"
                               required>
                        @error('normal_end_time')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Additional Compensation Row -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <div>
                        <label for="commission_rate" class="block text-sm font-medium text-gray-700 mb-2">Commission Rate (%)</label>
                        <input type="number" 
                               id="commission_rate" 
                               name="commission_rate" 
                               value="{{ old('commission_rate') }}"
                               class="enterprise-input @error('commission_rate') border-red-300 @enderror" 
                               placeholder="0.0"
                               step="0.1"
                               min="0"
                               max="100">
                        @error('commission_rate')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="probation_period" class="block text-sm font-medium text-gray-700 mb-2">Probation Period (Months)</label>
                        <input type="number" 
                               id="probation_period" 
                               name="probation_period" 
                               value="{{ old('probation_period') }}"
                               class="enterprise-input @error('probation_period') border-red-300 @enderror" 
                               placeholder="0"
                               min="0">
                        @error('probation_period')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Identification & Banking -->
        <div class="enterprise-card rounded-xl">
            <div class="enterprise-card-header">
                <h3 class="enterprise-card-title">Identification & Banking</h3>
                <p class="enterprise-card-subtitle">Identity documents and banking information</p>
            </div>
            <div class="enterprise-card-body">
                <!-- ID Documents Row -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 mb-6">
                    <div>
                        <label for="national_id" class="block text-sm font-medium text-gray-700 mb-2">National ID</label>
                        <input type="text" 
                               id="national_id" 
                               name="national_id" 
                               value="{{ old('national_id') }}"
                               class="enterprise-input @error('national_id') border-red-300 @enderror" 
                               placeholder="Enter national identification number">
                        @error('national_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="passport_number" class="block text-sm font-medium text-gray-700 mb-2">Passport Number</label>
                        <input type="text" 
                               id="passport_number" 
                               name="passport_number" 
                               value="{{ old('passport_number') }}"
                               class="enterprise-input @error('passport_number') border-red-300 @enderror" 
                               placeholder="Enter passport number"
                               style="text-transform: uppercase;">
                        @error('passport_number')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Banking Information Row -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 mb-6">
                    <div>
                        <label for="bank_account" class="block text-sm font-medium text-gray-700 mb-2">Bank Account Number</label>
                        <input type="text" 
                               id="bank_account" 
                               name="bank_account" 
                               value="{{ old('bank_account') }}"
                               class="enterprise-input @error('bank_account') border-red-300 @enderror"
                               placeholder="Enter bank account number">
                        @error('bank_account')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="bank_name" class="block text-sm font-medium text-gray-700 mb-2">Bank Name</label>
                        <input type="text" 
                               id="bank_name" 
                               name="bank_name" 
                               value="{{ old('bank_name') }}"
                               class="enterprise-input @error('bank_name') border-red-300 @enderror"
                               placeholder="Enter bank name">
                        @error('bank_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Emergency Contact Row -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 mb-6">
                    <div>
                        <label for="emergency_contact_name" class="block text-sm font-medium text-gray-700 mb-2">Emergency Contact Name</label>
                        <input type="text" 
                               id="emergency_contact_name" 
                               name="emergency_contact_name" 
                               value="{{ old('emergency_contact_name') }}"
                               class="enterprise-input @error('emergency_contact_name') border-red-300 @enderror"
                               placeholder="Enter emergency contact name">
                        @error('emergency_contact_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="emergency_contact_phone" class="block text-sm font-medium text-gray-700 mb-2">Emergency Contact Phone</label>
                        <input type="tel" 
                               id="emergency_contact_phone" 
                               name="emergency_contact_phone" 
                               value="{{ old('emergency_contact_phone') }}"
                               class="enterprise-input @error('emergency_contact_phone') border-red-300 @enderror"
                               placeholder="Enter emergency contact phone">
                        @error('emergency_contact_phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Skills Section -->
                <div>
                    <label for="skills" class="block text-sm font-medium text-gray-700 mb-2">Skills & Certifications</label>
                    <textarea id="skills" 
                              name="skills" 
                              rows="3" 
                              class="enterprise-input @error('skills') border-red-300 @enderror" 
                              placeholder="List relevant skills, certifications, and qualifications...">{{ old('skills') }}</textarea>
                    @error('skills')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- System Access & Permissions -->
        <div class="enterprise-card rounded-xl">
            <div class="enterprise-card-header">
                <h3 class="enterprise-card-title">System Access & Permissions</h3>
                <p class="enterprise-card-subtitle">System access levels and authorization settings</p>
            </div>
            <div class="enterprise-card-body">
                <!-- System Access Row -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 mb-6">
                    <div>
                        <label for="biometric_id" class="block text-sm font-medium text-gray-700 mb-2">Biometric Device ID</label>
                        <input type="text" 
                               id="biometric_id" 
                               name="biometric_id" 
                               value="{{ old('biometric_id') }}"
                               class="enterprise-input @error('biometric_id') border-red-300 @enderror" 
                               placeholder="Fingerprint scanner ID">
                        @error('biometric_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="access_level" class="block text-sm font-medium text-gray-700 mb-2">System Access Level</label>
                        <select id="access_level" 
                                name="access_level" 
                                class="enterprise-input @error('access_level') border-red-300 @enderror">
                            <option value="">Select Access Level</option>
                            <option value="basic" {{ old('access_level') == 'basic' ? 'selected' : '' }}>Basic (View Only)</option>
                            <option value="standard" {{ old('access_level') == 'standard' ? 'selected' : '' }}>Standard (View & Edit)</option>
                            <option value="supervisor" {{ old('access_level') == 'supervisor' ? 'selected' : '' }}>Supervisor (Department Access)</option>
                            <option value="admin" {{ old('access_level') == 'admin' ? 'selected' : '' }}>Admin (Full Access)</option>
                        </select>
                        @error('access_level')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Permissions Checkboxes -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h4 class="text-sm font-medium text-gray-900 mb-3">Employee Permissions</h4>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="flex items-center">
                            <input id="can_login" 
                                   name="can_login" 
                                   type="checkbox" 
                                   value="1"
                                   {{ old('can_login') ? 'checked' : '' }}
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="can_login" class="ml-3 text-sm text-gray-700">
                                Allow system login access
                            </label>
                        </div>

                        <div class="flex items-center">
                            <input id="can_handle_cash" 
                                   name="can_handle_cash" 
                                   type="checkbox" 
                                   value="1"
                                   {{ old('can_handle_cash') ? 'checked' : '' }}
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="can_handle_cash" class="ml-3 text-sm text-gray-700">
                                Authorized for cash transactions
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Notes Section -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Additional Notes</label>
                    <textarea id="notes" 
                              name="notes" 
                              rows="3" 
                              class="enterprise-input @error('notes') border-red-300 @enderror" 
                              placeholder="Any additional information or special instructions...">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row justify-end space-y-3 sm:space-y-0 sm:space-x-4 pt-8">
            <a href="{{ route('employees.index') }}" 
               class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 shadow-sm text-base font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Cancel
            </a>
            <button type="submit" 
                    class="enterprise-btn enterprise-btn-primary inline-flex items-center justify-center px-6 py-3 text-base font-medium rounded-lg shadow-sm transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Add Employee
            </button>
        </div>
    </form>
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