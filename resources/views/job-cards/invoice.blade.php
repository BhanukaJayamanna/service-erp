<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - Job Card #{{ $jobCard->job_number ?? $jobCard->id }}</title>
    <style>
        @page {
            size: A4;
            margin: 15mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            background: white;
        }

        .invoice-container {
            max-width: 210mm;
            margin: 0 auto;
            background: white;
            padding: 20px;
        }

        /* Header Section */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e5e7eb;
        }

        .logo-section {
            flex: 1;
        }

        .company-logo {
            max-width: 150px;
            max-height: 80px;
            margin-bottom: 10px;
        }

        .company-info h1 {
            font-size: 24px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 5px;
        }

        .company-info p {
            color: #6b7280;
            font-size: 11px;
            line-height: 1.3;
        }

        .invoice-title {
            text-align: right;
            flex: 1;
        }

        .invoice-title h2 {
            font-size: 28px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 5px;
        }

        .invoice-meta {
            color: #6b7280;
            font-size: 11px;
        }

        /* Customer & Vehicle Info */
        .info-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .info-block h3 {
            font-size: 14px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 8px;
            padding-bottom: 4px;
            border-bottom: 1px solid #e5e7eb;
        }

        .info-block p {
            margin-bottom: 3px;
            color: #4b5563;
        }

        /* Enhanced Services & Materials Section */
        .services-section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 15px;
            padding: 10px 15px;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-left: 4px solid #3b82f6;
            border-radius: 6px;
        }

        .category-section {
            margin-bottom: 25px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
        }

        .category-header {
            background: linear-gradient(135deg, #1f2937 0%, #374151 100%);
            color: white;
            padding: 12px 15px;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.3px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .category-icon {
            font-size: 16px;
        }

        .services-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        .services-table thead {
            background-color: #f8fafc;
        }

        .services-table th {
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            color: #374151;
            border-bottom: 2px solid #e5e7eb;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .services-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #f3f4f6;
            color: #4b5563;
            vertical-align: top;
        }

        .services-table tbody tr:nth-child(even) {
            background-color: #fafbfc;
        }

        .services-table tbody tr:hover {
            background-color: #f0f9ff;
        }

        .item-details {
            margin-top: 4px;
        }

        .item-sku {
            color: #6b7280;
            font-size: 10px;
            font-family: monospace;
            background: #f3f4f6;
            padding: 2px 6px;
            border-radius: 3px;
            display: inline-block;
        }

        .item-description {
            color: #6b7280;
            font-size: 10px;
            margin-top: 2px;
            line-height: 1.3;
        }

        .category-subtotal {
            background: #f8fafc;
            font-weight: 600;
            border-top: 2px solid #e5e7eb;
        }

        .category-subtotal td {
            padding: 10px 15px;
            color: #1f2937;
        }

        /* Material Category Badges */
        .material-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-top: 3px;
        }

        .badge-engine {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-transmission {
            background: #ddd6fe;
            color: #5b21b6;
        }

        .badge-brakes {
            background: #fecaca;
            color: #dc2626;
        }

        .badge-electrical {
            background: #bfdbfe;
            color: #1d4ed8;
        }

        .badge-body {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-fluids {
            background: #fed7d7;
            color: #c53030;
        }

        .badge-filters {
            background: #e0e7ff;
            color: #3730a3;
        }

        .badge-other {
            background: #f3f4f6;
            color: #374151;
        }

        /* Barcode Integration */
        .barcode-info {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 3px;
        }

        .barcode-icon {
            width: 16px;
            height: 10px;
            background: linear-gradient(90deg, #000 20%, #fff 20%, #fff 40%, #000 40%, #000 60%, #fff 60%, #fff 80%, #000 80%);
            border-radius: 2px;
        }

        .barcode-text {
            font-family: monospace;
            font-size: 9px;
            color: #6b7280;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        /* Totals Section */
        .totals-section {
            margin-top: 20px;
            border-top: 2px solid #e5e7eb;
            padding-top: 15px;
        }

        .totals-grid {
            display: grid;
            grid-template-columns: 1fr 200px;
            gap: 20px;
        }

        .payment-info h4 {
            font-size: 14px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .payment-info p {
            color: #6b7280;
            font-size: 11px;
            margin-bottom: 2px;
        }

        .totals-table {
            width: 100%;
        }

        .totals-table tr {
            border-bottom: 1px solid #f3f4f6;
        }

        .totals-table td {
            padding: 8px 0;
            color: #4b5563;
        }

        .totals-table .total-row {
            border-top: 2px solid #e5e7eb;
            font-weight: bold;
            color: #1f2937;
            font-size: 14px;
        }

        .totals-table .total-row td {
            padding: 12px 0;
        }

        /* Footer */
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
        }

        .footer-text {
            color: #6b7280;
            font-size: 10px;
            line-height: 1.4;
        }

        .footer-text strong {
            color: #374151;
        }

        /* Print Styles */
        @media print {
            body {
                font-size: 11px;
            }
            
            .invoice-container {
                padding: 0;
                box-shadow: none;
            }

            .no-print {
                display: none;
            }

            .page-break {
                page-break-after: always;
            }
        }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-completed {
            background-color: #dcfce7;
            color: #166534;
        }

        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }

        /* Print Button */
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #1f2937;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .print-button:hover {
            background: #111827;
        }

        @media print {
            .print-button {
                display: none;
            }
        }
    </style>
</head>
<body>
    <button class="print-button no-print" onclick="window.print()">
        🖨️ Print Invoice
    </button>

    <div class="invoice-container">
        <!-- Header -->
        <div class="header">
            <div class="logo-section">
                <!-- Company Logo - Replace with your logo path -->
                <div class="company-info">
                    <h1>Service Station Management</h1>
                    <p>
                        Professional Automotive Services<br>
                        123 Main Street, Colombo 07<br>
                        Phone: +94 11 234 5678<br>
                        Email: info@servicestation.lk<br>
                        Registration: PV 12345678
                    </p>
                </div>
            </div>
            <div class="invoice-title">
                <h2>INVOICE</h2>
                <div class="invoice-meta">
                    <p><strong>Invoice #:</strong> INV-{{ str_pad($jobCard->id, 6, '0', STR_PAD_LEFT) }}</p>
                    <p><strong>Job Card #:</strong> {{ $jobCard->job_number ?? 'JOB-' . str_pad($jobCard->id, 4, '0', STR_PAD_LEFT) }}</p>
                    <p><strong>Date:</strong> {{ now()->format('d M Y') }}</p>
                    <p><strong>Status:</strong> 
                        <span class="status-badge status-{{ $jobCard->status === 'completed' ? 'completed' : 'pending' }}">
                            {{ ucfirst($jobCard->status) }}
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Customer & Vehicle Information -->
        <div class="info-section">
            <div class="info-block">
                <h3>Bill To</h3>
                @if($jobCard->customer)
                    <p><strong>{{ $jobCard->customer->name }}</strong></p>
                    @if($jobCard->customer->address)
                        <p>{{ $jobCard->customer->address }}</p>
                    @endif
                    @if($jobCard->customer->phone)
                        <p>Phone: {{ $jobCard->customer->phone }}</p>
                    @endif
                    @if($jobCard->customer->email)
                        <p>Email: {{ $jobCard->customer->email }}</p>
                    @endif
                @else
                    <p>Customer information not available</p>
                @endif
            </div>
            <div class="info-block">
                <h3>Vehicle Information</h3>
                @if($jobCard->vehicle)
                    <p><strong>{{ $jobCard->vehicle->make }} {{ $jobCard->vehicle->model }}</strong></p>
                    @if($jobCard->vehicle->year)
                        <p>Year: {{ $jobCard->vehicle->year }}</p>
                    @endif
                    @if($jobCard->vehicle->license_plate)
                        <p>License Plate: {{ $jobCard->vehicle->license_plate }}</p>
                    @endif
                    @if($jobCard->vehicle->vin)
                        <p>VIN: {{ $jobCard->vehicle->vin }}</p>
                    @endif
                    @if($jobCard->current_mileage)
                        <p>Mileage: {{ number_format($jobCard->current_mileage) }} km</p>
                    @endif
                @else
                    <p>Vehicle information not available</p>
                @endif
            </div>
        </div>

        <!-- Enhanced Services & Materials Section -->
        <div class="services-section">
            <h3 class="section-title">
                <span class="category-icon">🔧</span>
                Services & Materials Breakdown
            </h3>
            
            @php
                // Categorize services and materials
                $serviceCategories = [];
                $materialCategories = [];
                $serviceTotal = 0;
                $materialTotal = 0;

                // Process services
                if($jobCard->items && $jobCard->items->count() > 0) {
                    foreach($jobCard->items as $item) {
                        $categoryName = $item->serviceType->category ?? 'General Services';
                        if (!isset($serviceCategories[$categoryName])) {
                            $serviceCategories[$categoryName] = [];
                        }
                        $serviceCategories[$categoryName][] = $item;
                        $serviceTotal += $item->total_price ?? 0;
                    }
                }

                // Process materials with enhanced categorization
                if($jobCard->materials && $jobCard->materials->count() > 0) {
                    foreach($jobCard->materials as $material) {
                        $categoryName = $material->product->category ?? 'Miscellaneous Parts';
                        
                        // Enhanced auto-categorization based on product name
                        $productName = strtolower($material->product->name ?? '');
                        if (strpos($productName, 'oil') !== false || strpos($productName, 'fluid') !== false) {
                            $categoryName = 'Fluids & Lubricants';
                        } elseif (strpos($productName, 'filter') !== false) {
                            $categoryName = 'Filters & Air System';
                        } elseif (strpos($productName, 'brake') !== false || strpos($productName, 'pad') !== false) {
                            $categoryName = 'Brake System';
                        } elseif (strpos($productName, 'engine') !== false || strpos($productName, 'spark') !== false || strpos($productName, 'belt') !== false) {
                            $categoryName = 'Engine Components';
                        } elseif (strpos($productName, 'electric') !== false || strpos($productName, 'battery') !== false || strpos($productName, 'bulb') !== false) {
                            $categoryName = 'Electrical System';
                        } elseif (strpos($productName, 'transmission') !== false || strpos($productName, 'gear') !== false) {
                            $categoryName = 'Transmission System';
                        } elseif (strpos($productName, 'body') !== false || strpos($productName, 'paint') !== false || strpos($productName, 'trim') !== false) {
                            $categoryName = 'Body & Exterior';
                        }

                        if (!isset($materialCategories[$categoryName])) {
                            $materialCategories[$categoryName] = [];
                        }
                        $materialCategories[$categoryName][] = $material;
                        $materialTotal += $material->total_cost ?? 0;
                    }
                }

                // Function to get category badge class
                function getCategoryBadgeClass($categoryName) {
                    $category = strtolower($categoryName);
                    if (strpos($category, 'engine') !== false) return 'badge-engine';
                    if (strpos($category, 'transmission') !== false) return 'badge-transmission';
                    if (strpos($category, 'brake') !== false) return 'badge-brakes';
                    if (strpos($category, 'electrical') !== false) return 'badge-electrical';
                    if (strpos($category, 'body') !== false) return 'badge-body';
                    if (strpos($category, 'fluid') !== false) return 'badge-fluids';
                    if (strpos($category, 'filter') !== false) return 'badge-filters';
                    return 'badge-other';
                }

                // Function to get category icon
                function getCategoryIcon($categoryName) {
                    $category = strtolower($categoryName);
                    if (strpos($category, 'engine') !== false) return '🔩';
                    if (strpos($category, 'transmission') !== false) return '⚙️';
                    if (strpos($category, 'brake') !== false) return '🛑';
                    if (strpos($category, 'electrical') !== false) return '⚡';
                    if (strpos($category, 'body') !== false) return '🚗';
                    if (strpos($category, 'fluid') !== false) return '🛢️';
                    if (strpos($category, 'filter') !== false) return '🌬️';
                    if (strpos($category, 'service') !== false) return '🔧';
                    return '📦';
                }
            @endphp

            <!-- Service Categories -->
            @if(count($serviceCategories) > 0)
                @foreach($serviceCategories as $categoryName => $services)
                    <div class="category-section">
                        <div class="category-header">
                            <span class="category-icon">{{ getCategoryIcon($categoryName) }}</span>
                            <span>{{ $categoryName }}</span>
                        </div>
                        <table class="services-table">
                            <thead>
                                <tr>
                                    <th style="width: 45%">Service Description</th>
                                    <th style="width: 15%" class="text-center">Quantity</th>
                                    <th style="width: 20%" class="text-right">Unit Rate</th>
                                    <th style="width: 20%" class="text-right">Total Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $categorySubtotal = 0; @endphp
                                @foreach($services as $service)
                                    @php $categorySubtotal += $service->total_price ?? 0; @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $service->serviceType->name ?? 'Service' }}</strong>
                                            @if($service->description)
                                                <div class="item-description">{{ $service->description }}</div>
                                            @endif
                                            @if($service->serviceType && $service->serviceType->warranty_period)
                                                <div class="item-description">
                                                    <span style="color: #059669;">🛡️ {{ $service->serviceType->warranty_period }} warranty</span>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $service->quantity ?? 1 }}</td>
                                        <td class="text-right">LKR {{ number_format($service->unit_price ?? 0, 2) }}</td>
                                        <td class="text-right">LKR {{ number_format($service->total_price ?? 0, 2) }}</td>
                                    </tr>
                                @endforeach
                                <tr class="category-subtotal">
                                    <td colspan="3"><strong>{{ $categoryName }} Subtotal</strong></td>
                                    <td class="text-right"><strong>LKR {{ number_format($categorySubtotal, 2) }}</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @endforeach
            @endif

            <!-- Material Categories -->
            @if(count($materialCategories) > 0)
                @foreach($materialCategories as $categoryName => $materials)
                    <div class="category-section">
                        <div class="category-header">
                            <span class="category-icon">{{ getCategoryIcon($categoryName) }}</span>
                            <span>{{ $categoryName }}</span>
                        </div>
                        <table class="services-table">
                            <thead>
                                <tr>
                                    <th style="width: 45%">Part/Material</th>
                                    <th style="width: 15%" class="text-center">Quantity</th>
                                    <th style="width: 20%" class="text-right">Unit Cost</th>
                                    <th style="width: 20%" class="text-right">Total Cost</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $categorySubtotal = 0; @endphp
                                @foreach($materials as $material)
                                    @php $categorySubtotal += $material->total_cost ?? 0; @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $material->product->name ?? 'Material' }}</strong>
                                            <div class="item-details">
                                                @if($material->product && $material->product->sku)
                                                    <span class="item-sku">SKU: {{ $material->product->sku }}</span>
                                                @endif
                                                @if($material->product && $material->product->barcode)
                                                    <div class="barcode-info">
                                                        <div class="barcode-icon"></div>
                                                        <span class="barcode-text">{{ $material->product->barcode }}</span>
                                                    </div>
                                                @endif
                                                @if($material->product && $material->product->brand)
                                                    <div class="item-description">Brand: {{ $material->product->brand }}</div>
                                                @endif
                                                <span class="material-badge {{ getCategoryBadgeClass($categoryName) }}">
                                                    {{ str_replace(['System', 'Components', '&'], ['', '', '+'], $categoryName) }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-center">{{ $material->quantity ?? 1 }}</td>
                                        <td class="text-right">LKR {{ number_format($material->unit_cost ?? 0, 2) }}</td>
                                        <td class="text-right">LKR {{ number_format($material->total_cost ?? 0, 2) }}</td>
                                    </tr>
                                @endforeach
                                <tr class="category-subtotal">
                                    <td colspan="3"><strong>{{ $categoryName }} Subtotal</strong></td>
                                    <td class="text-right"><strong>LKR {{ number_format($categorySubtotal, 2) }}</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @endforeach
            @endif

            @if(count($serviceCategories) === 0 && count($materialCategories) === 0)
                <div style="text-align: center; padding: 40px; color: #6b7280; background-color: #f9fafb; border-radius: 8px; border: 1px solid #e5e7eb;">
                    <div style="font-size: 48px; margin-bottom: 15px;">📝</div>
                    <h4 style="color: #374151; margin-bottom: 10px;">No Services or Materials Recorded</h4>
                    <p>This job card does not have any services or materials associated with it yet.</p>
                    @if($jobCard->customer_complaints)
                        <div style="margin-top: 20px; padding: 15px; background: #fef3c7; border-radius: 6px; border-left: 4px solid #f59e0b;">
                            <p style="color: #92400e;"><strong>Customer Complaint:</strong> {{ $jobCard->customer_complaints }}</p>
                        </div>
                    @endif
                    @if($jobCard->inspection_notes)
                        <div style="margin-top: 15px; padding: 15px; background: #ede9fe; border-radius: 6px; border-left: 4px solid #8b5cf6;">
                            <p style="color: #5b21b6;"><strong>Service Notes:</strong> {{ $jobCard->inspection_notes }}</p>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Totals -->
        <div class="totals-section">
            <div class="totals-grid">
                <div class="payment-info">
                    <h4>Payment Information</h4>
                    <p><strong>Payment Terms:</strong> Due on receipt</p>
                    <p><strong>Payment Methods:</strong> Cash, Card, Bank Transfer</p>
                    
                    @if($jobCard->customer_complaints)
                        <h4 style="margin-top: 15px;">Customer Complaint</h4>
                        <p>{{ $jobCard->customer_complaints }}</p>
                    @endif
                    
                    @if($jobCard->inspection_notes)
                        <h4 style="margin-top: 15px;">Service Notes</h4>
                        <p>{{ $jobCard->inspection_notes }}</p>
                    @endif
                </div>
                
                <div>
                    <table class="totals-table">
                        @php
                            $subtotal = $serviceTotal + $materialTotal;
                            $taxAmount = $jobCard->tax_amount ?? ($subtotal * 0.15);
                            $discount = $jobCard->discount_amount ?? 0;
                            $total = $jobCard->total_amount ?? ($subtotal + $taxAmount - $discount);
                        @endphp
                        
                        @if($serviceTotal > 0)
                            <tr>
                                <td>🔧 Service Charges:</td>
                                <td class="text-right">LKR {{ number_format($serviceTotal, 2) }}</td>
                            </tr>
                        @endif
                        
                        @if($materialTotal > 0)
                            <tr>
                                <td>📦 Materials & Parts:</td>
                                <td class="text-right">LKR {{ number_format($materialTotal, 2) }}</td>
                            </tr>
                        @endif
                        
                        <tr style="border-top: 1px solid #d1d5db;">
                            <td><strong>Subtotal:</strong></td>
                            <td class="text-right"><strong>LKR {{ number_format($subtotal, 2) }}</strong></td>
                        </tr>
                        
                        @if($discount > 0)
                            <tr>
                                <td>💰 Discount Applied:</td>
                                <td class="text-right" style="color: #059669;">-LKR {{ number_format($discount, 2) }}</td>
                            </tr>
                        @endif
                        
                        <tr>
                            <td>🧾 VAT (15%):</td>
                            <td class="text-right">LKR {{ number_format($taxAmount, 2) }}</td>
                        </tr>
                        
                        <tr class="total-row">
                            <td><strong>💳 TOTAL AMOUNT:</strong></td>
                            <td class="text-right"><strong>LKR {{ number_format($total, 2) }}</strong></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Enhanced Footer -->
        <div class="footer">
            @if(count($serviceCategories) > 0 || count($materialCategories) > 0)
                <!-- Service Summary Statistics -->
                <div style="background: #f8fafc; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #e5e7eb;">
                    <h4 style="color: #1f2937; margin-bottom: 10px; font-size: 12px;">📊 Service Summary</h4>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; font-size: 11px;">
                        @if(count($serviceCategories) > 0)
                            <div>
                                <strong>Service Categories:</strong> {{ count($serviceCategories) }}<br>
                                <strong>Total Services:</strong> {{ collect($serviceCategories)->flatten()->count() }}
                            </div>
                        @endif
                        @if(count($materialCategories) > 0)
                            <div>
                                <strong>Parts Categories:</strong> {{ count($materialCategories) }}<br>
                                <strong>Total Parts:</strong> {{ collect($materialCategories)->flatten()->count() }}
                            </div>
                        @endif
                        <div>
                            <strong>Invoice Generated:</strong> {{ now()->format('d M Y H:i') }}<br>
                            <strong>Job Duration:</strong> 
                            @if($jobCard->created_at && $jobCard->updated_at)
                                {{ $jobCard->created_at->diffForHumans($jobCard->updated_at, true) }}
                            @else
                                N/A
                            @endif
                        </div>
                        @if($jobCard->technician_notes || $jobCard->customer_complaints)
                            <div>
                                <strong>Additional Notes:</strong> Available<br>
                                <strong>Customer Feedback:</strong> {{ $jobCard->customer_complaints ? 'Recorded' : 'None' }}
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- QR Code for Digital Verification -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding: 15px; background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-radius: 8px;">
                <div style="flex: 1;">
                    <h4 style="color: #1f2937; margin-bottom: 8px; font-size: 12px;">📱 Digital Verification</h4>
                    <p style="font-size: 10px; color: #6b7280;">Scan QR code to verify invoice authenticity and access digital receipt</p>
                </div>
                <div style="width: 60px; height: 60px; background: #1f2937; color: white; display: flex; align-items: center; justify-content: center; border-radius: 6px; font-size: 8px; text-align: center;">
                    QR<br>CODE<br>
                    <small style="font-size: 6px;">INV-{{ str_pad($jobCard->id, 6, '0', STR_PAD_LEFT) }}</small>
                </div>
            </div>

            <div class="footer-text">
                <p><strong>🙏 Thank you for choosing our professional automotive services!</strong></p>
                <p style="margin: 8px 0;">
                    For service inquiries: <strong>+94 11 234 5678</strong> | 
                    Email: <strong>info@servicestation.lk</strong> | 
                    Emergency: <strong>+94 77 123 4567</strong>
                </p>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin: 15px 0; font-size: 9px; color: #4b5563;">
                    <div>
                        <strong style="color: #1f2937;">🛡️ Service Warranty</strong><br>
                        All services guaranteed for 30 days or 1,000 km whichever comes first. 
                        Parts warranty as per manufacturer specifications.
                    </div>
                    <div>
                        <strong style="color: #1f2937;">📋 Terms & Conditions</strong><br>
                        Payment due within 7 days. Late payments subject to 2% monthly charge. 
                        Customer responsible for insurance claims.
                    </div>
                    <div>
                        <strong style="color: #1f2937;">♻️ Environmental Policy</strong><br>
                        We properly dispose of all automotive fluids and materials in accordance 
                        with environmental regulations.
                    </div>
                </div>

                <div style="border-top: 1px solid #e5e7eb; padding-top: 10px; margin-top: 15px;">
                    <p style="font-size: 9px; color: #6b7280;">
                        <strong>Business Registration:</strong> PV 12345678 | <strong>VAT Registration:</strong> 123456789V
                        | <strong>Generated:</strong> {{ now()->format('d M Y \a\t H:i') }} by System v2.0
                    </p>
                    @if($jobCard->approved_by)
                        <p style="font-size: 9px; color: #059669; margin-top: 5px;">
                            ✅ <strong>Supervisor Approved:</strong> {{ $jobCard->approvedBy->name ?? 'Unknown' }} 
                            on {{ $jobCard->approved_at ? $jobCard->approved_at->format('d M Y H:i') : 'N/A' }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-focus print dialog when accessed directly
        if (window.location.pathname.includes('/invoice')) {
            window.addEventListener('load', function() {
                // Small delay to ensure page is fully loaded
                setTimeout(function() {
                    // Uncomment the line below to auto-print when page loads
                    // window.print();
                }, 100);
            });
        }
    </script>
</body>
</html>