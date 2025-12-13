<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Sales Report - {{ $month }}</title>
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
                    Monthly Sales Analysis
                </div>
            </div>
            <div class="contact-section">
                <strong>Report Period:</strong> {{ $month }}<br>
                <strong>Generated:</strong> {{ now()->format('Y/m/d g:i A') }}<br>
                <strong>Type:</strong> Monthly Sales Report
            </div>
        </div>

        <!-- Report Title -->
        <div class="report-title-section no-break">
            <div class="report-title">MONTHLY SALES REPORT</div>
            <div class="report-meta">
                Period: {{ $month }} | Generated: {{ now()->format('Y/m/d') }}
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="summary-section">
            <div class="section-header">MONTHLY SUMMARY</div>
            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-value">LKR {{ number_format($summary['total_revenue'] ?? 0, 2) }}</div>
                    <div class="summary-label">Total Revenue</div>
                </div>
                <div class="summary-card">
                    <div class="summary-value">{{ $summary['total_orders'] ?? 0 }}</div>
                    <div class="summary-label">Total Orders</div>
                </div>
                <div class="summary-card">
                    <div class="summary-value">LKR {{ number_format($summary['avg_order_value'] ?? 0, 2) }}</div>
                    <div class="summary-label">Avg Order</div>
                </div>
            </div>
        </div>

        <!-- Daily Sales Breakdown -->
        @if(isset($dailySales) && count($dailySales) > 0)
        <div class="summary-section {{ count($dailySales) > 20 ? 'compact-mode' : '' }}">
            <div class="section-header">DAILY SALES BREAKDOWN</div>
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 30%;">Date</th>
                        <th style="width: 25%;">Orders</th>
                        <th style="width: 25%;">Items</th>
                        <th style="width: 20%;">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dailySales as $index => $day)
                    <tr {{ $index > 0 && $index % 20 == 0 ? 'class=break-before' : '' }}>
                        <td>{{ $day['date'] }}</td>
                        <td class="text-center">{{ $day['orders'] ?? 0 }}</td>
                        <td class="text-center">{{ $day['items'] ?? 0 }}</td>
                        <td class="text-right">{{ number_format($day['revenue'] ?? 0, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            @if(count($dailySales) > 20)
            <div style="margin-top: 4px; padding: 4px; background: #f9f9f9; border-left: 3px solid #1e40af; font-size: 7px;">
                <strong>Report Summary:</strong> {{ count($dailySales) }} days of sales data
            </div>
            @endif
        </div>
        @endif

        <!-- Top Performing Days -->
        @if(isset($salesData['top_days']) && count($salesData['top_days']) > 0)
        <div class="summary-section">
            <div class="section-header">TOP PERFORMING DAYS</div>
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 40%;">Date</th>
                        <th style="width: 30%;">Orders</th>
                        <th style="width: 30%;">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($salesData['top_days'] as $day)
                    <tr>
                        <td>{{ $day['date'] }}</td>
                        <td class="text-center">{{ $day['orders'] ?? 0 }}</td>
                        <td class="text-right">{{ number_format($day['revenue'] ?? 0, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <!-- Revenue Breakdown -->
        @if(isset($salesData['revenue_breakdown']))
        <div class="summary-section">
            <div class="section-header">REVENUE BREAKDOWN</div>
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 50%;">Category</th>
                        <th style="width: 25%;">Percentage</th>
                        <th style="width: 25%;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($salesData['revenue_breakdown'] as $category => $data)
                    <tr>
                        <td>{{ ucfirst(str_replace('_', ' ', $category)) }}</td>
                        <td class="text-center">{{ number_format($data['percentage'] ?? 0, 1) }}%</td>
                        <td class="text-right">{{ number_format($data['amount'] ?? 0, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <!-- Monthly Total -->
        <div class="total-section no-break">
            <div class="total-amount">
                MONTHLY TOTAL: LKR {{ number_format($summary['total_revenue'] ?? 0, 2) }}<br>
                <div style="margin-top: 4px; font-size: 8px;">
                    Average Daily Revenue: LKR {{ number_format(($summary['total_revenue'] ?? 0) / max(1, count($dailySales)), 2) }}
                </div>
            </div>
        </div>

        <!-- Notes -->
        <div style="margin: 8px; padding: 6px; background: #f9f9f9; border-left: 3px solid #1e40af; font-size: 7px;">
            <strong>Report Notes:</strong> This report includes all sales transactions for the month of {{ $month }}. 
            Revenue figures include all payment methods and exclude refunds and cancellations.
        </div>

        <!-- Footer -->
        <div class="footer">
            SERVICE STATION - MONTHLY SALES REPORT
        </div>
    </div>
</body>
</html>