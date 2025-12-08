<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - Job Card #{{ $jobCard->job_number ?? $jobCard->id }}</title>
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
            width: 60px;
            height: 60px;
            background: #e53e3e;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
        }

        .company-info h1 {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 2px;
            letter-spacing: 1px;
        }

        .company-info p {
            font-size: 10px;
            opacity: 0.9;
            line-height: 1.3;
        }

        .invoice-header-right {
            text-align: right;
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 8px;
            min-width: 200px;
        }

        .invoice-type {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #e53e3e;
        }

        .invoice-details {
            font-size: 11px;
        }

        .invoice-details div {
            margin-bottom: 3px;
        }

        .invoice-number {
            font-weight: bold;
            font-size: 13px;
            color: #e53e3e;
        }

        /* Customer and Vehicle Section */
        .customer-vehicle-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            padding: 15px;
            background: #f7fafc;
            border-bottom: 1px solid #e2e8f0;
            page-break-inside: avoid;
        }

        .info-box {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
        }

        .info-box h3 {
            font-size: 14px;
            font-weight: bold;
            color: #2d3748;
            margin-bottom: 10px;
            border-bottom: 2px solid #e53e3e;
            padding-bottom: 5px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 11px;
        }

        .info-label {
            font-weight: bold;
            color: #4a5568;
        }

        .info-value {
            color: #2d3748;
        }

        /* Job Details Section */
        .job-details-section {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            page-break-inside: avoid;
        }

        .job-details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }

        .job-detail-item {
            background: #f7fafc;
            padding: 10px;
            border-radius: 6px;
            border-left: 3px solid #e53e3e;
        }

        .job-detail-label {
            font-size: 10px;
            font-weight: bold;
            color: #4a5568;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }

        .job-detail-value {
            font-size: 12px;
            font-weight: bold;
            color: #2d3748;
        }

        /* Services Table */
        .services-section {
            padding: 15px;
            page-break-inside: avoid;
        }

        .services-title {
            font-size: 16px;
            font-weight: bold;
            color: #2d3748;
            margin-bottom: 15px;
            text-align: center;
            background: #e53e3e;
            color: white;
            padding: 8px;
            border-radius: 6px;
        }

        .services-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        .services-table thead {
            background: #2d3748;
            color: white;
        }

        .services-table th {
            padding: 12px 15px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .services-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 11px;
        }

        .services-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .services-table tbody tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        .services-table tbody tr:last-child {
            page-break-after: avoid;
        }

        .service-name {
            font-weight: bold;
            color: #2d3748;
            margin-bottom: 3px;
        }

        .service-description {
            color: #718096;
            font-size: 10px;
            line-height: 1.3;
        }

        .quantity, .unit-price, .line-total {
            text-align: right;
            font-family: 'Courier New', monospace;
            font-weight: bold;
        }

        .line-total {
            color: #e53e3e;
            font-weight: bold;
        }

        /* Totals Section */
        .totals-section {
            display: flex;
            justify-content: flex-end;
            padding: 15px;
            background: #f7fafc;
            page-break-inside: avoid;
        }

        .totals-box {
            width: 320px;
            background: white;
            border: 2px solid #2d3748;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .totals-title {
            font-size: 14px;
            font-weight: bold;
            color: #2d3748;
            margin-bottom: 15px;
            text-align: center;
            border-bottom: 2px solid #e53e3e;
            padding-bottom: 8px;
        }

        .totals-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .totals-row:last-child {
            border-bottom: none;
            border-top: 3px solid #2d3748;
            margin-top: 10px;
            padding-top: 15px;
            font-size: 14px;
            font-weight: bold;
        }

        .totals-row:last-child .totals-label,
        .totals-row:last-child .totals-value {
            color: #e53e3e;
        }

        .totals-label {
            color: #4a5568;
            font-size: 12px;
        }

        .totals-value {
            font-weight: bold;
            color: #2d3748;
            font-family: 'Courier New', monospace;
        }

        /* Footer */
        .footer {
            background: #2d3748;
            color: white;
            padding: 15px;
            text-align: center;
            border-top: 3px solid #e53e3e;
            page-break-inside: avoid;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            gap: 20px;
            align-items: center;
        }

        .footer-message {
            font-size: 14px;
            font-weight: bold;
            color: #e53e3e;
        }

        .footer-details {
            display: flex;
            flex-direction: column;
            gap: 3px;
            font-size: 10px;
            opacity: 0.9;
        }

        .footer-details div {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .footer-timestamp {
            font-size: 10px;
            opacity: 0.7;
        }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-completed {
            background: #c6f6d5;
            color: #22543d;
        }

        .status-approved {
            background: #bee3f8;
            color: #2a4365;
        }

        .status-in_progress {
            background: #fef5e7;
            color: #744210;
        }

        .status-created {
            background: #e2e8f0;
            color: #2d3748;
        }

        /* Print optimizations */
        @media print {
            .print-button {
                display: none !important;
            }

            body {
                background: white !important;
            }

            .invoice-container {
                border: none !important;
                box-shadow: none !important;
            }

            /* Ensure header repeats on each page */
            .header {
                position: relative;
                page-break-after: avoid;
            }

            /* Allow services table to break across pages */
            .services-table {
                page-break-inside: auto;
            }

            .services-table tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            .services-table thead {
                display: table-header-group;
            }

            .services-table tbody {
                display: table-row-group;
            }

            /* Footer should be at the bottom */
            .footer {
                page-break-inside: avoid;
                page-break-before: avoid;
            }

            /* Force page breaks when content is too long */
            .services-section {
                page-break-inside: auto;
            }

            /* Ensure minimum height for single page */
            .invoice-container {
                min-height: 250mm;
            }
        }

        /* Print Button */
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #e53e3e;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
            z-index: 1000;
        }

        .print-button:hover {
            background: #c53030;
        }
    </style>
</head>
<body>
    <button class="print-button" onclick="window.print()">
        🖨️ Print Invoice
    </button>

    <div class="invoice-container">
        <!-- Header -->
        <div class="header">
            <div class="company-branding">
                <div class="company-logo">SSM</div>
                <div class="company-info">
                    <h1>Service Station Pro</h1>
                    <p>Professional Automotive Services<br>
                    Quality • Trust • Excellence</p>
                </div>
            </div>
            <div class="invoice-header-right">
                <div class="invoice-type">SERVICE INVOICE</div>
                <div class="invoice-details">
                    <div><strong>Invoice #:</strong> <span class="invoice-number">INV-{{ str_pad($jobCard->id, 6, '0', STR_PAD_LEFT) }}</span></div>
                    <div><strong>Job Card:</strong> {{ $jobCard->job_number ?? 'JOB-' . str_pad($jobCard->id, 4, '0', STR_PAD_LEFT) }}</div>
                    <div><strong>Date:</strong> {{ now()->format('M d, Y') }}</div>
                    <div><strong>Status:</strong> <span class="status-badge status-{{ $jobCard->status }}">{{ ucfirst(str_replace('_', ' ', $jobCard->status)) }}</span></div>
                </div>
            </div>
        </div>

        <!-- Customer and Vehicle Information -->
        <div class="customer-vehicle-section">
            <div class="info-box">
                <h3>Customer Information</h3>
                @if($jobCard->customer)
                    <div class="info-item">
                        <span class="info-label">Name:</span>
                        <span class="info-value">{{ $jobCard->customer->name }}</span>
                    </div>
                    @if($jobCard->customer->phone)
                        <div class="info-item">
                            <span class="info-label">Phone:</span>
                            <span class="info-value">{{ $jobCard->customer->phone }}</span>
                        </div>
                    @endif
                    @if($jobCard->customer->email)
                        <div class="info-item">
                            <span class="info-label">Email:</span>
                            <span class="info-value">{{ $jobCard->customer->email }}</span>
                        </div>
                    @endif
                    @if($jobCard->customer->address)
                        <div class="info-item">
                            <span class="info-label">Address:</span>
                            <span class="info-value">{{ Str::limit($jobCard->customer->address, 30) }}</span>
                        </div>
                    @endif
                @else
                    <div class="info-item">
                        <span class="info-value" style="color: #e53e3e;">Customer information not available</span>
                    </div>
                @endif
            </div>

            <div class="info-box">
                <h3>Vehicle Information</h3>
                @if($jobCard->vehicle)
                    <div class="info-item">
                        <span class="info-label">Vehicle:</span>
                        <span class="info-value">{{ $jobCard->vehicle->make }} {{ $jobCard->vehicle->model }}</span>
                    </div>
                    @if($jobCard->vehicle->year)
                        <div class="info-item">
                            <span class="info-label">Year:</span>
                            <span class="info-value">{{ $jobCard->vehicle->year }}</span>
                        </div>
                    @endif
                    @if($jobCard->vehicle->license_plate)
                        <div class="info-item">
                            <span class="info-label">License Plate:</span>
                            <span class="info-value">{{ $jobCard->vehicle->license_plate }}</span>
                        </div>
                    @endif
                    @if($jobCard->vehicle->vin)
                        <div class="info-item">
                            <span class="info-label">VIN:</span>
                            <span class="info-value">{{ $jobCard->vehicle->vin }}</span>
                        </div>
                    @endif
                    @if($jobCard->current_mileage)
                        <div class="info-item">
                            <span class="info-label">Mileage:</span>
                            <span class="info-value">{{ number_format($jobCard->current_mileage) }} km</span>
                        </div>
                    @endif
                @else
                    <div class="info-item">
                        <span class="info-value" style="color: #e53e3e;">Vehicle information not available</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Job Details -->
        <div class="job-details-section">
            <div class="job-details-grid">
                <div class="job-detail-item">
                    <div class="job-detail-label">Service Date</div>
                    <div class="job-detail-value">{{ $jobCard->started_at ? $jobCard->started_at->format('M d, Y') : 'Not started' }}</div>
                </div>
                <div class="job-detail-item">
                    <div class="job-detail-label">Completion Date</div>
                    <div class="job-detail-value">{{ $jobCard->completed_at ? $jobCard->completed_at->format('M d, Y') : 'In progress' }}</div>
                </div>
                <div class="job-detail-item">
                    <div class="job-detail-label">Technician</div>
                    <div class="job-detail-value">{{ $jobCard->supervisor ? $jobCard->supervisor->name : 'Not assigned' }}</div>
                </div>
                <div class="job-detail-item">
                    <div class="job-detail-label">Cashier</div>
                    <div class="job-detail-value">{{ $jobCard->cashier ? $jobCard->cashier->name : 'Not assigned' }}</div>
                </div>
            </div>
        </div>

        <!-- Services and Parts -->
        <div class="services-section">
            <div class="services-title">Services & Parts Performed</div>
            <table class="services-table">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th style="text-align: center;">Qty</th>
                        <th style="text-align: right;">Unit Price</th>
                        <th style="text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $hasServices = isset($jobCard->items) && $jobCard->items->count() > 0;
                        $hasMaterials = isset($jobCard->materials) && $jobCard->materials->count() > 0;
                    @endphp

                    @if($hasServices || $hasMaterials)
                        {{-- Services Section --}}
                        @if($hasServices)
                            @foreach($jobCard->items as $item)
                                <tr>
                                    <td>
                                        <div class="service-name">
                                            {{ $item->serviceType->name ?? 'Service' }}
                                        </div>
                                        @if($item->serviceType && $item->serviceType->description)
                                            <div class="service-description">{{ Str::limit($item->serviceType->description, 80) }}</div>
                                        @endif
                                        @if($item->notes)
                                            <div class="service-description">Note: {{ Str::limit($item->notes, 60) }}</div>
                                        @endif
                                    </td>
                                    <td class="quantity">{{ $item->quantity ?? 1 }}</td>
                                    <td class="unit-price">LKR {{ number_format($item->unit_price ?? 0, 2) }}</td>
                                    <td class="line-total">LKR {{ number_format($item->total_price ?? 0, 2) }}</td>
                                </tr>
                            @endforeach
                        @endif

                        {{-- Materials Section --}}
                        @if($hasMaterials)
                            @foreach($jobCard->materials as $material)
                                <tr>
                                    <td>
                                        <div class="service-name">
                                            {{ $material->product->name ?? 'Material' }}
                                        </div>
                                        @if($material->product && $material->product->description)
                                            <div class="service-description">{{ Str::limit($material->product->description, 80) }}</div>
                                        @endif
                                        @if($material->product && $material->product->sku)
                                            <div class="service-description">SKU: {{ $material->product->sku }}</div>
                                        @endif
                                    </td>
                                    <td class="quantity">{{ $material->quantity_used ?? 1 }}</td>
                                    <td class="unit-price">LKR {{ number_format($material->unit_cost ?? 0, 2) }}</td>
                                    <td class="line-total">LKR {{ number_format($material->total_cost ?? 0, 2) }}</td>
                                </tr>
                            @endforeach
                        @endif
                    @else
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 40px; color: #a0aec0; font-style: italic;">
                                No services or parts have been recorded for this job card yet.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Totals Section -->
        <div class="totals-section">
            <div class="totals-box">
                <div class="totals-title">Invoice Summary</div>
                <div class="totals-row">
                    <span class="totals-label">Subtotal</span>
                    <span class="totals-value">LKR {{ number_format($jobCard->subtotal ?? 0, 2) }}</span>
                </div>
                @if(($jobCard->tax_amount ?? 0) > 0)
                    <div class="totals-row">
                        <span class="totals-label">Tax Amount</span>
                        <span class="totals-value">LKR {{ number_format($jobCard->tax_amount ?? 0, 2) }}</span>
                    </div>
                @endif
                @if(($jobCard->discount_amount ?? 0) > 0)
                    <div class="totals-row">
                        <span class="totals-label">Discount</span>
                        <span class="totals-value" style="color: #e53e3e;">-LKR {{ number_format($jobCard->discount_amount ?? 0, 2) }}</span>
                    </div>
                @endif
                <div class="totals-row">
                    <span class="totals-label">TOTAL AMOUNT</span>
                    <span class="totals-value">LKR {{ number_format($jobCard->total_amount ?? 0, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="footer-content">
                <div class="footer-message">
                    Thank You for Choosing Our Service!
                </div>
                <div class="footer-details">
                    <div>📞 +94 11 234 5678</div>
                    <div>📧 info@servicestation.lk</div>
                    <div>📍 123 Main Street, Colombo 07</div>
                </div>
                <div class="footer-timestamp">
                    Generated: {{ now()->format('M d, Y \a\t H:i:s') }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>