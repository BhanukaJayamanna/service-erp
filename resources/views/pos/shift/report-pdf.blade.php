<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shift Report - {{ $shift->id }}</title>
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

        /* Shift Info Section */
        .shift-info-section {
            padding: 8px;
            border-bottom: 1px solid #ddd;
            page-break-after: avoid;
            page-break-inside: avoid;
        }

        .shift-info-header {
            background: #1e40af;
            color: white;
            padding: 4px 6px;
            font-size: 8px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .shift-details-grid {
            display: flex;
            gap: 6px;
            margin-top: 6px;
        }

        .shift-info, .cashier-info {
            flex: 1;
            font-size: 8px;
            line-height: 1.3;
        }

        /* Summary Cards */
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
                    POS System Shift Report
                </div>
            </div>
            <div class="contact-section">
                <strong>Generated:</strong> {{ now()->format('Y/m/d g:i A') }}<br>
                <strong>Shift ID:</strong> {{ $shift->id }}<br>
                <strong>Status:</strong> {{ ucfirst($shift->status) }}
            </div>
        </div>

        <!-- Report Title -->
        <div class="report-title-section no-break">
            <div class="report-title">SHIFT REPORT</div>
            <div class="report-meta">
                {{ $shift->started_at->format('Y/m/d') }} | 
                {{ $shift->started_at->format('g:i A') }} - 
                {{ $shift->ended_at ? $shift->ended_at->format('g:i A') : 'In Progress' }}
            </div>
        </div>

        <!-- Shift Information -->
        <div class="shift-info-section no-break">
            <div class="shift-info-header">SHIFT DETAILS</div>
            <div class="shift-details-grid">
                <div class="shift-info">
                    <strong>Started:</strong> {{ $shift->started_at->format('Y/m/d g:i A') }}<br>
                    @if($shift->ended_at)
                    <strong>Ended:</strong> {{ $shift->ended_at->format('Y/m/d g:i A') }}<br>
                    <strong>Duration:</strong> {{ $shift->started_at->diffForHumans($shift->ended_at, true) }}<br>
                    @endif
                </div>
                <div class="cashier-info">
                    <strong>Cashier:</strong> {{ $shift->cashier->name ?? 'N/A' }}<br>
                    <strong>Opening Cash:</strong> LKR {{ number_format($shift->opening_cash, 2) }}<br>
                    @if($shift->ended_at)
                    <strong>Closing Cash:</strong> LKR {{ number_format($shift->closing_cash ?? 0, 2) }}<br>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sales Summary -->
        <div class="summary-section">
            <div class="section-header">SALES SUMMARY</div>
            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-value">{{ $shiftReport['total_sales'] ?? 0 }}</div>
                    <div class="summary-label">Total Sales</div>
                </div>
                <div class="summary-card">
                    <div class="summary-value">LKR {{ number_format($shiftReport['total_amount'] ?? 0, 2) }}</div>
                    <div class="summary-label">Total Amount</div>
                </div>
                <div class="summary-card">
                    <div class="summary-value">{{ $shiftReport['total_items'] ?? 0 }}</div>
                    <div class="summary-label">Items Sold</div>
                </div>
            </div>
        </div>

        <!-- Payment Methods -->
        @if(isset($shiftReport['payment_methods']) && count($shiftReport['payment_methods']) > 0)
        <div class="summary-section">
            <div class="section-header">PAYMENT METHODS</div>
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 50%;">Payment Method</th>
                        <th style="width: 25%;">Count</th>
                        <th style="width: 25%;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($shiftReport['payment_methods'] as $method => $data)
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

        <!-- Recent Sales -->
        @if(isset($shiftReport['recent_sales']) && count($shiftReport['recent_sales']) > 0)
        <div class="summary-section">
            <div class="section-header">RECENT SALES</div>
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 25%;">Time</th>
                        <th style="width: 25%;">Receipt #</th>
                        <th style="width: 25%;">Items</th>
                        <th style="width: 25%;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($shiftReport['recent_sales'] as $sale)
                    <tr>
                        <td>{{ $sale->created_at->format('g:i A') }}</td>
                        <td>{{ $sale->receipt_number }}</td>
                        <td class="text-center">{{ $sale->items->count() }}</td>
                        <td class="text-right">{{ number_format($sale->total_amount, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <!-- Cash Summary -->
        @if($shift->ended_at)
        <div class="total-section no-break">
            <div class="total-amount">
                Expected Cash: LKR {{ number_format(($shift->opening_cash + ($shiftReport['cash_sales'] ?? 0)), 2) }}<br>
                Actual Cash: LKR {{ number_format($shift->closing_cash ?? 0, 2) }}<br>
                @php $variance = ($shift->closing_cash ?? 0) - ($shift->opening_cash + ($shiftReport['cash_sales'] ?? 0)); @endphp
                Variance: LKR {{ number_format($variance, 2) }}
                @if($variance != 0)
                    <span style="color: {{ $variance > 0 ? '#059669' : '#dc2626' }};">
                        ({{ $variance > 0 ? 'Over' : 'Short' }})
                    </span>
                @endif
            </div>
        </div>
        @endif

        <!-- Footer -->
        <div class="footer">
            SERVICE STATION - SHIFT REPORT
        </div>
    </div>
</body>
</html>