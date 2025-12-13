<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Summary Report - {{ $startDate->format('Y/m/d') }} to {{ $endDate->format('Y/m/d') }}</title>
    <style>
        @page {
            size: A5 portrait;
            margin: 6mm 8mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 9px;
            line-height: 1.3;
            color: #333;
            background: #fff;
        }

        .report-container {
            width: 100%;
            max-width: 132mm;
            margin: 0 auto;
            border: 1px solid #ddd;
            min-height: 180mm;
        }

        /* Header Section */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 8px;
            border-bottom: 1px solid #ddd;
            page-break-after: avoid;
            page-break-inside: avoid;
        }

        .company-section {
            flex: 1;
        }

        .company-name {
            font-size: 14px;
            font-weight: bold;
            color: #333;
            margin-bottom: 2px;
        }

        .company-details {
            font-size: 7px;
            color: #666;
            line-height: 1.2;
        }

        .contact-section {
            text-align: right;
            font-size: 7px;
            color: #666;
            line-height: 1.2;
        }

        /* Report Title Section */
        .report-title-section {
            text-align: center;
            margin: 8px 0;
            page-break-after: avoid;
            page-break-inside: avoid;
        }

        .report-title {
            background: #1e40af;
            color: white;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 4px;
        }

        .report-meta {
            font-size: 7px;
            color: #666;
        }

        /* Summary Section */
        .summary-section {
            margin: 8px 0;
            page-break-inside: avoid;
        }

        .section-header {
            background: #1e40af;
            color: white;
            padding: 4px 6px;
            font-size: 8px;
            font-weight: bold;
            margin-bottom: 0;
            page-break-after: avoid;
        }

        .summary-grid {
            display: flex;
            gap: 4px;
            margin-bottom: 8px;
        }

        .summary-card {
            flex: 1;
            border: 1px solid #ddd;
            padding: 6px;
            text-align: center;
            background: #f8f9ff;
        }

        .summary-value {
            font-size: 10px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 2px;
        }

        .summary-label {
            font-size: 7px;
            color: #666;
        }

        /* Table Styles */
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
            font-size: 8px;
            border: 1px solid #ddd;
        }

        .table th {
            background: #f8f9ff;
            color: #333;
            padding: 4px 6px;
            text-align: left;
            font-weight: bold;
            font-size: 7px;
            border-bottom: 1px solid #ddd;
            page-break-after: avoid;
            page-break-inside: avoid;
        }

        .table td {
            padding: 4px 6px;
            border-bottom: 1px solid #eee;
            vertical-align: top;
            font-size: 7px;
        }

        .table tr {
            page-break-inside: avoid;
        }

        .table tbody tr:nth-child(even) {
            background: #f8f9ff;
        }

        .table tbody tr:nth-child(20n) {
            page-break-after: auto;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }

        /* Total Section */
        .total-section {
            background: #f0f7ff;
            padding: 6px;
            border: 1px solid #1e40af;
            text-align: center;
            margin: 6px 0;
            page-break-inside: avoid;
        }

        .total-amount {
            font-size: 10px;
            font-weight: bold;
            color: #1e40af;
        }

        /* Footer */
        .footer {
            background: #1e40af;
            color: white;
            padding: 6px;
            text-align: center;
            font-size: 8px;
            font-weight: bold;
            margin-top: 8px;
            page-break-inside: avoid;
        }

        .no-break {
            page-break-inside: avoid;
        }

        .compact-mode .table {
            font-size: 6px;
        }

        .compact-mode .table td,
        .compact-mode .table th {
            padding: 2px 3px;
        }
    </style>
