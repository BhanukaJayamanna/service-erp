<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $invoice->invoice_number }}</title>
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

        .invoice-container {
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

        /* Invoice To Section */
        .invoice-to-section {
            padding: 8px;
            border-bottom: 1px solid #ddd;
            page-break-after: avoid;
            page-break-inside: avoid;
        }

        .invoice-to-header {
            background: #1e40af;
            color: white;
            padding: 4px 6px;
            font-size: 8px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .invoice-title-section {
            text-align: center;
            margin: 8px 0;
            page-break-after: avoid;
            page-break-inside: avoid;
        }

        .invoice-title {
            background: #1e40af;
            color: white;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 4px;
        }

        .invoice-meta {
            font-size: 7px;
            color: #666;
        }

        .customer-vehicle-grid {
            display: flex;
            gap: 6px;
            margin-top: 6px;
        }

        .customer-info, .vehicle-info {
            flex: 1;
            font-size: 8px;
            line-height: 1.3;
        }

        /* Service Details Table */
        .service-section {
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

        /* Large table handling */
        .table-wrapper {
            page-break-inside: auto;
        }

        .table tbody tr:nth-child(20n) {
            page-break-after: auto;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }

        /* Charges Details Section */
        .charges-section {
            margin: 8px 0;
            page-break-inside: avoid;
        }

        .charges-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #ddd;
        }

        .charges-table th {
            background: #1e40af;
            color: white;
            padding: 4px 6px;
            font-size: 8px;
            font-weight: bold;
            text-align: left;
        }

        .charges-table td {
            padding: 4px 6px;
            border-bottom: 1px solid #eee;
            font-size: 8px;
        }

        .amount-cell {
            text-align: right;
            font-weight: bold;
        }

        /* Payment Section */
        .payment-section {
            margin: 8px 0;
            border: 1px solid #ddd;
            page-break-inside: avoid;
        }

        .payment-header {
            background: #1e40af;
            color: white;
            padding: 4px 6px;
            font-size: 8px;
            font-weight: bold;
        }

        .payment-details {
            padding: 6px;
            font-size: 7px;
            line-height: 1.3;
        }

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

        /* Thank You Section */
        .thank-you {
            background: #1e40af;
            color: white;
            padding: 6px;
            text-align: center;
            font-size: 8px;
            font-weight: bold;
            margin-top: 8px;
            page-break-inside: avoid;
        }

        /* Page break controls */
        .no-break {
            page-break-inside: avoid;
        }

        .break-before {
            page-break-before: always;
        }

        .break-after {
            page-break-after: always;
        }

        /* Responsive adjustments for large lists */
        @media print {
            .service-section {
                max-height: 120mm;
                overflow: visible;
            }
            
            .table {
                font-size: 7px;
            }
            
            .table td, .table th {
                padding: 3px 4px;
                line-height: 1.2;
            }
            
            /* Force page break for very long tables */
            .table tbody tr:nth-child(25n) {
                page-break-after: always;
            }
        }

        /* Compact mode for large datasets */
        .compact-mode .table {
            font-size: 6px;
        }

        .compact-mode .table td,
        .compact-mode .table th {
            padding: 2px 3px;
        }

        .compact-mode .section-header {
            padding: 3px 5px;
            font-size: 7px;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <!-- Header -->
        <div class="header no-break">
            <div class="company-section">
                <div class="company-name">SERVICE STATION</div>
                <div class="company-details">
                    Professional Automotive Service<br>
                    Complete Vehicle Maintenance
                </div>
            </div>
            <div class="contact-section">
                <strong>Address:</strong><br>
                Main Street, Colombo<br>
                Sri Lanka<br><br>
                <strong>Phone:</strong> +94 11 123 4567<br>
                <strong>Email:</strong> info@servicestation.lk
            </div>
        </div>

        <!-- Invoice To Section -->
        <div class="invoice-to-section no-break">
            <div class="invoice-to-header">INVOICE TO</div>
            <div class="customer-vehicle-grid">
                <div class="customer-info">
                    <strong>{{ $invoice->customer->name ?? 'N/A' }}</strong><br>
                    Phone: {{ $invoice->customer->phone ?? 'N/A' }}<br>
                    @if($invoice->customer->email)
                    Email: {{ $invoice->customer->email }}<br>
                    @endif
                </div>
                @if($invoice->jobCard && $invoice->jobCard->vehicle)
                <div class="vehicle-info">
                    <strong>Vehicle:</strong> {{ $invoice->jobCard->vehicle->license_plate ?? 'N/A' }}<br>
                    <strong>Model:</strong> {{ $invoice->jobCard->vehicle->make }} {{ $invoice->jobCard->vehicle->model }}<br>
                    <strong>Year:</strong> {{ $invoice->jobCard->vehicle->year ?? 'N/A' }}
                </div>
                @endif
            </div>
        </div>

        <!-- Invoice Title Section -->
        <div class="invoice-title-section no-break">
            <div class="invoice-title">SERVICE INVOICE</div>
            <div class="invoice-meta">
                <strong>Invoice #:</strong> {{ $invoice->invoice_number }} | 
                <strong>Date:</strong> {{ $invoice->invoice_date->format('Y/m/d') }} | 
                <strong>Job Card:</strong> {{ $invoice->jobCard->job_number ?? 'N/A' }}
            </div>
        </div>

        <!-- Service Details -->
        @if($invoice->jobCard && $invoice->jobCard->items && $invoice->jobCard->items->count() > 0)
        <div class="service-section {{ $invoice->jobCard->items->count() > 15 ? 'compact-mode' : '' }}">
            <div class="section-header">Service Details</div>
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 45%;">Service Description</th>
                            <th style="width: 15%;">Qty</th>
                            <th style="width: 20%;">Cost</th>
                            <th style="width: 20%;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->jobCard->items->unique('service_type_id') as $index => $item)
                        <tr {{ $index > 0 && $index % 20 == 0 ? 'class=break-before' : '' }}>
                            <td>{{ $item->serviceType->name ?? 'Service' }}</td>
                            <td class="text-center">{{ $item->quantity ?? 1 }}</td>
                            <td class="text-right">{{ number_format($item->unit_price ?? 0, 2) }}</td>
                            <td class="text-right">{{ number_format($item->total_price ?? 0, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Materials/Parts Details -->
        @if($invoice->jobCard && $invoice->jobCard->materials && $invoice->jobCard->materials->count() > 0)
        <div class="service-section {{ $invoice->jobCard->materials->count() > 15 ? 'compact-mode' : '' }}">
            <div class="section-header">Parts & Materials</div>
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 45%;">Material Description</th>
                            <th style="width: 15%;">Qty</th>
                            <th style="width: 20%;">Cost</th>
                            <th style="width: 20%;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $materialCount = $invoice->jobCard->materials->count(); @endphp
                        @foreach($invoice->jobCard->materials as $index => $material)
                        <tr {{ $index > 0 && $index % 20 == 0 ? 'class=break-before' : '' }}>
                            <td>
                                {{ $material->product->name ?? 'Material' }}
                                @if($material->product->code)
                                <br><small style="color: #666;">({{ $material->product->code }})</small>
                                @endif
                            </td>
                            <td class="text-center">{{ $material->quantity_used ?? 1 }}</td>
                            <td class="text-right">{{ number_format($material->unit_cost ?? 0, 2) }}</td>
                            <td class="text-right">{{ number_format($material->total_cost ?? 0, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($materialCount > 20)
            <!-- Summary for large lists -->
            <div style="margin-top: 4px; padding: 4px; background: #f9f9f9; border-left: 3px solid #1e40af; font-size: 7px;">
                <strong>Materials Summary:</strong> {{ $materialCount }} items total
            </div>
            @endif
        </div>
        @endif

        <!-- Charges Details -->
        <div class="charges-section">
            <table class="charges-table">
                <thead>
                    <tr>
                        <th>Charges Details</th>
                        <th style="width: 30%;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Sub Total</td>
                        <td class="amount-cell">{{ number_format($invoice->subtotal, 2) }}</td>
                    </tr>
                    @if($invoice->tax_amount > 0)
                    <tr>
                        <td>Tax</td>
                        <td class="amount-cell">{{ number_format($invoice->tax_amount, 2) }}</td>
                    </tr>
                    @endif
                    @if($invoice->discount_amount > 0)
                    <tr>
                        <td>Discount</td>
                        <td class="amount-cell">-{{ number_format($invoice->discount_amount, 2) }}</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Payment Method -->
        <div class="payment-section">
            <div class="payment-header">Payment Method</div>
            <div class="payment-details">
                <strong>Payment Type:</strong> {{ ucfirst($invoice->payment_method ?? 'Cash') }}<br>
                @if($invoice->payment_method == 'bank_transfer')
                <strong>Bank Code:</strong> {{ $invoice->bank_code ?? 'N/A' }}<br>
                <strong>Account No:</strong> {{ $invoice->account_number ?? 'N/A' }}<br>
                @endif
                <strong>Status:</strong> {{ ucfirst($invoice->status) }}
            </div>
        </div>

        <!-- Total Amount -->
        <div class="total-section no-break">
            <div class="total-amount">Total Charges: LKR {{ number_format($invoice->total_amount, 2) }}</div>
            @if($invoice->balance > 0)
            <div style="margin-top: 4px; font-size: 10px; color: #dc2626;">
                <strong>Balance Due: LKR {{ number_format($invoice->balance, 2) }}</strong>
            </div>
            @endif
        </div>

        @if($invoice->notes)
        <!-- Notes -->
        <div style="margin: 8px 0; padding: 6px; background: #f9f9f9; border-left: 3px solid #1e40af; font-size: 9px;">
            <strong>Notes:</strong> {{ $invoice->notes }}
        </div>
        @endif

        <!-- Thank You -->
        <div class="thank-you">THANK YOU</div>
    </div>
</body>
</html>