@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Edit Role: {{ $role->name }}
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
                Modify role permissions and access levels
            </div>
        </div>
    </div>
    <div class="mt-4 flex sm:ml-4 sm:mt-0">
        <a href="{{ route('admin.roles.index') }}" class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
            <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            Back to Roles
        </a>
    </div>
@endsection

@section('content')
<div x-data="roleForm()" class="max-w-4xl mx-auto space-y-8">
    <form action="{{ route('admin.roles.update', $role) }}" method="POST" @submit="validateForm">
        @csrf
        @method('PUT')

        <!-- Basic Information -->
        <div class="bg-white shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl">
            <div class="px-4 py-6 sm:px-6">
                <h3 class="text-lg font-semibold leading-6 text-gray-900">Role Information</h3>
                <p class="mt-1 text-sm text-gray-600">Configure the basic settings for this role.</p>
            </div>
            <div class="border-t border-gray-200 px-4 py-6 sm:px-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-900">Role Name <span class="text-red-500">*</span></label>
                        <div class="mt-2">
                            <input type="text" x-model="form.name" @input="validateName"
                                   class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blue-600 sm:text-sm sm:leading-6"
                                   id="name" name="name" value="{{ old('name', $role->name) }}" required>
                            <p x-show="errors.name" x-text="errors.name" class="mt-1 text-sm text-red-600"></p>
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="guard_name" class="block text-sm font-medium text-gray-900">Guard Name <span class="text-red-500">*</span></label>
                        <div class="mt-2">
                            <select x-model="form.guard_name" @change="validateGuard"
                                    class="block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-blue-600 sm:text-sm sm:leading-6"
                                    id="guard_name" name="guard_name" required>
                                <option value="web" {{ old('guard_name', $role->guard_name) == 'web' ? 'selected' : '' }}>Web</option>
                                <option value="api" {{ old('guard_name', $role->guard_name) == 'api' ? 'selected' : '' }}>API</option>
                            </select>
                            <p x-show="errors.guard_name" x-text="errors.guard_name" class="mt-1 text-sm text-red-600"></p>
                            @error('guard_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Permissions Configuration -->
        <div class="bg-white shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl">
            <div class="px-4 py-6 sm:px-6">
                <h3 class="text-lg font-semibold leading-6 text-gray-900">Permissions Configuration</h3>
                <p class="mt-1 text-sm text-gray-600">Select the permissions that users with this role should have access to.</p>
            </div>
            <div class="border-t border-gray-200 px-4 py-6 sm:px-6">
                <div class="space-y-6">
                    @foreach($permissions as $module => $modulePermissions)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center">
                                    <input @change="toggleModule('{{ $module }}')" type="checkbox"
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-600 border-gray-300 rounded"
                                           id="module-{{ $module }}">
                                    <label for="module-{{ $module }}" class="ml-3 text-sm font-medium text-gray-900 capitalize">
                                        {{ str_replace('-', ' ', $module) }}
                                    </label>
                                </div>
                                <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-800">
                                    {{ $modulePermissions->count() }} permissions
                                </span>
                            </div>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach($modulePermissions as $permission)
                                    <div class="flex items-center">
                                        <input type="checkbox"
                                               class="h-4 w-4 text-blue-600 focus:ring-blue-600 border-gray-300 rounded permission-checkbox"
                                               id="permission-{{ $permission->id }}"
                                               name="permissions[]"
                                               value="{{ $permission->id }}"
                                               data-module="{{ $module }}"
                                               {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}>
                                        <label for="permission-{{ $permission->id }}" class="ml-3 text-sm text-gray-700">
                                            {{ $permission->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                @error('permissions')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.roles.index') }}" class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                Cancel
            </a>
            <button type="submit" :disabled="!isValid"
                    class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 disabled:opacity-50 disabled:cursor-not-allowed">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
                Update Role
            </button>
        </div>
    </form>
</div>

<script>
function roleForm() {
    return {
        form: {
            name: '{{ old('name', $role->name) }}',
            guard_name: '{{ old('guard_name', $role->guard_name) }}'
        },
        errors: {},
        isValid: false,

        init() {
            this.validateForm();
            this.updateModuleCheckboxes();
        },

        validateName() {
            this.errors.name = '';
            if (!this.form.name.trim()) {
                this.errors.name = 'Role name is required.';
            } else if (this.form.name.length < 2) {
                this.errors.name = 'Role name must be at least 2 characters.';
            }
            this.validateForm();
        },

        validateGuard() {
            this.errors.guard_name = '';
            if (!this.form.guard_name) {
                this.errors.guard_name = 'Guard name is required.';
            }
            this.validateForm();
        },

        validateForm() {
            this.isValid = this.form.name.trim().length >= 2 && this.form.guard_name;
        },

        toggleModule(module) {
            const checkbox = document.getElementById(`module-${module}`);
            const permissionCheckboxes = document.querySelectorAll(`.permission-checkbox[data-module="${module}"]`);

            permissionCheckboxes.forEach(cb => {
                cb.checked = checkbox.checked;
            });
        },

        updateModuleCheckboxes() {
            // Update module checkboxes based on individual permission checkboxes
            const modules = document.querySelectorAll('.module-checkbox');
            modules.forEach(moduleCheckbox => {
                const module = moduleCheckbox.id.replace('module-', '');
                const permissionCheckboxes = document.querySelectorAll(`.permission-checkbox[data-module="${module}"]`);
                const checkedPermissions = Array.from(permissionCheckboxes).filter(cb => cb.checked);

                moduleCheckbox.checked = checkedPermissions.length === permissionCheckboxes.length;
                moduleCheckbox.indeterminate = checkedPermissions.length > 0 && checkedPermissions.length < permissionCheckboxes.length;
            });
        }
    }
}

// Handle permission checkbox changes
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('permission-checkbox')) {
        const module = e.target.dataset.module;
        const moduleCheckbox = document.getElementById(`module-${module}`);
        const permissionCheckboxes = document.querySelectorAll(`.permission-checkbox[data-module="${module}"]`);
        const checkedPermissions = Array.from(permissionCheckboxes).filter(cb => cb.checked);

        moduleCheckbox.checked = checkedPermissions.length === permissionCheckboxes.length;
        moduleCheckbox.indeterminate = checkedPermissions.length > 0 && checkedPermissions.length < permissionCheckboxes.length;
    }
});
</script>
@endsection