</head>
<body>
    <div class="report-container">
        <!-- Header -->
        <div class="header no-break">
            <div class="company-section">
                <div class="company-name">SERVICE STATION</div>
                <div class="company-details">
                    Professional Automotive Service<br>
                    Sales Summary Analysis
                </div>
            </div>
            <div class="contact-section">
                <strong>Period:</strong> {{ $startDate->format('Y/m/d') }} - {{ $endDate->format('Y/m/d') }}<br>
                <strong>Generated:</strong> {{ now()->format('Y/m/d H:i') }}<br>
                <strong>Group By:</strong> {{ ucfirst($groupBy) }}
            </div>
        </div>

        <!-- Report Title -->
        <div class="report-title-section no-break">
            <div class="report-title">SALES SUMMARY REPORT</div>
            <div class="report-meta">
                {{ $startDate->format('Y/m/d') }} to {{ $endDate->format('Y/m/d') }} | Grouped by {{ ucfirst($groupBy) }}
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="summary-section">
            <div class="section-header">PERIOD SUMMARY</div>
            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-value">LKR {{ number_format($report['total_revenue'] ?? 0, 2) }}</div>
                    <div class="summary-label">Total Revenue</div>
                </div>
                <div class="summary-card">
                    <div class="summary-value">{{ $report['total_transactions'] ?? 0 }}</div>
                    <div class="summary-label">Transactions</div>
                </div>
                <div class="summary-card">
                    <div class="summary-value">{{ $report['total_items'] ?? 0 }}</div>
                    <div class="summary-label">Items Sold</div>
                </div>
            </div>
        </div>

        <!-- Sales Breakdown by Period -->
        @if(isset($report['sales_breakdown']) && count($report['sales_breakdown']) > 0)
        <div class="summary-section {{ count($report['sales_breakdown']) > 20 ? 'compact-mode' : '' }}">
            <div class="section-header">SALES BY {{ strtoupper($groupBy) }}</div>
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 30%;">{{ ucfirst($groupBy) }}</th>
                        <th style="width: 20%;">Sales</th>
                        <th style="width: 20%;">Items</th>
                        <th style="width: 30%;">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($report['sales_breakdown'] as $index => $period)
                    <tr {{ $index > 0 && $index % 20 == 0 ? 'class=break-before' : '' }}>
                        <td>{{ $period['period'] ?? 'N/A' }}</td>
                        <td class="text-center">{{ $period['sales_count'] ?? 0 }}</td>
                        <td class="text-center">{{ $period['items_sold'] ?? 0 }}</td>
                        <td class="text-right">{{ number_format($period['revenue'] ?? 0, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            @if(count($report['sales_breakdown']) > 20)
            <div style="margin-top: 4px; padding: 4px; background: #f9f9f9; border-left: 3px solid #1e40af; font-size: 7px;">
                <strong>Summary:</strong> {{ count($report['sales_breakdown']) }} {{ $groupBy }} periods analyzed
            </div>
            @endif
        </div>
        @endif

        <!-- Top Performing Periods -->
        @if(isset($report['top_periods']) && count($report['top_periods']) > 0)
        <div class="summary-section">
            <div class="section-header">TOP PERFORMING {{ strtoupper($groupBy) }}S</div>
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 40%;">{{ ucfirst($groupBy) }}</th>
                        <th style="width: 30%;">Sales</th>
                        <th style="width: 30%;">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($report['top_periods'] as $period)
                    <tr>
                        <td>{{ $period['period'] ?? 'N/A' }}</td>
                        <td class="text-center">{{ $period['sales_count'] ?? 0 }}</td>
                        <td class="text-right">{{ number_format($period['revenue'] ?? 0, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <!-- Payment Methods Summary -->
        @if(isset($report['payment_summary']) && count($report['payment_summary']) > 0)
        <div class="summary-section">
            <div class="section-header">PAYMENT METHODS</div>
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 40%;">Payment Method</th>
                        <th style="width: 30%;">Count</th>
                        <th style="width: 30%;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($report['payment_summary'] as $method => $data)
                    <tr>
                        <td>{{ ucfirst(str_replace('_', ' ', $method)) }}</td>
                        <td class="text-center">{{ $data['count'] ?? 0 }}</td>
                        <td class="text-right">{{ number_format($data['amount'] ?? 0, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <!-- Product Categories Performance -->
        @if(isset($report['category_performance']) && count($report['category_performance']) > 0)
        <div class="summary-section">
            <div class="section-header">CATEGORY PERFORMANCE</div>
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 50%;">Category</th>
                        <th style="width: 25%;">Items Sold</th>
                        <th style="width: 25%;">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($report['category_performance'] as $category)
                    <tr>
                        <td>{{ $category['name'] ?? 'N/A' }}</td>
                        <td class="text-center">{{ $category['items_sold'] ?? 0 }}</td>
                        <td class="text-right">{{ number_format($category['revenue'] ?? 0, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <!-- Growth Analysis -->
        @if(isset($report['growth_analysis']))
        <div class="summary-section">
            <div class="section-header">GROWTH ANALYSIS</div>
            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-value">{{ number_format($report['growth_analysis']['revenue_growth'] ?? 0, 1) }}%</div>
                    <div class="summary-label">Revenue Growth</div>
                </div>
                <div class="summary-card">
                    <div class="summary-value">{{ number_format($report['growth_analysis']['transaction_growth'] ?? 0, 1) }}%</div>
                    <div class="summary-label">Transaction Growth</div>
                </div>
                <div class="summary-card">
                    <div class="summary-value">LKR {{ number_format($report['growth_analysis']['avg_order_value'] ?? 0, 2) }}</div>
                    <div class="summary-label">Avg Order Value</div>
                </div>
            </div>
        </div>
        @endif

        <!-- Period Total -->
        <div class="total-section no-break">
            <div class="total-amount">
                PERIOD TOTAL: LKR {{ number_format($report['total_revenue'] ?? 0, 2) }}<br>
                <div style="margin-top: 4px; font-size: 8px;">
                    @php 
                        $days = $startDate->diffInDays($endDate) + 1;
                        $avgDaily = ($report['total_revenue'] ?? 0) / $days;
                    @endphp
                    Average Daily Revenue: LKR {{ number_format($avgDaily, 2) }} ({{ $days }} days)
                </div>
            </div>
        </div>

        <!-- Notes -->
        <div style="margin: 8px; padding: 6px; background: #f9f9f9; border-left: 3px solid #1e40af; font-size: 7px;">
            <strong>Report Notes:</strong> This summary covers {{ $startDate->format('Y/m/d') }} to {{ $endDate->format('Y/m/d') }} ({{ $days ?? 1 }} days). 
            Data is grouped by {{ $groupBy }} and includes all completed transactions.
        </div>

        <!-- Footer -->
        <div class="footer">
            SERVICE STATION - SALES SUMMARY REPORT
        </div>
    </div>
</body>
</html>