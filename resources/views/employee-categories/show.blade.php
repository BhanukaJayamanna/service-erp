@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <nav class="flex" aria-label="Breadcrumb">
            <ol role="list" class="flex items-center space-x-4">
                <li>
                    <div>
                        <a href="{{ route('employee-categories.index') }}" class="text-gray-400 hover:text-gray-500">
                            <svg class="h-5 w-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                            </svg>
                            <span class="sr-only">Employee Categories</span>
                        </a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="h-5 w-5 flex-shrink-0 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                        </svg>
                        <span class="ml-4 text-sm font-medium text-gray-500">{{ $employeeCategory->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>
        <div class="mt-2 flex items-center space-x-5">
            <div class="flex items-center space-x-3">
                <div class="h-12 w-12 rounded-full flex items-center justify-center" 
                     style="background-color: {{ $employeeCategory->color }};">
                    <span class="text-lg font-medium text-white">{{ substr($employeeCategory->name, 0, 1) }}</span>
                </div>
                <div>
                    <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                        {{ $employeeCategory->name }}
                    </h2>
                    <p class="text-sm text-gray-500">{{ $employeeCategory->description }}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        @if(Auth::user()->isAdmin())
            <span class="ml-3">
                <a href="{{ route('employee-categories.edit', $employeeCategory) }}" class="enterprise-btn-primary">
                    <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                    </svg>
                    Edit Category
                </a>
            </span>
        @endif
    </div>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Category Details -->
    <div class="enterprise-card rounded-xl">
        <div class="px-6 py-4">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Category Information</h3>
            
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Name</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $employeeCategory->name }}</dd>
                </div>
                
                <div>
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="mt-1">
                        @if($employeeCategory->is_active)
                            <span class="inline-flex items-center rounded-full bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Active</span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10">Inactive</span>
                        @endif
                    </dd>
                </div>
                
                <div>
                    <dt class="text-sm font-medium text-gray-500">Color</dt>
                    <dd class="mt-1 flex items-center space-x-2">
                        <div class="h-6 w-6 rounded-full border border-gray-300" style="background-color: {{ $employeeCategory->color }};"></div>
                        <span class="text-sm text-gray-900">{{ $employeeCategory->color }}</span>
                    </dd>
                </div>
                
                <div>
                    <dt class="text-sm font-medium text-gray-500">Total Employees</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $employeeCategory->employees->count() }}</dd>
                </div>
                
                @if($employeeCategory->description)
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Description</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $employeeCategory->description }}</dd>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Employees in this Category -->
    <div class="enterprise-card rounded-xl">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Employees in this Category</h3>
        </div>
        
        @if($employeeCategory->employees->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($employeeCategory->employees as $employee)
                    <div class="px-6 py-4">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0">
                                <div class="h-10 w-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                    <span class="text-sm font-medium text-white">{{ substr($employee->name, 0, 1) }}</span>
                                </div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center space-x-3">
                                    <p class="text-sm font-medium text-gray-900">
                                        <a href="{{ route('employees.show', $employee) }}" class="hover:underline">{{ $employee->name }}</a>
                                    </p>
                                    <span class="inline-flex items-center rounded-full bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">
                                        {{ $employee->employee_id }}
                                    </span>
                                </div>
                                <div class="flex items-center space-x-4 mt-1">
                                    <p class="text-xs text-gray-500">{{ $employee->position }}</p>
                                    <p class="text-xs text-gray-500">{{ ucfirst(str_replace('_', ' ', $employee->department)) }}</p>
                                    @if($employee->phone)
                                        <p class="text-xs text-gray-500">{{ $employee->phone }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                @if($employee->status === 'active')
                                    <span class="inline-flex items-center rounded-full bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Active</span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10">{{ ucfirst($employee->status) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="px-6 py-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No employees assigned</h3>
                <p class="mt-1 text-sm text-gray-500">No employees are currently assigned to this category.</p>
                <div class="mt-6">
                    <a href="{{ route('employees.create') }}" class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500">
                        <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                        </svg>
                        Add Employee
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection