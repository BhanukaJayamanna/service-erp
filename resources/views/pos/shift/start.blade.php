@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 py-6 flex flex-col justify-center">
    <div class="relative py-3 w-full max-w-2xl mx-auto px-4">
        <div class="absolute inset-0 bg-gradient-to-r from-cyan-400 to-sky-500 shadow-lg transform -skew-y-6 sm:skew-y-0 sm:-rotate-6 sm:rounded-3xl"></div>
        <div class="relative px-6 py-8 bg-white shadow-lg rounded-3xl">
            <div class="w-full">
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">Start Your Shift</h1>
                    <p class="text-gray-600 mt-2">Enter your cash drawer opening amount</p>
                </div>

                <form action="{{ route('pos.shift.start') }}" method="POST" class="space-y-6" x-data="shiftStart()">
                    @csrf
                    
                    <!-- Opening Amount -->
                    <div>
                        <label for="opening_amount" class="block text-sm font-medium text-gray-700 mb-2">
                            Opening Cash Amount *
                        </label>
                        <div class="relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 text-sm font-medium">LKR</span>
                            </div>
                            <input type="number" 
                                   name="opening_amount" 
                                   id="opening_amount" 
                                   x-model="openingAmount"
                                   step="0.01" 
                                   min="0" 
                                   required
                                   placeholder="0.00"
                                   class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-12 pr-4 py-3 text-lg border-gray-300 rounded-lg">
                        </div>
                    </div>

                    <!-- Denomination Count -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-4">
                            Cash Denomination Count (Optional)
                        </label>
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <template x-for="(denomination, index) in denominations" :key="index">
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border">
                                    <span x-text="denomination.label" class="text-sm font-medium text-gray-700"></span>
                                    <input type="number" 
                                           :name="'denominations[' + denomination.value + ']'"
                                           x-model="denomination.count"
                                           min="0"
                                           step="1"
                                           placeholder="0"
                                           class="w-16 text-center border-gray-300 rounded-md text-sm focus:ring-indigo-500 focus:border-indigo-500">
                                </div>
                            </template>
                        </div>
                        
                        <!-- Calculated Total -->
                        <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-medium text-blue-900">Calculated Total:</span>
                                <span class="text-lg font-bold text-blue-900">LKR <span x-text="calculatedTotal.toFixed(2)"></span></span>
                            </div>
                            <div x-show="Math.abs(calculatedTotal - openingAmount) > 0.01" class="mt-2 p-2 bg-red-100 rounded border border-red-200">
                                <div class="flex items-center text-sm text-red-700">
                                    <i class="fas fa-exclamation-triangle mr-2"></i>
                                    <span>Difference: LKR <span x-text="Math.abs(calculatedTotal - openingAmount).toFixed(2)"></span></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label for="opening_notes" class="block text-sm font-medium text-gray-700 mb-2">
                            Notes (Optional)
                        </label>
                        <textarea name="opening_notes" 
                                  id="opening_notes" 
                                  rows="3"
                                  class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                  placeholder="Any notes about the opening cash..."></textarea>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-4">
                        <button type="submit" 
                                class="w-full flex justify-center items-center py-3 px-4 border border-transparent text-base font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200">
                            <i class="fas fa-play mr-2"></i>
                            Start Shift
                        </button>
                    </div>
                </form>

                <!-- Error Display -->
                @if ($errors->any())
                    <div class="mt-6 bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-circle text-red-400"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">
                                    Please correct the following errors:
                                </h3>
                                <div class="mt-2 text-sm text-red-700">
                                    <ul class="list-disc pl-5 space-y-1">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function shiftStart() {
    return {
        openingAmount: 0,
        denominations: [
            { label: 'LKR100', value: 100, count: 0 },
            { label: 'LKR50', value: 50, count: 0 },
            { label: 'LKR20', value: 20, count: 0 },
            { label: 'LKR10', value: 10, count: 0 },
            { label: 'LKR5', value: 5, count: 0 },
            { label: 'LKR1', value: 1, count: 0 },
            { label: 'LKR0.50', value: 0.5, count: 0 },
            { label: 'LKR0.25', value: 0.25, count: 0 },
            { label: 'LKR0.10', value: 0.1, count: 0 },
            { label: 'LKR0.05', value: 0.05, count: 0 },
            { label: 'LKR0.01', value: 0.01, count: 0 }
        ],

        get calculatedTotal() {
            return this.denominations.reduce((total, denomination) => {
                return total + (denomination.value * (denomination.count || 0));
            }, 0);
        }
    }
}
</script>
@endsection