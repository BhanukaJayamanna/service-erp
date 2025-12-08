@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 py-6 flex flex-col justify-center sm:py-12">
    <div class="relative py-3 sm:max-w-xl sm:mx-auto">
        <div class="absolute inset-0 bg-gradient-to-r from-cyan-400 to-sky-500 shadow-lg transform -skew-y-6 sm:skew-y-0 sm:-rotate-6 sm:rounded-3xl"></div>
        <div class="relative px-4 py-10 bg-white shadow-lg sm:rounded-3xl sm:p-20">
            <div class="max-w-md mx-auto">
                <div class="text-center">
                    <h1 class="text-2xl font-semibold">Start Your Shift</h1>
                    <p class="text-gray-600 mt-2">Enter your cash drawer opening amount</p>
                </div>

                <form action="{{ route('pos.shift.start') }}" method="POST" class="mt-8 space-y-6" x-data="shiftStart()">
                    @csrf
                    
                    <div>
                        <label for="opening_amount" class="block text-sm font-medium text-gray-700">
                            Opening Cash Amount
                        </label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">LKR</span>
                            </div>
                            <input type="number" 
                                   name="opening_amount" 
                                   id="opening_amount" 
                                   x-model="openingAmount"
                                   step="0.01" 
                                   min="0" 
                                   required
                                   class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-7 pr-12 sm:text-sm border-gray-300 rounded-md">
                        </div>
                    </div>

                    <div>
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
                                           min="0"
                                           step="1"
                                           class="flex-1 border-gray-300 rounded-md text-sm">
                                </div>
                            </template>
                        </div>
                        
                        <div class="mt-3 text-sm text-gray-600">
                            Calculated Total: LKR <span x-text="calculatedTotal.toFixed(2)"></span>
                            <span x-show="Math.abs(calculatedTotal - openingAmount) > 0.01" class="text-red-600 ml-2">
                                (Difference: LKR <span x-text="Math.abs(calculatedTotal - openingAmount).toFixed(2)"></span>)
                            </span>
                        </div>
                    </div>

                    <div>
                        <label for="opening_notes" class="block text-sm font-medium text-gray-700">
                            Notes (Optional)
                        </label>
                        <textarea name="opening_notes" 
                                  id="opening_notes" 
                                  rows="3"
                                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                  placeholder="Any notes about the opening cash..."></textarea>
                    </div>

                    <div>
                        <button type="submit" 
                                class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                                <i class="fas fa-play text-indigo-500 group-hover:text-indigo-400"></i>
                            </span>
                            Start Shift
                        </button>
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
function shiftStart() {
    return {
        openingAmount: 0,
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

        get calculatedTotal() {
            return this.denominations.reduce((total, denomination) => {
                return total + (denomination.value * (denomination.count || 0));
            }, 0);
        }
    }
}
</script>
@endsection