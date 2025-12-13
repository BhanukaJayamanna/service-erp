@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Edit Job Card #{{ $jobCard->id }}
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-gray-100 text-gray-800">
                    {{ ucwords(str_replace('_', ' ', $jobCard->status)) }}
                </span>
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('job-cards.show', $jobCard) }}" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M7.72 12.53a.75.75 0 010-1.06L10.94 8.25H6.5a.75.75 0 010-1.5h6.44l-3.22-3.22a.75.75 0 111.06-1.06l4.5 4.5a.75.75 0 010 1.06l-4.5 4.5a.75.75 0 01-1.06 0z" clip-rule="evenodd" />
                </svg>
                Back to Job Card
            </a>
        </span>
    </div>
@endsection

@section('content')
<div x-data="jobCardEditForm()" class="max-w-6xl mx-auto">
    <form @submit.prevent="submitForm" class="space-y-8">
        @csrf
        @method('PUT')
        
        <!-- Service Details -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Service Information</h3>
                <p class="mt-1 text-sm text-gray-600">Update service details and requirements</p>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="customer_id" class="block text-sm font-medium text-gray-700 mb-2">Customer *</label>
                        <select id="customer_id" 
                                name="customer_id" 
                                x-model="form.customer_id"
                                class="enterprise-input" 
                                required>
                            <option value="">Select Customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ $customer->id == $jobCard->customer_id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="vehicle_id" class="block text-sm font-medium text-gray-700 mb-2">Vehicle *</label>
                        <select id="vehicle_id" 
                                name="vehicle_id" 
                                x-model="form.vehicle_id"
                                class="enterprise-input" 
                                required>
                            <option value="">Select Vehicle</option>
                            @foreach($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}" {{ $vehicle->id == $jobCard->vehicle_id ? 'selected' : '' }}>
                                    {{ $vehicle->license_plate }} - {{ $vehicle->make }} {{ $vehicle->model }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="cashier_id" class="block text-sm font-medium text-gray-700 mb-2">Cashier *</label>
                        <select id="cashier_id" 
                                name="cashier_id" 
                                x-model="form.cashier_id"
                                class="enterprise-input" 
                                required>
                            <option value="">Select Cashier</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ $user->id == $jobCard->cashier_id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="supervisor_id" class="block text-sm font-medium text-gray-700 mb-2">Supervisor</label>
                        <select id="supervisor_id" 
                                name="supervisor_id" 
                                x-model="form.supervisor_id"
                                class="enterprise-input">
                            <option value="">Select Supervisor</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ $user->id == $jobCard->supervisor_id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="current_mileage" class="block text-sm font-medium text-gray-700 mb-2">Current Mileage</label>
                        <input type="number" 
                               id="current_mileage" 
                               name="current_mileage" 
                               x-model="form.current_mileage"
                               value="{{ $jobCard->current_mileage }}"
                               min="0" 
                               class="enterprise-input" 
                               placeholder="0">
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="status" 
                                name="status" 
                                x-model="form.status"
                                class="enterprise-input">
                            <option value="created" {{ $jobCard->status == 'created' ? 'selected' : '' }}>Created</option>
                            <option value="in_progress" {{ $jobCard->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="waiting_approval" {{ $jobCard->status == 'waiting_approval' ? 'selected' : '' }}>Waiting Approval</option>
                            <option value="approved" {{ $jobCard->status == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="completed" {{ $jobCard->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $jobCard->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="customer_complaints" class="block text-sm font-medium text-gray-700 mb-2">Customer Complaints</label>
                    <textarea id="customer_complaints" 
                              name="customer_complaints" 
                              x-model="form.customer_complaints"
                              rows="3" 
                              class="enterprise-input" 
                              placeholder="Any specific issues reported by the customer...">{{ $jobCard->customer_complaints }}</textarea>
                </div>

                <div>
                    <label for="inspection_notes" class="block text-sm font-medium text-gray-700 mb-2">Inspection Notes</label>
                    <textarea id="inspection_notes" 
                              name="inspection_notes" 
                              x-model="form.inspection_notes"
                              rows="3" 
                              class="enterprise-input" 
                              placeholder="Technical inspection notes...">{{ $jobCard->inspection_notes }}</textarea>
                </div>
            </div>
        </div>

        <!-- Cost Management -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Cost Management</h3>
                <p class="mt-1 text-sm text-gray-600">Update service and material costs</p>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div>
                        <label for="service_cost" class="block text-sm font-medium text-gray-700 mb-2">Service Cost (LKR)</label>
                        <input type="number" 
                               id="service_cost" 
                               name="service_cost" 
                               x-model="form.service_cost"
                               @input="calculateTotal()"
                               step="0.01" 
                               min="0" 
                               class="enterprise-input" 
                               placeholder="0.00">
                    </div>

                    <div>
                        <label for="material_cost" class="block text-sm font-medium text-gray-700 mb-2">Material Cost (LKR)</label>
                        <input type="number" 
                               id="material_cost" 
                               name="material_cost" 
                               x-model="form.material_cost"
                               @input="calculateTotal()"
                               step="0.01" 
                               min="0" 
                               class="enterprise-input" 
                               placeholder="0.00">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Total Amount (LKR)</label>
                        <div class="enterprise-input bg-gray-50 font-semibold text-lg" x-text="'LKR ' + parseFloat(form.total_amount || 0).toFixed(2)"></div>
                        <input type="hidden" name="total_amount" x-model="form.total_amount">
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Management (for authorized users) -->
        @if(Auth::user()->isAdmin() || Auth::user()->isSupervisor())
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Status Management</h3>
                <p class="mt-1 text-sm text-gray-600">Update job status and completion details</p>
            </div>
            <div class="px-6 py-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="status" 
                                name="status" 
                                x-model="form.status"
                                class="enterprise-input">
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>

                    <div x-show="form.status === 'completed'">
                        <label for="completed_at" class="block text-sm font-medium text-gray-700 mb-2">Completion Date</label>
                        <input type="datetime-local" 
                               id="completed_at" 
                               name="completed_at" 
                               x-model="form.completed_at"
                               class="enterprise-input">
                    </div>
                </div>

                <div x-show="form.status === 'completed'">
                    <label for="work_summary" class="block text-sm font-medium text-gray-700 mb-2">Work Summary</label>
                    <textarea id="work_summary" 
                              name="work_summary" 
                              x-model="form.work_summary"
                              rows="3" 
                              class="enterprise-input" 
                              placeholder="Summary of work completed..."></textarea>
                </div>
            </div>
        </div>
        @endif

        <!-- Materials Used -->
        <div class="enterprise-card rounded-xl" x-show="materials.length > 0">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Materials Used</h3>
                <p class="mt-1 text-sm text-gray-600">Materials consumed for this job</p>
            </div>
            <div class="px-6 py-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Cost</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <template x-for="(material, index) in materials" :key="index">
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900" x-text="material.product_name"></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" x-text="material.quantity"></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" x-text="'LKR ' + parseFloat(material.unit_cost).toFixed(2)"></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900" x-text="'LKR ' + parseFloat(material.total_cost).toFixed(2)"></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <button type="button" @click="removeMaterial(index)" class="text-red-600 hover:text-red-500">
                                            Remove
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end space-x-4 pt-6">
            <a href="{{ route('job-cards.show', $jobCard) }}" 
               class="inline-flex items-center px-6 py-3 border border-gray-300 shadow-sm text-base font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Cancel
            </a>
            <button type="submit" 
                    :disabled="loading"
                    class="enterprise-button inline-flex items-center px-6 py-3 text-base font-medium rounded-lg text-white shadow-sm">
                <span x-show="!loading">Update Job Card</span>
                <span x-show="loading" class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Updating...
                </span>
            </button>
        </div>
    </form>
</div>

<script>
function jobCardEditForm() {
    return {
        loading: false,
        form: {
            customer_id: {{ $jobCard->customer_id ?: 'null' }},
            vehicle_id: {{ $jobCard->vehicle_id ?: 'null' }},
            current_mileage: {{ $jobCard->current_mileage ?: 'null' }},
            customer_complaints: @json($jobCard->customer_complaints ?: ''),
            inspection_notes: @json($jobCard->inspection_notes ?: ''),
            cashier_id: {{ $jobCard->cashier_id ?: 'null' }},
            supervisor_id: {{ $jobCard->supervisor_id ?: 'null' }},
            subtotal: {{ $jobCard->subtotal ?: 0 }},
            tax_amount: {{ $jobCard->tax_amount ?: 0 }},
            discount_amount: {{ $jobCard->discount_amount ?: 0 }},
            total_amount: {{ $jobCard->total_amount ?: 0 }},
            status: @json($jobCard->status ?: 'created')
        },
        items: @json($jobCard->items ?? []),
        materials: [
            @foreach($jobCard->materials as $material)
                {
                    id: {{ $material->id }},
                    product_id: {{ $material->product_id }},
                    quantity: {{ $material->quantity }},
                    unit_cost: {{ $material->unit_cost }},
                    total_cost: {{ $material->total_cost }},
                    product_name: @json($material->product->name ?? 'Unknown Product')
                }@if(!$loop->last),@endif
            @endforeach
        ],

        calculateTotal() {
            const serviceAmount = parseFloat(this.form.service_cost || 0);
            const materialAmount = parseFloat(this.form.material_cost || 0);
            this.form.total_amount = (serviceAmount + materialAmount).toFixed(2);
        },

        removeMaterial(index) {
            if (confirm('Are you sure you want to remove this material?')) {
                this.materials.splice(index, 1);
                this.calculateMaterialCost();
            }
        },

        calculateMaterialCost() {
            const totalMaterialCost = this.materials.reduce((sum, material) => {
                return sum + parseFloat(material.total_cost || 0);
            }, 0);
            
            this.form.material_cost = totalMaterialCost.toFixed(2);
            this.calculateTotal();
        },

        async submitForm() {
            this.loading = true;
            
            try {
                const response = await fetch('{{ route("job-cards.update", $jobCard) }}', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        ...this.form,
                        materials: this.materials
                    })
                });

                if (response.ok) {
                    const result = await response.json();
                    window.location.href = `/job-cards/${result.job_card.id}`;
                } else {
                    const error = await response.json();
                    alert('Error: ' + (error.message || 'Failed to update job card'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Network error. Please try again.');
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endsection