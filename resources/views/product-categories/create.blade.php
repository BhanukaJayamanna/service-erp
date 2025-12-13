@extends('layouts.enterprise')

@section('header')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Add Product Category</h1>
        <p class="mt-2 text-sm text-gray-600">Create a new product category</p>
    </div>
    <div>
        <a href="{{ route('product-categories.index') }}" class="enterprise-btn-secondary">
            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Categories
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="enterprise-card">
        <form method="POST" action="{{ route('product-categories.store') }}">
            @csrf
            
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Category Information</h3>
            </div>

            <div class="px-6 py-6 space-y-6">
                <!-- Category Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Category Name *</label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           value="{{ old('name') }}"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-300 @enderror"
                           placeholder="e.g., Engine Oil, Brake Parts">
                    @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Category Code -->
                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700">Category Code</label>
                    <input type="text" 
                           name="code" 
                           id="code" 
                           value="{{ old('code') }}"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('code') border-red-300 @enderror"
                           placeholder="e.g., ENG001 (auto-generated if empty)">
                    @error('code')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">Leave empty to auto-generate</p>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" 
                              id="description" 
                              rows="3"
                              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-300 @enderror"
                              placeholder="Brief description of the category...">{{ old('description') }}</textarea>
                    @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Category Color -->
                    <div>
                        <label for="color" class="block text-sm font-medium text-gray-700">Category Color</label>
                        <div class="mt-1 flex items-center space-x-3">
                            <input type="color" 
                                   name="color" 
                                   id="color" 
                                   value="{{ old('color', '#3B82F6') }}"
                                   class="h-10 w-20 border-gray-300 rounded-md @error('color') border-red-300 @enderror">
                            <span class="text-sm text-gray-500">Used for category identification</span>
                        </div>
                        @error('color')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Default Markup -->
                    <div>
                        <label for="default_markup_percentage" class="block text-sm font-medium text-gray-700">Default Markup %</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <input type="number" 
                                   name="default_markup_percentage" 
                                   id="default_markup_percentage" 
                                   value="{{ old('default_markup_percentage', '0') }}"
                                   step="0.01"
                                   min="0"
                                   max="999.99"
                                   class="block w-full pr-8 border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 @error('default_markup_percentage') border-red-300 @enderror">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">%</span>
                            </div>
                        </div>
                        @error('default_markup_percentage')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Icon Class -->
                    <div>
                        <label for="icon" class="block text-sm font-medium text-gray-700">Icon Class (Optional)</label>
                        <input type="text" 
                               name="icon" 
                               id="icon" 
                               value="{{ old('icon') }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('icon') border-red-300 @enderror"
                               placeholder="e.g., fas fa-cog">
                        @error('icon')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Sort Order -->
                    <div>
                        <label for="sort_order" class="block text-sm font-medium text-gray-700">Sort Order</label>
                        <input type="number" 
                               name="sort_order" 
                               id="sort_order" 
                               value="{{ old('sort_order', '0') }}"
                               min="0"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('sort_order') border-red-300 @enderror">
                        @error('sort_order')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Active Status -->
                <div class="flex items-center">
                    <input type="checkbox" 
                           name="is_active" 
                           id="is_active" 
                           value="1"
                           {{ old('is_active', true) ? 'checked' : '' }}
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="is_active" class="ml-2 block text-sm text-gray-900">
                        Active (category is available for use)
                    </label>
                </div>
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3">
                <a href="{{ route('product-categories.index') }}" class="enterprise-btn-secondary">Cancel</a>
                <button type="submit" class="enterprise-btn-primary">Create Category</button>
            </div>
        </form>
    </div>
</div>
@endsection