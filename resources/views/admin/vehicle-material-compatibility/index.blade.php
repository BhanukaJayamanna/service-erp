@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Vehicle-Material Compatibility
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Manage material compatibility rules for vehicles
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('admin.vehicle-material-compatibility.create') }}" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add Compatibility Rule
            </a>
        </span>
    </div>
@endsection

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Search and Filters -->
    <div class="bg-white shadow rounded-lg mb-8">
        <div class="px-6 py-4">
            <form method="GET" action="{{ route('admin.vehicle-material-compatibility.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Search -->
                    <div>
                        <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}" 
                               placeholder="Search by make, model, or product..."
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                    
                    <!-- Vehicle Make Filter -->
                    <div>
                        <label for="make" class="block text-sm font-medium text-gray-700">Vehicle Make</label>
                        <select name="make" id="make" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="">All Makes</option>
                            @foreach($vehicleMakes as $make)
                                <option value="{{ $make }}" {{ request('make') == $make ? 'selected' : '' }}>
                                    {{ ucfirst($make) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Compatibility Type Filter -->
                    <div>
                        <label for="compatibility_type" class="block text-sm font-medium text-gray-700">Compatibility Type</label>
                        <select name="compatibility_type" id="compatibility_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="">All Types</option>
                            <option value="required" {{ request('compatibility_type') == 'required' ? 'selected' : '' }}>Required</option>
                            <option value="recommended" {{ request('compatibility_type') == 'recommended' ? 'selected' : '' }}>Recommended</option>
                            <option value="alternative" {{ request('compatibility_type') == 'alternative' ? 'selected' : '' }}>Alternative</option>
                            <option value="incompatible" {{ request('compatibility_type') == 'incompatible' ? 'selected' : '' }}>Incompatible</option>
                        </select>
                    </div>
                    
                    <!-- Status Filter -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="status" id="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <svg class="-ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        Filter
                    </button>
                    <a href="{{ route('admin.vehicle-material-compatibility.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Clear Filters
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Compatibility Rules Table -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vehicle</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Compatibility</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Specification</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($compatibilities as $compatibility)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $compatibility->display_name }}</div>
                            @if($compatibility->engine_type || $compatibility->transmission)
                                <div class="text-sm text-gray-500">
                                    @if($compatibility->engine_type)
                                        {{ ucfirst($compatibility->engine_type) }}
                                    @endif
                                    @if($compatibility->engine_type && $compatibility->transmission)
                                        •
                                    @endif
                                    @if($compatibility->transmission)
                                        {{ ucfirst($compatibility->transmission) }}
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $compatibility->product->name }}</div>
                            @if($compatibility->product->code)
                                <div class="text-sm text-gray-500">{{ $compatibility->product->code }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $compatibility->compatibility_type === 'required' ? 'bg-red-100 text-red-800' : '' }}
                                {{ $compatibility->compatibility_type === 'recommended' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $compatibility->compatibility_type === 'alternative' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $compatibility->compatibility_type === 'incompatible' ? 'bg-gray-100 text-gray-800' : '' }}">
                                {{ ucfirst($compatibility->compatibility_type) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            @if($compatibility->quantity_min || $compatibility->quantity_max)
                                @if($compatibility->quantity_min && $compatibility->quantity_max)
                                    @if($compatibility->quantity_min == $compatibility->quantity_max)
                                        {{ $compatibility->quantity_min }}
                                    @else
                                        {{ $compatibility->quantity_min }} - {{ $compatibility->quantity_max }}
                                    @endif
                                @elseif($compatibility->quantity_min)
                                    {{ $compatibility->quantity_min }}+
                                @else
                                    Up to {{ $compatibility->quantity_max }}
                                @endif
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $compatibility->specification ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $compatibility->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $compatibility->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <a href="{{ route('admin.vehicle-material-compatibility.show', $compatibility) }}" class="text-indigo-600 hover:text-indigo-900">View</a>
                            <a href="{{ route('admin.vehicle-material-compatibility.edit', $compatibility) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                            <form class="inline" method="POST" action="{{ route('admin.vehicle-material-compatibility.destroy', $compatibility) }}" onsubmit="return confirm('Are you sure you want to delete this compatibility rule?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m13-8l-4 4m0 0l-4-4m4 4V3" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No compatibility rules</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by creating a new compatibility rule.</p>
                            <div class="mt-6">
                                <a href="{{ route('admin.vehicle-material-compatibility.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    Add Compatibility Rule
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($compatibilities->hasPages())
        <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
            {{ $compatibilities->links() }}
        </div>
        @endif
    </div>
</div>
@endsection