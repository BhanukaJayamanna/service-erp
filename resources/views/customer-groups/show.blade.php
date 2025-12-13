@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <nav class="flex" aria-label="Breadcrumb">
            <ol role="list" class="flex items-center space-x-4">
                <li>
                    <div>
                        <a href="{{ route('customer-groups.index') }}" class="text-gray-400 hover:text-gray-500">
                            <svg class="h-5 w-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                            </svg>
                            <span class="sr-only">Customer Groups</span>
                        </a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="h-5 w-5 flex-shrink-0 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" />
                        </svg>
                        <span class="ml-4 text-sm font-medium text-gray-500">{{ $customerGroup->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>
        
        <div class="mt-2 flex items-center">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="h-12 w-12 rounded-lg flex items-center justify-center text-white font-bold text-lg"
                         style="background-color: {{ $customerGroup->color }}">
                        <span class="text-lg font-medium text-white">{{ substr($customerGroup->name, 0, 1) }}</span>
                    </div>
                </div>
                <div>
                    <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                        {{ $customerGroup->name }}
                    </h2>
                    <p class="text-sm text-gray-500">{{ $customerGroup->description }}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        @if(Auth::user()->isAdmin())
            <span class="ml-3">
                <a href="{{ route('customer-groups.edit', $customerGroup) }}" class="enterprise-btn-primary">
                    <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                    </svg>
                    Edit Group
                </a>
            </span>
        @endif
        <span class="ml-3">
            <a href="{{ route('customer-groups.index') }}" class="enterprise-btn-secondary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3" />
                </svg>
                Back to Groups
            </a>
        </span>
    </div>
@endsection

@section('content')
<div class="space-y-8">
    <!-- Group Details -->
    <div class="enterprise-card">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Group Information</h3>
        </div>
        <div class="px-6 py-4">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Group Name</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $customerGroup->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="mt-1">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $customerGroup->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $customerGroup->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Description</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $customerGroup->description ?: 'No description provided' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Group Color</dt>
                    <dd class="mt-1 flex items-center">
                        <div class="h-6 w-6 rounded-full border border-gray-300 mr-2" style="background-color: {{ $customerGroup->color }}"></div>
                        <span class="text-sm text-gray-900">{{ $customerGroup->color }}</span>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Total Customers</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $customerGroup->customers->count() }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Customers in this Group -->
    @if($customerGroup->customers->count() > 0)
        <div class="enterprise-card">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Customers in this Group</h3>
            </div>
            <div class="overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="enterprise-table-header">Customer</th>
                            <th class="enterprise-table-header">Contact</th>
                            <th class="enterprise-table-header">Status</th>
                            <th class="enterprise-table-header">Vehicles</th>
                            <th class="enterprise-table-header">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($customerGroup->customers as $customer)
                            <tr class="hover:bg-gray-50">
                                <td class="enterprise-table-cell">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                                <span class="text-sm font-medium text-blue-800">{{ substr($customer->name, 0, 1) }}</span>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $customer->name }}</div>
                                            <div class="text-sm text-gray-500">ID: {{ $customer->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="enterprise-table-cell">
                                    <div class="text-sm text-gray-900">{{ $customer->phone }}</div>
                                    @if($customer->email)
                                        <div class="text-sm text-gray-500">{{ $customer->email }}</div>
                                    @endif
                                </td>
                                <td class="enterprise-table-cell">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $customer->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ ucfirst($customer->status) }}
                                    </span>
                                </td>
                                <td class="enterprise-table-cell">
                                    <div class="text-sm text-gray-900">{{ $customer->vehicles->count() }} vehicles</div>
                                </td>
                                <td class="enterprise-table-cell">
                                    <a href="{{ route('customers.show', $customer) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="enterprise-card">
            <div class="px-6 py-4 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No customers yet</h3>
                <p class="mt-1 text-sm text-gray-500">This group doesn't have any customers assigned yet.</p>
                @if(Auth::user()->isAdmin())
                    <div class="mt-6">
                        <a href="{{ route('customers.create') }}?group={{ $customerGroup->id }}" class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500">
                            <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                            </svg>
                            Add Customer
                        </a>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection