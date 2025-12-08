@extends('layouts.enterprise')

@section('title', 'Shift History')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Shift History</h1>
            <p class="text-gray-600">View your past shift records and performance</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('pos.shift.index') }}" class="btn-secondary">
                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Shift
            </a>
        </div>
    </div>

    <!-- Shifts Table -->
    <div class="bg-white shadow-sm rounded-lg border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Your Shifts</h3>
        </div>

        <div class="overflow-x-auto">
            @if($shifts->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Shift Period
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Duration
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Sales
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Transactions
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Cash Drawer
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($shifts as $shift)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        {{ $shift->started_at->format('M d, Y') }}
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ $shift->started_at->format('H:i') }} - {{ $shift->ended_at ? $shift->ended_at->format('H:i') : 'Ongoing' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    @if($shift->ended_at)
                                        {{ $shift->started_at->diff($shift->ended_at)->format('%H:%I') }}
                                    @else
                                        <span class="text-orange-600">Ongoing</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">
                                        LKR {{ number_format($shift->total_sales, 2) }}
                                    </div>
                                    @if($shift->total_refunds > 0)
                                        <div class="text-sm text-red-600">
                                            -LKR {{ number_format($shift->total_refunds, 2) }} refunds
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $shift->transaction_count }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($shift->cashDrawer)
                                        <div class="text-sm text-gray-900">
                                            Opening: LKR {{ number_format($shift->cashDrawer->opening_amount, 2) }}
                                        </div>
                                        @if($shift->cashDrawer->closing_amount)
                                            <div class="text-sm text-gray-900">
                                                Closing: LKR {{ number_format($shift->cashDrawer->closing_amount, 2) }}
                                            </div>
                                            <div class="text-sm {{ $shift->cashDrawer->difference_amount >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                                Variance: LKR {{ number_format($shift->cashDrawer->difference_amount, 2) }}
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-gray-400">No drawer data</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                        @if($shift->status === 'ended')
                                            bg-green-100 text-green-800
                                        @elseif($shift->status === 'active')
                                            bg-blue-100 text-blue-800
                                        @else
                                            bg-gray-100 text-gray-800
                                        @endif">
                                        {{ ucfirst($shift->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    @if($shift->status === 'ended')
                                        <a href="{{ route('pos.shift.report', $shift) }}"
                                           class="text-indigo-600 hover:text-indigo-900 mr-3">
                                            View Report
                                        </a>
                                        <button onclick="printShiftReport({{ $shift->id }})"
                                                class="text-gray-600 hover:text-gray-900">
                                            Print
                                        </button>
                                    @else
                                        <span class="text-gray-400">Shift active</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="px-6 py-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No shifts found</h3>
                    <p class="mt-1 text-sm text-gray-500">You haven't completed any shifts yet.</p>
                    <div class="mt-6">
                        <a href="{{ route('pos.shift.start') }}" class="btn-primary">
                            Start Your First Shift
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- Pagination -->
        @if($shifts->hasPages())
            <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                {{ $shifts->links() }}
            </div>
        @endif
    </div>
</div>

<script>
function printShiftReport(shiftId) {
    window.open('{{ url("/pos/shift") }}/' + shiftId + '/report?print=1', '_blank');
}
</script>
@endsection