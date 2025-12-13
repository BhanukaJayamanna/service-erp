@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Import Customers
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                </svg>
                Upload customer data from CSV file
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
<div class="max-w-4xl mx-auto">
    <!-- Import Instructions -->
    <div class="enterprise-card rounded-xl mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Import Instructions</h3>
        </div>
        <div class="px-6 py-6">
            <div class="prose max-w-none">
                <p class="text-gray-700 mb-4">Please follow these guidelines when preparing your CSV file:</p>
                <ul class="list-disc pl-5 space-y-2 text-gray-600">
                    <li><strong>Required columns:</strong> Name, Phone</li>
                    <li><strong>Optional columns:</strong> Email, Address, Date of Birth</li>
                    <li><strong>Column order:</strong> Name, Email, Phone, Address, Date of Birth</li>
                    <li><strong>Date format:</strong> YYYY/MM/DD (e.g., 1990/01/15)</li>
                    <li><strong>File format:</strong> CSV (.csv) or text (.txt)</li>
                    <li><strong>File size:</strong> Maximum 2MB</li>
                </ul>
                
                <div class="mt-4 p-4 bg-blue-50 rounded-lg">
                    <h4 class="font-medium text-blue-900 mb-2">Sample CSV Format:</h4>
                    <code class="text-sm text-blue-800">
                        Name,Email,Phone,Address,Date of Birth<br>
                        John Doe,john@example.com,+94771234567,123 Main St,1985/06/15<br>
                        Jane Smith,jane@example.com,+94779876543,456 Oak Ave,1992/12/08
                    </code>
                </div>
            </div>
        </div>
    </div>

    <!-- Import Form -->
    <div class="enterprise-card rounded-xl">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Upload CSV File</h3>
        </div>
        <div class="px-6 py-6">
            <form action="{{ route('customers.process-import') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                
                <div>
                    <label for="file" class="block text-sm font-medium text-gray-700 mb-2">Choose CSV File *</label>
                    <input type="file" 
                           id="file" 
                           name="file" 
                           accept=".csv,.txt" 
                           class="enterprise-input" 
                           required>
                    @error('file')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                    <button type="button" onclick="window.history.back()" class="enterprise-btn-secondary">
                        Cancel
                    </button>
                    <button type="submit" class="enterprise-btn-primary">
                        <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                        Import Customers
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if(session('warning') && session('errors'))
        <div class="mt-6 enterprise-card rounded-xl border-yellow-200 bg-yellow-50">
            <div class="px-6 py-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800">Import Completed with Errors</h3>
                        <div class="mt-2 text-sm text-yellow-700">
                            <p class="mb-3">{{ session('warning') }}</p>
                            <div class="max-h-40 overflow-y-auto">
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach(session('errors') as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection