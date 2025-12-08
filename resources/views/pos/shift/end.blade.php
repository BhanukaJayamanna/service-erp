@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 py-6 flex flex-col justify-center sm:py-12">
    <div class="relative py-3 sm:max-w-2xl sm:mx-auto">
        <div class="absolute inset-0 bg-gradient-to-r from-red-400 to-pink-500 shadow-lg transform -skew-y-6 sm:skew-y-0 sm:-rotate-6 sm:rounded-3xl"></div>
        <div class="relative px-4 py-10 bg-white shadow-lg sm:rounded-3xl sm:p-20">
            <div class="max-w-lg mx-auto">
                <div class="text-center mb-8">
                    <h1 class="text-2xl font-semibold">End Your Shift</h1>
                    <p class="text-gray-600 mt-2">Count your cash drawer and close your shift</p>
                </div>

                <!-- Shift Summary -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h3 class="font-semibold mb-3">Shift Summary</h3>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-600">Started:</span>
                            <span class="font-medium">{{ $activeShift->started_at->format('H:i') }}</span>
                        </div>
                        <div>
                            <span class="text-gray-600">Duration:</span>
                            <span class="font-medium">{{ $activeShift->started_at->diffForHumans(null, true) }}</span>
                        </div>
                        <div>
                            <span class="text-gray-600">Opening Cash:</span>
                            <span class="font-medium">LKR {{ number_format($activeShift->cashDrawer->opening_amount, 2) }}</span>
                        </div>
                        <div>
                            <span class="text-gray-600">Expected Cash:</span>
                            <span class="font-medium">LKR {{ number_format($shiftSummary['cash_summary']['expected_amount'], 2) }}</span>
                        </div>
                        <div class="col-span-2 border-t pt-2">
                            <span class="text-gray-600">Total Sales:</span>
                            <span class="font-semibold text-green-600">LKR {{ number_format($shiftSummary['sales_summary']['net_sales'], 2) }}</span>
                        </div>
                    </div>
                </div>

                <form action="{{ route('pos.shift.end') }}" method="POST" x-data="shiftEnd({{ $shiftSummary['cash_summary']['expected_amount'] }})">
                    @csrf
                    
                    <div class="mb-6">
                        <label for="closing_amount" class="block text-sm font-medium text-gray-700 mb-2">
                            Actual Closing Cash Amount
                        </label>
                        <div class="relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">LKR</span>
                            </div>
                            <input type="number" 
                                   name="closing_amount" 
                                   id="closing_amount" 
                                   x-model="closingAmount"
                                   step="0.01" 
                                   min="0" 
                                   required
                                   class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-7 pr-12 sm:text-sm border-gray-300 rounded-md">
                        </div>
                        
                        <!-- Variance Display -->
                        <div class="mt-2">
                            <div x-show="variance !== 0" 
                                 :class="variance > 0 ? 'text-green-600' : 'text-red-600'"
                                 class="text-sm font-medium">
                                <span x-show="variance > 0">Overage: LKR <span x-text="Math.abs(variance).toFixed(2)"></span></span>
                                <span x-show="variance < 0">Shortage: LKR <span x-text="Math.abs(variance).toFixed(2)"></span></span>
                            </div>
                            <div x-show="variance === 0" class="text-green-600 text-sm font-medium">
                                Cash drawer balanced ✓
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Cash Denomination Count (Optional)
                        </label>
                        <div class="grid grid-cols-2 gap-3">
                            <template x-for="(denomination, index) in denominations" :key="index">
                                <div class="flex items-center space-x-2">
                                    <span x-text="denomination.label" class="text-sm w-12"></span>
                                    <input type="number" 
                                           :name="'denominations[' + denomination.value + ']'"
                                           x-model="denomination.count"
                                           @input="updateCalculatedTotal()"
                                           min="0"
                                           step="1"
                                           class="flex-1 border-gray-300 rounded-md text-sm">
                                </div>
                            </template>
                        </div>
                        
                        <div class="mt-3 text-sm text-gray-600">
                            Calculated Total: $<span x-text="calculatedTotal.toFixed(2)"></span>
                            <button type="button" 
                                    @click="useCalculatedTotal()"
                                    class="ml-2 text-blue-600 hover:text-blue-800 text-xs underline">
                                Use this amount
                            </button>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label for="closing_notes" class="block text-sm font-medium text-gray-700 mb-2">
                            Closing Notes
                        </label>
                        <textarea name="closing_notes" 
                                  id="closing_notes" 
                                  rows="3"
                                  class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                  placeholder="Any notes about cash variances or other issues..."></textarea>
                    </div>

                    <div class="flex space-x-3">
                        <button type="submit" 
                                class="flex-1 flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            <i class="fas fa-stop mr-2"></i>
                            End Shift
                        </button>
                        
                        <a href="{{ route('pos.index') }}" 
                           class="flex-1 flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Back to POS
                        </a>
                    </div>
                </form>

                @if ($errors->any())
                    <div class="mt-4 bg-red-50 border border-red-200 rounded-md p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-circle text-red-400"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">
                                    There were errors with your submission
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
function shiftEnd(expectedAmount) {
    return {
        expectedAmount: expectedAmount,
        closingAmount: 0,
        calculatedTotal: 0,
        denominations: [
            { label: '$100', value: 100, count: 0 },
            { label: '$50', value: 50, count: 0 },
            { label: '$20', value: 20, count: 0 },
            { label: '$10', value: 10, count: 0 },
            { label: '$5', value: 5, count: 0 },
            { label: '$1', value: 1, count: 0 },
            { label: '$0.50', value: 0.5, count: 0 },
            { label: '$0.25', value: 0.25, count: 0 },
            { label: '$0.10', value: 0.1, count: 0 },
            { label: '$0.05', value: 0.05, count: 0 },
            { label: '$0.01', value: 0.01, count: 0 }
        ],

        get variance() {
            return this.closingAmount - this.expectedAmount;
        },

        updateCalculatedTotal() {
            this.calculatedTotal = this.denominations.reduce((total, denomination) => {
                return total + (denomination.value * (denomination.count || 0));
            }, 0);
        },

        useCalculatedTotal() {
            this.closingAmount = this.calculatedTotal;
        }
    }
}
</script>
@endsection