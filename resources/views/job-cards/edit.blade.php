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
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div>
                        <label for="service_type" class="block text-sm font-medium text-gray-700 mb-2">Service Type *</label>
                        <select id="service_type" 
                                name="service_type" 
                                x-model="form.service_type"
                                class="enterprise-input" 
                                required>
                            <option value="regular_service">Regular Service</option>
                            <option value="major_service">Major Service</option>
                            <option value="repair">Repair</option>
                            <option value="oil_change">Oil Change</option>
                            <option value="brake_service">Brake Service</option>
                            <option value="tire_service">Tire Service</option>
                            <option value="electrical">Electrical</option>
                            <option value="engine">Engine</option>
                            <option value="transmission">Transmission</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div>
                        <label for="priority" class="block text-sm font-medium text-gray-700 mb-2">Priority</label>
                        <select id="priority" 
                                name="priority" 
                                x-model="form.priority"
                                class="enterprise-input">
                            <option value="normal">Normal</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>

                    <div>
                        <label for="assigned_to" class="block text-sm font-medium text-gray-700 mb-2">Assign to Technician</label>
                        <select id="assigned_to" 
                                name="assigned_to" 
                                x-model="form.assigned_to"
                                class="enterprise-input">
                            <option value="">Select Technician</option>
                            @foreach($technicians as $technician)
                                <option value="{{ $technician->id }}">{{ $technician->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Service Description *</label>
                    <textarea id="description" 
                              name="description" 
                              x-model="form.description"
                              rows="4" 
                              class="enterprise-input" 
                              placeholder="Describe the service to be performed..."
                              required></textarea>
                </div>

                <div>
                    <label for="customer_complaint" class="block text-sm font-medium text-gray-700 mb-2">Customer Complaint</label>
                    <textarea id="customer_complaint" 
                              name="customer_complaint" 
                              x-model="form.customer_complaint"
                              rows="3" 
                              class="enterprise-input" 
                              placeholder="Any specific issues reported by the customer..."></textarea>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="estimated_hours" class="block text-sm font-medium text-gray-700 mb-2">Estimated Hours</label>
                        <input type="number" 
                               id="estimated_hours" 
                               name="estimated_hours" 
                               x-model="form.estimated_hours"
                               step="0.5" 
                               min="0" 
                               class="enterprise-input" 
                               placeholder="0.0">
                    </div>

                    <div>
                        <label for="expected_delivery" class="block text-sm font-medium text-gray-700 mb-2">Expected Delivery</label>
                        <input type="datetime-local" 
                               id="expected_delivery" 
                               name="expected_delivery" 
                               x-model="form.expected_delivery"
                               class="enterprise-input">
                    </div>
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
            service_type: @json($jobCard->service_type),
            priority: @json($jobCard->priority),
            assigned_to: @json($jobCard->assigned_to),
            description: @json($jobCard->description),
            customer_complaint: @json($jobCard->customer_complaint),
            estimated_hours: @json($jobCard->estimated_hours),
            expected_delivery: @json($jobCard->expected_delivery ? $jobCard->expected_delivery->format('Y-m-d\TH:i') : ''),
            service_cost: @json($jobCard->service_cost),
            material_cost: @json($jobCard->material_cost),
            total_amount: @json($jobCard->total_amount),
            status: @json($jobCard->status),
            completed_at: @json($jobCard->completed_at ? $jobCard->completed_at->format('Y-m-d\TH:i') : ''),
            work_summary: @json($jobCard->work_summary)
        },
        materials: @json($jobCard->materials ?? []),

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