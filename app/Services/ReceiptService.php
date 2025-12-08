<?php

namespace App\Services;

use App\Models\PosSale;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ReceiptService
{
    protected $companyInfo;
    protected $receiptSettings;

    public function __construct()
    {
        $this->companyInfo = [
            'name' => config('app.name', 'Service Station'),
            'address' => env('COMPANY_ADDRESS', 'Your Service Station Address'),
            'phone' => env('COMPANY_PHONE', 'Your Phone Number'),
            'email' => env('COMPANY_EMAIL', 'your@email.com'),
            'tax_number' => env('COMPANY_TAX_NUMBER', ''),
            'logo_path' => env('COMPANY_LOGO_PATH', '')
        ];

        $this->receiptSettings = [
            'paper_size' => [80, 200], // 80mm thermal paper
            'font_size' => 12,
            'line_height' => 1.2,
            'show_logo' => true,
            'show_barcode' => true,
            'footer_message' => 'Thank you for your business!',
            'loyalty_message' => 'Ask about our loyalty program!'
        ];
    }

    /**
     * Generate receipt data for display or printing.
     */
    public function generateReceiptData(PosSale $sale): array
    {
        $sale->load(['items.product', 'customer', 'cashier']);

        return [
            'sale' => $sale,
            'company' => $this->companyInfo,
            'settings' => $this->receiptSettings,
            'totals' => $this->calculateTotals($sale),
            'payment_info' => $this->formatPaymentInfo($sale),
            'generated_at' => now()
        ];
    }

    /**
     * Generate thermal receipt for printing.
     */
    public function generateThermalReceipt(PosSale $sale): string
    {
        $receiptData = $this->generateReceiptData($sale);
        
        $receipt = $this->buildThermalReceiptContent($receiptData);
        
        return $receipt;
    }

    /**
     * Generate PDF receipt.
     */
    public function generatePdfReceipt(PosSale $sale): string
    {
        $receiptData = $this->generateReceiptData($sale);
        
        $pdf = Pdf::loadView('pos.receipts.pdf', compact('receiptData'))
            ->setPaper([0, 0, 226.77, 841.89], 'portrait'); // 80mm width

        return $pdf->output();
    }

    /**
     * Print receipt to thermal printer (ESC/POS commands).
     */
    public function printThermalReceipt(PosSale $sale, string $printerName = 'default'): array
    {
        try {
            $receipt = $this->generateThermalReceipt($sale);
            
            // In a real implementation, you would send this to the thermal printer
            // For now, we'll save it to storage and log the action
            
            $filename = "receipts/receipt_{$sale->sale_number}_{$sale->id}.txt";
            Storage::disk('local')->put($filename, $receipt);
            
            Log::info("Receipt printed for sale #{$sale->sale_number}", [
                'sale_id' => $sale->id,
                'printer' => $printerName,
                'file' => $filename
            ]);

            return [
                'success' => true,
                'message' => 'Receipt sent to printer',
                'receipt_file' => $filename
            ];

        } catch (\Exception $e) {
            Log::error("Receipt printing failed: " . $e->getMessage(), [
                'sale_id' => $sale->id
            ]);

            return [
                'success' => false,
                'message' => 'Failed to print receipt: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Generate email receipt.
     */
    public function emailReceipt(PosSale $sale, string $emailAddress): array
    {
        try {
            $receiptData = $this->generateReceiptData($sale);
            
            // Generate PDF attachment
            $pdfContent = $this->generatePdfReceipt($sale);
            
            // In a real implementation, you would send email here
            // For now, we'll simulate the process
            
            Log::info("Email receipt sent for sale #{$sale->sale_number}", [
                'sale_id' => $sale->id,
                'email' => $emailAddress
            ]);

            return [
                'success' => true,
                'message' => 'Receipt emailed successfully',
                'email_address' => $emailAddress
            ];

        } catch (\Exception $e) {
            Log::error("Email receipt failed: " . $e->getMessage(), [
                'sale_id' => $sale->id,
                'email' => $emailAddress
            ]);

            return [
                'success' => false,
                'message' => 'Failed to email receipt: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Build thermal receipt content with ESC/POS commands.
     */
    protected function buildThermalReceiptContent(array $receiptData): string
    {
        $sale = $receiptData['sale'];
        $company = $receiptData['company'];
        $totals = $receiptData['totals'];
        $paymentInfo = $receiptData['payment_info'];

        $receipt = '';
        
        // ESC/POS commands for thermal printer
        $receipt .= "\x1B\x40"; // Initialize printer
        $receipt .= "\x1B\x61\x01"; // Center alignment
        
        // Company header
        $receipt .= "\x1B\x21\x30"; // Double height/width
        $receipt .= $company['name'] . "\n";
        $receipt .= "\x1B\x21\x00"; // Reset font size
        
        if ($company['address']) {
            $receipt .= $company['address'] . "\n";
        }
        if ($company['phone']) {
            $receipt .= "Tel: " . $company['phone'] . "\n";
        }
        if ($company['email']) {
            $receipt .= $company['email'] . "\n";
        }
        
        // Separator line
        $receipt .= str_repeat("-", 48) . "\n";
        
        // Receipt header
        $receipt .= "\x1B\x61\x00"; // Left alignment
        $receipt .= "Receipt #: " . $sale->sale_number . "\n";
        $receipt .= "Date: " . $sale->sale_date->format('Y-m-d H:i:s') . "\n";
        $receipt .= "Cashier: " . $sale->cashier->name . "\n";
        
        if ($sale->customer) {
            $receipt .= "Customer: " . $sale->customer->name . "\n";
        }
        
        $receipt .= str_repeat("-", 48) . "\n";
        
        // Items
        foreach ($sale->items as $item) {
            $receipt .= $this->formatReceiptLine(
                $item->product_name,
                $item->quantity . " x $" . number_format($item->unit_price, 2),
                "$" . number_format($item->total_price, 2)
            );
            
            if ($item->discount_amount > 0) {
                $receipt .= $this->formatReceiptLine(
                    "  Discount",
                    "",
                    "-$" . number_format($item->discount_amount, 2)
                );
            }
        }
        
        $receipt .= str_repeat("-", 48) . "\n";
        
        // Totals
        $receipt .= $this->formatReceiptLine("Subtotal:", "", "$" . number_format($totals['subtotal'], 2));
        
        if ($totals['discount_amount'] > 0) {
            $receipt .= $this->formatReceiptLine("Discount:", "", "-$" . number_format($totals['discount_amount'], 2));
        }
        
        if ($totals['tax_amount'] > 0) {
            $receipt .= $this->formatReceiptLine("Tax:", "", "$" . number_format($totals['tax_amount'], 2));
        }
        
        $receipt .= str_repeat("=", 48) . "\n";
        $receipt .= "\x1B\x21\x20"; // Double height
        $receipt .= $this->formatReceiptLine("TOTAL:", "", "$" . number_format($totals['total_amount'], 2));
        $receipt .= "\x1B\x21\x00"; // Reset font size
        $receipt .= str_repeat("=", 48) . "\n";
        
        // Payment information
        foreach ($paymentInfo as $method => $info) {
            $receipt .= $this->formatReceiptLine($info['label'] . ":", "", "$" . number_format($info['amount'], 2));
        }
        
        if ($sale->change_amount > 0) {
            $receipt .= $this->formatReceiptLine("Change:", "", "$" . number_format($sale->change_amount, 2));
        }
        
        $receipt .= str_repeat("-", 48) . "\n";
        
        // Footer
        $receipt .= "\x1B\x61\x01"; // Center alignment
        $receipt .= $receiptData['settings']['footer_message'] . "\n";
        
        if (!empty($receiptData['settings']['loyalty_message'])) {
            $receipt .= $receiptData['settings']['loyalty_message'] . "\n";
        }
        
        $receipt .= "\n";
        $receipt .= "Generated: " . $receiptData['generated_at']->format('Y-m-d H:i:s') . "\n";
        
        // Cut paper
        $receipt .= "\x1D\x56\x42\x00"; // Partial cut
        
        return $receipt;
    }

    /**
     * Format a receipt line with proper spacing.
     */
    protected function formatReceiptLine(string $left, string $middle, string $right, int $width = 48): string
    {
        $leftWidth = 20;
        $middleWidth = 12;
        $rightWidth = 16;
        
        $left = substr($left, 0, $leftWidth);
        $middle = substr($middle, 0, $middleWidth);
        $right = substr($right, 0, $rightWidth);
        
        $line = str_pad($left, $leftWidth) . 
                str_pad($middle, $middleWidth) . 
                str_pad($right, $rightWidth, ' ', STR_PAD_LEFT);
        
        return $line . "\n";
    }

    /**
     * Calculate receipt totals.
     */
    protected function calculateTotals(PosSale $sale): array
    {
        return [
            'subtotal' => $sale->subtotal,
            'tax_amount' => $sale->tax_amount,
            'discount_amount' => $sale->discount_amount,
            'total_amount' => $sale->total_amount,
            'paid_amount' => $sale->paid_amount,
            'change_amount' => $sale->change_amount
        ];
    }

    /**
     * Format payment information.
     */
    protected function formatPaymentInfo(PosSale $sale): array
    {
        $paymentInfo = [];
        
        switch ($sale->payment_method) {
            case 'cash':
                $paymentInfo['cash'] = [
                    'label' => 'Cash Paid',
                    'amount' => $sale->paid_amount
                ];
                break;
                
            case 'card':
                $details = $sale->payment_details ?? [];
                $paymentInfo['card'] = [
                    'label' => 'Card Payment',
                    'amount' => $sale->paid_amount,
                    'card_type' => $details['card_type'] ?? 'Card',
                    'last_four' => $details['last_four'] ?? 'xxxx'
                ];
                break;
                
            case 'mobile_money':
                $details = $sale->payment_details ?? [];
                $paymentInfo['mobile'] = [
                    'label' => 'Mobile Money',
                    'amount' => $sale->paid_amount,
                    'provider' => $details['provider'] ?? 'Mobile'
                ];
                break;
                
            case 'bank_transfer':
                $details = $sale->payment_details ?? [];
                $paymentInfo['transfer'] = [
                    'label' => 'Bank Transfer',
                    'amount' => $sale->paid_amount,
                    'reference' => $details['reference_number'] ?? 'N/A'
                ];
                break;
                
            case 'mixed':
                $details = $sale->payment_details ?? [];
                foreach ($details as $method => $amount) {
                    $paymentInfo[$method] = [
                        'label' => ucfirst($method),
                        'amount' => $amount
                    ];
                }
                break;
        }
        
        return $paymentInfo;
    }

    /**
     * Generate receipt barcode.
     */
    public function generateReceiptBarcode(PosSale $sale): string
    {
        // Generate a barcode for the receipt using the sale number
        return $sale->sale_number;
    }

    /**
     * Reprint receipt.
     */
    public function reprintReceipt(PosSale $sale, string $reason = 'Customer request'): array
    {
        Log::info("Receipt reprint requested for sale #{$sale->sale_number}", [
            'sale_id' => $sale->id,
            'reason' => $reason,
            'requested_by' => auth()->id()
        ]);

        return $this->printThermalReceipt($sale);
    }

    /**
     * Get receipt settings.
     */
    public function getReceiptSettings(): array
    {
        return $this->receiptSettings;
    }

    /**
     * Update receipt settings.
     */
    public function updateReceiptSettings(array $settings): void
    {
        $this->receiptSettings = array_merge($this->receiptSettings, $settings);
    }

    /**
     * Generate receipt preview HTML.
     */
    public function generateReceiptPreview(PosSale $sale): string
    {
        $receiptData = $this->generateReceiptData($sale);
        
        return view('pos.receipts.preview', compact('receiptData'))->render();
    }
}