<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $invoice->invoice_number }}</title>
    <style>
        @page {
            size: A4;
            margin: 8mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', 'Helvetica Neue', Helvetica, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #2d3748;
            background: #ffffff;
        }

        .invoice-container {
            max-width: 210mm;
            margin: 0 auto;
            background: #ffffff;
            border: 2px solid #2d3748;
            position: relative;
        }

        /* Header with branding */
        .header {
            background: linear-gradient(135deg, #2d3748 0%, #4a5568 100%);
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #e53e3e;
            page-break-after: avoid;
        }

        .company-branding {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .company-logo {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
        }

        .company-info h1 {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 2px;
        }

        .company-info p {
            font-size: 10px;
            opacity: 0.9;
        }

        .invoice-details {
            text-align: right;
        }

        .invoice-details h2 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        .invoice-details p {
            font-size: 11px;
            margin-bottom: 2px;
        }

        /* Customer and vehicle info */
        .info-section {
            display: flex;
            gap: 20px;
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            page-break-inside: avoid;
        }

        .info-box {
            flex: 1;
            background: #f7fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 12px;
        }

        .info-box h3 {
            font-size: 13px;
            font-weight: bold;
            color: #2d3748;
            margin-bottom: 8px;
            border-bottom: 1px solid #cbd5e0;
            padding-bottom: 4px;
        }

        .info-box p {
            margin-bottom: 4px;
            font-size: 11px;
        }

        .info-box strong {
            color: #4a5568;
        }

        /* Services and materials table */
        .services-section {
            padding: 15px;
            page-break-inside: avoid;
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #2d3748;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 2px solid #e53e3e;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        th, td {
            padding: 8px 10px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 11px;
        }

        th {
            background: #f7fafc;
            font-weight: bold;
            color: #2d3748;
            border-bottom: 2px solid #cbd5e0;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        /* Totals section */
        .totals-section {
            padding: 15px;
            background: #f7fafc;
            border-top: 2px solid #e2e8f0;
            page-break-inside: avoid;
        }

        .totals-table {
            width: 300px;
            margin-left: auto;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            overflow: hidden;
        }

        .totals-table td {
            padding: 10px 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .totals-table tr:last-child td {
            border-bottom: none;
            background: #2d3748;
            color: white;
            font-weight: bold;
            font-size: 13px;
        }

        /* Footer */
        .footer {
            padding: 15px;
            background: #2d3748;
            color: white;
            text-align: center;
            font-size: 10px;
            border-top: 3px solid #e53e3e;
            page-break-inside: avoid;
        }

        .footer p {
            margin-bottom: 5px;
        }

        /* Status badge */
        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-pending {
            background: #fef3c7;
            color: #d97706;
        }

        .status-paid {
            background: #d1fae5;
            color: #065f46;
        }

        .status-overdue {
            background: #fee2e2;
            color: #dc2626;
        }

        .status-partial {
            background: #dbeafe;
            color: #2563eb;
        }

        /* Notes section */
        .notes-section {
            padding: 15px;
            border-top: 1px solid #e2e8f0;
            page-break-inside: avoid;
        }

        .notes-box {
            background: #fefce8;
            border: 1px solid #fbbf24;
            border-radius: 6px;
            padding: 10px;
        }

        .notes-box p {
            font-size: 11px;
            color: #92400e;
            margin-bottom: 5px;
        }

        .notes-box p:last-child {
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <!-- Header -->
        <div class="header">
            <div class="company-branding">
                <div class="company-logo">SS</div>
                <div class="company-info">
                    <h1>Service Center</h1>
                    <p>Professional Automotive Service</p>
                    <p>SurgeQ System</p>
                </div>
            </div>
            <div class="invoice-details">
                <h2>INVOICE</h2>
                <p><strong>Invoice #:</strong> {{ $invoice->invoice_number }}</p>
                <p><strong>Date:</strong> {{ $invoice->invoice_date->format('M j, Y') }}</p>
                <p><strong>Due Date:</strong> {{ $invoice->due_date->format('M j, Y') }}</p>
                <p><span class="status-badge status-{{ $invoice->status }}">
                    {{ ucfirst($invoice->status) }}
                </span></p>
            </div>
        </div>

        <!-- Customer and Vehicle Info -->
        <div class="info-section">
            <div class="info-box">
                <h3>Customer Information</h3>
                <p><strong>Name:</strong> {{ $invoice->customer->name }}</p>
                <p><strong>Phone:</strong> {{ $invoice->customer->phone }}</p>
                @if($invoice->customer->email)
                    <p><strong>Email:</strong> {{ $invoice->customer->email }}</p>
                @endif
            </div>

            @if($invoice->jobCard && $invoice->jobCard->vehicle)
            <div class="info-box">
                <h3>Vehicle Information</h3>
                <p><strong>License Plate:</strong> {{ $invoice->jobCard->vehicle->license_plate ?? 'N/A' }}</p>
                <p><strong>Make/Model:</strong> {{ $invoice->jobCard->vehicle->make }} {{ $invoice->jobCard->vehicle->model }}</p>
                <p><strong>Year:</strong> {{ $invoice->jobCard->vehicle->year ?? 'N/A' }}</p>
                <p><strong>VIN:</strong> {{ $invoice->jobCard->vehicle->vin ?? 'N/A' }}</p>
            </div>
            @endif
        </div>

        <!-- Services Section -->
        @if($invoice->jobCard && $invoice->jobCard->items && $invoice->jobCard->items->count() > 0)
        <div class="services-section">
            <h3 class="section-title">Services Performed</h3>
            <table>
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Description</th>
                        <th class="text-center">Qty</th>
                        <th class="text-right">Unit Price</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->jobCard->items as $item)
                    <tr>
                        <td>{{ $item->serviceType->name }}</td>
                        <td>{{ $item->description }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-right">LKR {{ number_format($item->unit_price, 2) }}</td>
                        <td class="text-right">LKR {{ number_format($item->total_price, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <!-- Materials Section -->
        @if($invoice->jobCard && $invoice->jobCard->materials && $invoice->jobCard->materials->count() > 0)
        <div class="services-section">
            <h3 class="section-title">Materials Used</h3>
            <table>
                <thead>
                    <tr>
                        <th>Material</th>
                        <th>Description</th>
                        <th class="text-center">Qty</th>
                        <th class="text-right">Unit Price</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->jobCard->materials as $material)
                    <tr>
                        <td>{{ $material->product->name }}</td>
                        <td>{{ $material->product->description ?? 'N/A' }}</td>
                        <td class="text-center">{{ $material->quantity }}</td>
                        <td class="text-right">LKR {{ number_format($material->unit_price, 2) }}</td>
                        <td class="text-right">LKR {{ number_format($material->total_price, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <!-- Totals Section -->
        <div class="totals-section">
            <table class="totals-table">
                <tr>
                    <td><strong>Subtotal:</strong></td>
                    <td class="text-right">LKR {{ number_format($invoice->subtotal, 2) }}</td>
                </tr>
                @if($invoice->tax_amount > 0)
                <tr>
                    <td><strong>Tax:</strong></td>
                    <td class="text-right">LKR {{ number_format($invoice->tax_amount, 2) }}</td>
                </tr>
                @endif
                @if($invoice->discount_amount > 0)
                <tr>
                    <td><strong>Discount:</strong></td>
                    <td class="text-right">-LKR {{ number_format($invoice->discount_amount, 2) }}</td>
                </tr>
                @endif
                <tr>
                    <td><strong>Total Amount:</strong></td>
                    <td class="text-right">LKR {{ number_format($invoice->total_amount, 2) }}</td>
                </tr>
                <tr>
                    <td><strong>Balance Due:</strong></td>
                    <td class="text-right">LKR {{ number_format($invoice->balance, 2) }}</td>
                </tr>
            </table>
        </div>

        <!-- Notes Section -->
        @if($invoice->notes)
        <div class="notes-section">
            <div class="notes-box">
                <p><strong>Notes:</strong></p>
                <p>{{ $invoice->notes }}</p>
            </div>
        </div>
        @endif

        <!-- Footer -->
        <div class="footer">
            <p><strong>Service Center - SurgeQ System</strong></p>
            <p>Thank you for your business! Please keep this invoice for your records.</p>
            <p>Generated on {{ now()->format('M j, Y \a\t g:i A') }}</p>
        </div>
    </div>
</body>
</html>