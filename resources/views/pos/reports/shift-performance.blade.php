@extends('layouts.enterprise')

@section('title', 'Shift Performance Report - POS Reports')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Shift Performance Report</h1>
            <p class="text-gray-600">Cashier shift analysis and performance metrics</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('pos.reports.index') }}" class="btn-secondary">
                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Reports
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <form method="GET" action="{{ route('pos.reports.shift-performance') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                <input type="date" class="input-field" id="start_date" name="start_date"
                       value="{{ $startDate->toDateString() }}" required>
            </div>
            <div>
                <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                <input type="date" class="input-field" id="end_date" name="end_date"
                       value="{{ $endDate->toDateString() }}" required>
            </div>
            @if(in_array(Auth::user()->user_type, ['manager', 'admin']))
            <div>
                <label for="cashier_id" class="block text-sm font-medium text-gray-700 mb-1">Cashier</label>
                <select class="input-field" id="cashier_id" name="cashier_id">
                    <option value="">All Cashiers</option>
                    @foreach(\App\Models\User::whereIn('user_type', ['cashier', 'supervisor', 'manager', 'admin'])->get() as $cashier)
                    <option value="{{ $cashier->id }}" {{ $cashierId == $cashier->id ? 'selected' : '' }}>
                        {{ $cashier->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="flex items-end">
                <button type="submit" class="btn-primary w-full">
                    <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 016 0z" />
                    </svg>
                    Generate Report
                </button>
            </div>
        </form>
    </div>

    @if($report)
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Shifts</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($report['summary']['total_shifts']) }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Sales</p>
                    <p class="text-2xl font-bold text-gray-900">LKR {{ number_format($report['summary']['total_sales'], 2) }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-full">
                    <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Avg Shift Duration</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ $report['summary']['average_shift_duration'] ? \Carbon\CarbonInterval::minutes($report['summary']['average_shift_duration'])->cascade()->forHumans() : 'N/A' }}
                    </p>
                </div>
                <div class="p-3 bg-purple-100 rounded-full">
                    <svg class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Cash Variances</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($report['summary']['cash_variances']) }}</p>
                </div>
                <div class="p-3 bg-red-100 rounded-full">
                    <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Shift Performance Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Shift Performance Details</h3>
            <p class="text-sm text-gray-600">
                Period: {{ $startDate->format('Y/m/d') }} - {{ $endDate->format('Y/m/d') }}
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Cashier
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Shift Start
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Shift End
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Duration
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Transactions
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Total Sales (LKR)
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Avg Transaction (LKR)
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Cash Variance
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($report['shifts'] as $shift)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900">{{ $shift['cashier'] }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                {{ \Carbon\Carbon::parse($shift['started_at'])->format('M j, Y H:i') }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                {{ \Carbon\Carbon::parse($shift['ended_at'])->format('M j, Y H:i') }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                @if($shift['duration'])
                                    {{ \Carbon\CarbonInterval::minutes($shift['duration'])->cascade()->forHumans() }}
                                @else
                                    N/A
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ number_format($shift['transaction_count']) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ number_format($shift['total_sales'], 2) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                {{ $shift['transaction_count'] > 0 ? number_format($shift['average_transaction'], 2) : '0.00' }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium
                                {{ $shift['cash_variance'] > 0 ? 'text-red-600' : ($shift['cash_variance'] < 0 ? 'text-green-600' : 'text-gray-900') }}">
                                @if($shift['cash_variance'] != 0)
                                    {{ $shift['cash_variance'] > 0 ? '+' : '' }}LKR {{ number_format($shift['cash_variance'], 2) }}
                                @else
                                    Balanced
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($shift['variance_status'] == 'balanced')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Balanced
                                </span>
                            @elseif($shift['variance_status'] == 'short')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    Short
                                </span>
                            @elseif($shift['variance_status'] == 'over')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    Over
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    Unknown
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No shift data found</h3>
                            <p class="mt-1 text-sm text-gray-500">No completed shifts found for the selected period.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Performance Metrics -->
    @if($report['shifts']->count() > 0)
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Cashier Performance Chart -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Cashier Performance</h3>
                <div class="flex space-x-2">
                    <button onclick="changeMetric('sales')" class="px-3 py-1 text-sm bg-blue-100 text-blue-800 rounded">Sales</button>
                    <button onclick="changeMetric('transactions')" class="px-3 py-1 text-sm bg-gray-100 text-gray-600 rounded hover:bg-gray-200">Transactions</button>
                </div>
            </div>
            <div class="h-64 flex items-center justify-center bg-gray-50 rounded-lg">
                <div class="text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <p class="mt-2 text-sm text-gray-500">Bar chart visualization would be implemented here</p>
                    <p class="text-xs text-gray-400">Showing performance by cashier</p>
                </div>
            </div>
        </div>

        <!-- Cash Variance Analysis -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Cash Variance Analysis</h3>
            <div class="space-y-4">
                @php
                    $balancedShifts = $report['shifts']->where('cash_variance', 0)->count();
                    $shortShifts = $report['shifts']->where('cash_variance', '>', 0)->count();
                    $overShifts = $report['shifts']->where('cash_variance', '<', 0)->count();
                    $totalShifts = $report['shifts']->count();
                @endphp

                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-600">Balanced Shifts</span>
                    <div class="flex items-center space-x-2">
                        <div class="w-16 bg-gray-200 rounded-full h-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: {{ $totalShifts > 0 ? ($balancedShifts / $totalShifts) * 100 : 0 }}%"></div>
                        </div>
                        <span class="text-sm text-gray-900">{{ $balancedShifts }}</span>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-600">Short Shifts</span>
                    <div class="flex items-center space-x-2">
                        <div class="w-16 bg-gray-200 rounded-full h-2">
                            <div class="bg-red-600 h-2 rounded-full" style="width: {{ $totalShifts > 0 ? ($shortShifts / $totalShifts) * 100 : 0 }}%"></div>
                        </div>
                        <span class="text-sm text-gray-900">{{ $shortShifts }}</span>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-600">Over Shifts</span>
                    <div class="flex items-center space-x-2">
                        <div class="w-16 bg-gray-200 rounded-full h-2">
                            <div class="bg-yellow-600 h-2 rounded-full" style="width: {{ $totalShifts > 0 ? ($overShifts / $totalShifts) * 100 : 0 }}%"></div>
                        </div>
                        <span class="text-sm text-gray-900">{{ $overShifts }}</span>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-200">
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-900">{{ number_format(($balancedShifts / $totalShifts) * 100, 1) }}%</div>
                    <div class="text-sm text-gray-600">Accuracy Rate</div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Performance Insights -->
    @if($report['shifts']->count() > 0)
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Performance Insights</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h4 class="font-medium text-gray-900 mb-2">Shift Performance</h4>
                <ul class="space-y-1 text-sm text-gray-600">
                    @php
                        $avgSalesPerShift = $report['summary']['total_shifts'] > 0 ? $report['summary']['total_sales'] / $report['summary']['total_shifts'] : 0;
                        $avgTransactionsPerShift = $report['summary']['total_shifts'] > 0 ? $report['summary']['total_transactions'] / $report['summary']['total_shifts'] : 0;
                        $topPerformer = $report['shifts']->sortByDesc('total_sales')->first();
                    @endphp
                    <li>• Average sales per shift: <strong>LKR {{ number_format($avgSalesPerShift, 2) }}</strong></li>
                    <li>• Average transactions per shift: <strong>{{ number_format($avgTransactionsPerShift, 1) }}</strong></li>
                    <li>• Top performer: <strong>{{ $topPerformer ? $topPerformer['cashier'] : 'N/A' }}</strong></li>
                    <li>• Best shift sales: <strong>LKR {{ $topPerformer ? number_format($topPerformer['total_sales'], 2) : '0.00' }}</strong></li>
                </ul>
            </div>
            <div>
                <h4 class="font-medium text-gray-900 mb-2">Recommendations</h4>
                <ul class="space-y-1 text-sm text-gray-600">
                    @if($report['summary']['cash_variances'] > 0)
                    <li>• Review cash handling procedures for {{ $report['summary']['cash_variances'] }} shifts with variances</li>
                    @endif
                    <li>• Consider training for cashiers with consistent variances</li>
                    <li>• Implement double-check procedures for high-value transactions</li>
                    <li>• Regular cash drawer audits during peak hours</li>
                </ul>
            </div>
        </div>
    </div>
    @endif
    @endif
</div>
@endsection

@section('scripts')
<script>
function changeMetric(metric) {
    // Placeholder for metric switching
    console.log('Metric changed to:', metric);
}
</script>
@endsection

@push('styles')
<style>
.input-field {
    @apply w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500;
}

.btn-primary {
    @apply inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200;
}

.btn-secondary {
    @apply inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200;
}
</style>
@endpush