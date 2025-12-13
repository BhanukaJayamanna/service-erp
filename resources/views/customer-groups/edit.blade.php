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
                        <a href="{{ route('customer-groups.show', $customerGroup) }}" class="ml-4 text-sm font-medium text-gray-500 hover:text-gray-700">{{ $customerGroup->name }}</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="h-5 w-5 flex-shrink-0 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" />
                        </svg>
                        <span class="ml-4 text-sm font-medium text-gray-500">Edit</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h2 class="mt-2 text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Edit Customer Group
        </h2>
    </div>
@endsection

@section('content')
<form method="POST" action="{{ route('customer-groups.update', $customerGroup) }}" class="space-y-6">
    @csrf
    @method('PUT')
    
    <div class="enterprise-card rounded-xl">
        <div class="px-6 py-4">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Group Details</h3>
            
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="name" class="block text-sm font-medium leading-6 text-gray-900">Group Name *</label>
                    <div class="mt-2">
                        <input type="text" 
                               name="name" 
                               id="name" 
                               value="{{ old('name', $customerGroup->name) }}"
                               class="enterprise-input @error('name') border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500 @enderror" 
                               placeholder="e.g., Lorry Owners, Car Owners, SUV Owners"
                               required>
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="block text-sm font-medium leading-6 text-gray-900">Description</label>
                    <div class="mt-2">
                        <textarea name="description" 
                                  id="description" 
                                  rows="3" 
                                  class="enterprise-input @error('description') border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500 @enderror"
                                  placeholder="Describe this customer group and its purpose...">{{ old('description', $customerGroup->description) }}</textarea>
                        @error('description')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="color" class="block text-sm font-medium leading-6 text-gray-900">Group Color</label>
                    <div class="mt-2">
                        <input type="color" 
                               name="color" 
                               id="color" 
                               value="{{ old('color', $customerGroup->color) }}"
                               class="h-10 w-20 border border-gray-300 rounded-md cursor-pointer @error('color') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror">
                        @error('color')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <p class="mt-1 text-sm text-gray-500">Choose a color to represent this group</p>
                </div>

                <div>
                    <label for="is_active" class="block text-sm font-medium leading-6 text-gray-900">Status</label>
                    <div class="mt-2">
                        <div class="flex items-center">
                            <input type="checkbox" 
                                   name="is_active" 
                                   id="is_active" 
                                   value="1"
                                   {{ old('is_active', $customerGroup->is_active) ? 'checked' : '' }}
                                   class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-600">
                            <label for="is_active" class="ml-2 text-sm text-gray-900">Active</label>
                        </div>
                        <p class="mt-1 text-sm text-gray-500">Inactive groups won't be available for new customers</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex justify-end space-x-3">
        <a href="{{ route('customer-groups.show', $customerGroup) }}" class="enterprise-btn-secondary">
            Cancel
        </a>
        <button type="submit" class="enterprise-btn-primary">
            Update Group
        </button>
    </div>
</form>
@endsection