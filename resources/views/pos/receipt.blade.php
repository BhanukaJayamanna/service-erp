<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt #{{ $receiptData['sale']->sale_number }}</title>
    <style>
        /* Base styles for thermal printer (80mm) */
        body {
            font-family: 'Courier New', monospace;
            width: 80mm;
            margin: 0 auto;
            font-size: 12px;
            line-height: 1.4;
            padding: 5mm;
            box-sizing: border-box;
        }

        /* A4 paper styles */
        @media print and (min-width: 210mm) {
            body {
                width: 210mm;
                max-width: 210mm;
                margin: 0 auto;
                font-size: 14px;
                line-height: 1.6;
                padding: 20mm;
            }

            .receipt-header {
                text-align: center;
                margin-bottom: 30px;
            }

            .receipt-header .company-name {
                font-size: 24px;
                font-weight: bold;
                margin-bottom: 10px;
            }

            .receipt-header .company-info {
                font-size: 12px;
                color: #666;
            }

            .receipt-title {
                font-size: 18px;
                font-weight: bold;
                text-align: center;
                margin: 20px 0;
                padding: 10px;
                border: 2px solid #000;
                border-radius: 5px;
            }

            .receipt-details {
                margin: 20px 0;
                padding: 15px;
                background: #f9f9f9;
                border-radius: 5px;
            }

            .items-table {
                width: 100%;
                border-collapse: collapse;
                margin: 20px 0;
            }

            .items-table th,
            .items-table td {
                padding: 8px 12px;
                text-align: left;
                border-bottom: 1px solid #ddd;
            }

            .items-table th {
                background: #f0f0f0;
                font-weight: bold;
            }

            .items-table .item-total {
                text-align: right;
            }

            .totals-section {
                margin: 20px 0;
                padding: 15px;
                background: #f0f0f0;
                border-radius: 5px;
            }

            .total-line {
                display: flex;
                justify-content: space-between;
                margin: 5px 0;
                padding: 5px 0;
            }

            .total-line.final {
                border-top: 2px solid #000;
                font-weight: bold;
                font-size: 16px;
                margin-top: 10px;
                padding-top: 10px;
            }

            .footer {
                text-align: center;
                margin-top: 30px;
                padding: 20px;
                border-top: 1px solid #ddd;
                color: #666;
            }
        }

        /* Thermal printer specific styles */
        @media print and (max-width: 100mm) {
            body {
                width: 80mm;
                font-size: 11px;
                padding: 3mm;
            }
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .border-b { border-bottom: 1px dashed #000; }
        .border-t { border-top: 1px dashed #000; }
        .py-2 { padding: 8px 0; }
        .mb-2 { margin-bottom: 8px; }
        .mb-4 { margin-bottom: 16px; }
        .mt-4 { margin-top: 16px; }
        .flex { display: flex; }
        .justify-between { justify-content: space-between; }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <!-- Company Header -->
    <div class="receipt-header">
        <div class="company-name font-bold">{{ $receiptData['company']['name'] }}</div>
        <div class="company-info">
            <div>{{ $receiptData['company']['address'] }}</div>
            <div>{{ $receiptData['company']['phone'] }}</div>
            <div>{{ $receiptData['company']['email'] }}</div>
        </div>
    </div>

    <!-- Receipt Title -->
    <div class="receipt-title">
        RECEIPT #{{ $receiptData['sale']->sale_number }}
    </div>

    <!-- Sale Details -->
    <div class="receipt-details">
        <div><strong>Date:</strong> {{ $receiptData['sale']->sale_date->format('Y-m-d H:i:s') }}</div>
        <div><strong>Cashier:</strong> {{ $receiptData['sale']->cashier->name }}</div>
        @if($receiptData['sale']->customer)
        <div><strong>Customer:</strong> {{ $receiptData['sale']->customer->name }}</div>
        @endif
    </div>

    <!-- Items Table -->
    <table class="items-table">
        <thead>
            <tr>
                <th>Item</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($receiptData['sale']->items as $item)
            <tr>
                <td>{{ $item->product_name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>LKR {{ number_format($item->unit_price, 2) }}</td>
                <td class="item-total">LKR {{ number_format($item->total_price, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Totals Section -->
    <div class="totals-section">
        <div class="total-line">
            <span>Subtotal:</span>
            <span>LKR {{ number_format($receiptData['sale']->subtotal, 2) }}</span>
        </div>

        @if($receiptData['sale']->discount_amount > 0)
        <div class="total-line">
            <span>Discount:</span>
            <span>-LKR {{ number_format($receiptData['sale']->discount_amount, 2) }}</span>
        </div>
        @endif

        @if($receiptData['sale']->tax_amount > 0)
        <div class="total-line">
            <span>Tax:</span>
            <span>LKR {{ number_format($receiptData['sale']->tax_amount, 2) }}</span>
        </div>
        @endif

        <div class="total-line final">
            <span>TOTAL:</span>
            <span>LKR {{ number_format($receiptData['sale']->total_amount, 2) }}</span>
        </div>

        <div class="total-line">
            <span>Payment ({{ ucfirst($receiptData['sale']->payment_method) }}):</span>
            <span>LKR {{ number_format($receiptData['sale']->paid_amount, 2) }}</span>
        </div>

        @if($receiptData['sale']->change_amount > 0)
        <div class="total-line">
            <span>Change:</span>
            <span>LKR {{ number_format($receiptData['sale']->change_amount, 2) }}</span>
        </div>
        @endif
    </div>

    <!-- Footer -->
    <div class="footer">
        <div>Thank you for your business!</div>
        <div>Printed: {{ $receiptData['printed_at']->format('Y-m-d H:i:s') }}</div>
    </div>
</body>
</html>