@extends('layouts.enterprise')

@section('title', 'Hourly Sales Report - POS Reports')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Hourly Sales Report</h1>
            <p class="text-gray-600">Sales performance analysis by hour of day</p>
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
        <form method="GET" action="{{ route('pos.reports.hourly-sales') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label for="date" class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                <input type="date" class="input-field" id="date" name="date"
                       value="{{ $date }}" max="{{ now()->toDateString() }}">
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
                    <p class="text-sm font-medium text-gray-600">Peak Hour</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $report['peak_hour']['hour_formatted'] ?? 'N/A' }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-full">
                    <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Peak Sales</p>
                    <p class="text-2xl font-bold text-gray-900">LKR {{ number_format($report['peak_hour']['total_sales'] ?? 0, 2) }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Busiest Hour</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $report['busiest_hour']['hour_formatted'] ?? 'N/A' }}</p>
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
                    <p class="text-sm font-medium text-gray-600">Total Transactions</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format(collect($report['hourly_sales'])->sum('transaction_count')) }}</p>
                </div>
                <div class="p-3 bg-yellow-100 rounded-full">
                    <svg class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Hourly Sales Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Hourly Sales Breakdown</h3>
            <p class="text-sm text-gray-600">
                Date: {{ \Carbon\Carbon::parse($date)->format('Y/m/d') }}
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Hour
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Time Range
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
                            Performance
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($report['hourly_sales'] as $hourData)
                    <tr class="hover:bg-gray-50 {{ $hourData['hour'] == $report['peak_hour']['hour'] ? 'bg-green-50' : '' }}">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="text-sm font-medium text-gray-900">{{ $hourData['hour_formatted'] }}</div>
                                @if($hourData['hour'] == $report['peak_hour']['hour'])
                                <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                    Peak
                                </span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-600">
                                {{ $hourData['hour_formatted'] }} - {{ sprintf('%02d:00', ($hourData['hour'] + 1) % 24) }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ number_format($hourData['transaction_count']) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ number_format($hourData['total_sales'], 2) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                {{ $hourData['transaction_count'] > 0 ? number_format($hourData['average_transaction'], 2) : '0.00' }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $maxSales = collect($report['hourly_sales'])->max('total_sales');
                                $performance = $maxSales > 0 ? ($hourData['total_sales'] / $maxSales) * 100 : 0;
                            @endphp
                            <div class="flex items-center">
                                <div class="w-full bg-gray-200 rounded-full h-2 mr-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $performance }}%"></div>
                                </div>
                                <span class="text-xs text-gray-500">{{ number_format($performance, 0) }}%</span>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Hourly Sales Chart -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Hourly Sales Trend</h3>
            <div class="flex space-x-2">
                <button onclick="changeChartMetric('sales')" class="px-3 py-1 text-sm bg-blue-100 text-blue-800 rounded">Sales</button>
                <button onclick="changeChartMetric('transactions')" class="px-3 py-1 text-sm bg-gray-100 text-gray-600 rounded hover:bg-gray-200">Transactions</button>
            </div>
        </div>
        <div class="h-64 flex items-center justify-center bg-gray-50 rounded-lg">
            <div class="text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <p class="mt-2 text-sm text-gray-500">Line chart visualization would be implemented here</p>
                <p class="text-xs text-gray-400">Showing hourly sales and transaction patterns</p>
            </div>
        </div>
    </div>

    <!-- Business Insights -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Business Insights</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h4 class="font-medium text-gray-900 mb-2">Peak Performance Hours</h4>
                <ul class="space-y-1 text-sm text-gray-600">
                    <li>• Peak sales hour: <strong>{{ $report['peak_hour']['hour_formatted'] ?? 'N/A' }}</strong> (LKR {{ number_format($report['peak_hour']['total_sales'] ?? 0, 2) }})</li>
                    <li>• Busiest hour: <strong>{{ $report['busiest_hour']['hour_formatted'] ?? 'N/A' }}</strong> ({{ number_format($report['busiest_hour']['transaction_count'] ?? 0) }} transactions)</li>
                    <li>• Total daily transactions: <strong>{{ number_format(collect($report['hourly_sales'])->sum('transaction_count')) }}</strong></li>
                </ul>
            </div>
            <div>
                <h4 class="font-medium text-gray-900 mb-2">Operational Recommendations</h4>
                <ul class="space-y-1 text-sm text-gray-600">
                    @php
                        $activeHours = collect($report['hourly_sales'])->where('transaction_count', '>', 0)->count();
                        $avgTransactionsPerActiveHour = $activeHours > 0 ? collect($report['hourly_sales'])->sum('transaction_count') / $activeHours : 0;
                    @endphp
                    <li>• Operating hours: <strong>{{ $activeHours }} hours</strong> with sales activity</li>
                    <li>• Average transactions per active hour: <strong>{{ number_format($avgTransactionsPerActiveHour, 1) }}</strong></li>
                    <li>• Consider staffing adjustments during peak hours</li>
                </ul>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
function changeChartMetric(metric) {
    // Placeholder for chart metric switching
    console.log('Chart metric changed to:', metric);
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