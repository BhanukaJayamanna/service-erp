<?php

namespace App\Services;

use App\Models\PosSale;
use App\Models\PosSaleItem;
use App\Models\Product;
use App\Models\Customer;
use App\Models\PosCashDrawer;
use App\Models\PosShift;
use App\Models\PosDiscount;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PosService
{
    /**
     * Create a new sale.
     */
    public function createSale(array $data, int $cashierId): PosSale
    {
        // Validate stock availability
        $this->validateStock($data['items']);

        // Create the sale
        $sale = PosSale::create([
            'sale_number' => PosSale::generateSaleNumber(),
            'customer_id' => $data['customer_id'] ?? null,
            'cashier_id' => $cashierId,
            'sale_date' => now(),
            'subtotal' => 0, // Will be calculated and updated
            'tax_amount' => 0, // Will be calculated and updated
            'discount_amount' => 0, // Will be calculated and updated
            'total_amount' => 0, // Will be calculated and updated
            'paid_amount' => $data['paid_amount'],
            'change_amount' => 0, // Will be calculated and updated
            'payment_method' => $data['payment_method'],
            'payment_details' => $data['payment_details'] ?? null,
            'notes' => $data['notes'] ?? null,
            'status' => 'completed'
        ]);

        // Add sale items
        $subtotal = 0;
        $totalTax = 0;
        $totalDiscount = 0;

        foreach ($data['items'] as $item) {
            $product = Product::findOrFail($item['product_id']);
            
            // Apply any item-level discounts
            $itemDiscount = $this->calculateItemDiscount($product, $item['quantity'], $item['unit_price']);
            
            // Calculate tax (assuming 0% for now, can be made configurable)
            $taxRate = 0; // Can be made configurable
            $lineTotal = ($item['unit_price'] * $item['quantity']) - $itemDiscount;
            $taxAmount = $lineTotal * ($taxRate / 100);
            
            $saleItem = PosSaleItem::create([
                'pos_sale_id' => $sale->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'product_code' => $product->code,
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'discount_amount' => $itemDiscount,
                'tax_amount' => $taxAmount,
                'total_price' => $lineTotal + $taxAmount
            ]);

            $subtotal += $lineTotal;
            $totalTax += $taxAmount;
            $totalDiscount += $itemDiscount;

            // Update product stock
            $this->updateProductStock($product, $item['quantity']);
        }

        // Apply sale-level discount
        if (!empty($data['discount_code'])) {
            $discount = PosDiscount::where('code', $data['discount_code'])->valid()->first();
            if ($discount) {
                $saleDiscount = $discount->calculateDiscount($subtotal);
                $totalDiscount += $saleDiscount;
            }
        }

        // Calculate change
        $totalAmount = $subtotal + $totalTax - $totalDiscount;
        $changeAmount = max(0, $data['paid_amount'] - $totalAmount);

        // Update sale totals
        $sale->update([
            'subtotal' => $subtotal,
            'tax_amount' => $totalTax,
            'discount_amount' => $totalDiscount,
            'total_amount' => $totalAmount,
            'change_amount' => $changeAmount
        ]);

        // Update stock movement reference IDs
        StockMovement::where('reference_type', 'pos_sale')
            ->where('created_by', $cashierId)
            ->where('created_at', '>=', now()->subMinutes(1))
            ->update(['reference_id' => $sale->id]);

        // Update shift statistics
        $this->updateShiftStatistics($cashierId, $sale);

        return $sale->fresh(['items', 'customer']);
    }

    /**
     * Hold a sale for later completion.
     */
    public function holdSale(array $data, int $cashierId): PosSale
    {
        $sale = PosSale::create([
            'sale_number' => PosSale::generateSaleNumber(),
            'customer_id' => $data['customer_id'] ?? null,
            'cashier_id' => $cashierId,
            'sale_date' => now(),
            'subtotal' => 0, // Will be calculated and updated
            'tax_amount' => 0, // Will be calculated and updated
            'discount_amount' => 0, // Will be calculated and updated
            'total_amount' => 0, // Will be calculated and updated
            'paid_amount' => 0, // Not paid yet for held sales
            'change_amount' => 0,
            'payment_method' => 'cash', // Default for held sales
            'notes' => $data['notes'] ?? null,
            'status' => 'pending'
        ]);

        $subtotal = 0;

        foreach ($data['items'] as $item) {
            $product = Product::findOrFail($item['product_id']);
            
            $lineTotal = $item['unit_price'] * $item['quantity'];
            
            PosSaleItem::create([
                'pos_sale_id' => $sale->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'product_code' => $product->code,
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total_price' => $lineTotal
            ]);

            $subtotal += $lineTotal;
        }

        $sale->update([
            'subtotal' => $subtotal,
            'total_amount' => $subtotal
        ]);

        return $sale;
    }

    /**
     * Process a refund.
     */
    public function processRefund(PosSale $originalSale, array $refundItems, string $reason, int $cashierId): PosSale
    {
        if (!$originalSale->canBeRefunded()) {
            throw new \Exception('This sale cannot be refunded');
        }

        $refund = PosSale::create([
            'sale_number' => PosSale::generateSaleNumber(),
            'customer_id' => $originalSale->customer_id,
            'cashier_id' => $cashierId,
            'sale_date' => now(),
            'subtotal' => 0, // Will be calculated and updated
            'tax_amount' => 0, // Will be calculated and updated
            'discount_amount' => 0, // Will be calculated and updated
            'total_amount' => 0, // Will be calculated and updated
            'paid_amount' => 0, // Refunds don't have paid amounts
            'change_amount' => 0,
            'payment_method' => $originalSale->payment_method,
            'notes' => $reason,
            'status' => 'completed',
            'is_refund' => true,
            'original_sale_id' => $originalSale->id
        ]);

        $refundTotal = 0;

        foreach ($refundItems as $item) {
            $originalItem = PosSaleItem::findOrFail($item['id']);
            $refundQuantity = min($item['quantity'], $originalItem->quantity);
            
            $unitRefund = $originalItem->total_price / $originalItem->quantity;
            $itemRefund = $unitRefund * $refundQuantity;

            PosSaleItem::create([
                'pos_sale_id' => $refund->id,
                'product_id' => $originalItem->product_id,
                'product_name' => $originalItem->product_name,
                'product_code' => $originalItem->product_code,
                'quantity' => $refundQuantity,
                'unit_price' => $originalItem->unit_price,
                'total_price' => $itemRefund
            ]);

            $refundTotal += $itemRefund;

            // Return stock
            $product = Product::find($originalItem->product_id);
            if ($product) {
                $quantityBefore = $product->current_stock;
                $product->increment('current_stock', $refundQuantity);
                $quantityAfter = $product->current_stock;
                
                // Log stock movement
                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'refund',
                    'quantity' => $refundQuantity,
                    'quantity_before' => $quantityBefore,
                    'quantity_after' => $quantityAfter,
                    'reference_type' => 'pos_refund',
                    'reference_id' => $refund->id,
                    'created_by' => $cashierId,
                    'notes' => "Refund for sale #{$originalSale->sale_number}"
                ]);
            }
        }

        $refund->update([
            'subtotal' => $refundTotal,
            'total_amount' => $refundTotal,
            'paid_amount' => $refundTotal
        ]);

        return $refund->fresh(['items', 'customer']);
    }

    /**
     * Start a new shift.
     */
    public function startShift(int $cashierId, float $openingAmount, array $denominationCount = [], string $notes = null): PosShift
    {
        // Create cash drawer
        $cashDrawer = PosCashDrawer::create([
            'cashier_id' => $cashierId,
            'opening_amount' => $openingAmount,
            'opened_at' => now(),
            'status' => 'open',
            'opening_notes' => $notes,
            'denomination_count' => $denominationCount
        ]);

        // Create shift
        $shift = PosShift::create([
            'cashier_id' => $cashierId,
            'cash_drawer_id' => $cashDrawer->id,
            'started_at' => now(),
            'status' => 'active'
        ]);

        return $shift->fresh('cashDrawer');
    }

    /**
     * End a shift.
     */
    public function endShift(int $shiftId, float $closingAmount, array $denominationCount = [], string $notes = null): void
    {
        $shift = PosShift::with('cashDrawer')->findOrFail($shiftId);
        
        if ($shift->status !== 'active') {
            throw new \Exception('Shift is not active');
        }

        // Close cash drawer
        $shift->cashDrawer->close($closingAmount, $denominationCount, $notes);

        // End shift
        $shift->end();
    }

    /**
     * Generate receipt data.
     */
    public function generateReceiptData(PosSale $sale): array
    {
        return [
            'sale' => $sale->load(['items', 'customer', 'cashier']),
            'company' => [
                'name' => config('app.name', 'Service Station'),
                'address' => env('COMPANY_ADDRESS', 'Your Service Station Address'),
                'phone' => env('COMPANY_PHONE', 'Your Phone Number'),
                'email' => env('COMPANY_EMAIL', 'your@email.com')
            ],
            'printed_at' => now()
        ];
    }

    /**
     * Get daily sales summary.
     */
    public function getDailySummary(int $cashierId): array
    {
        $today = Carbon::today();
        
        $sales = PosSale::where('cashier_id', $cashierId)
            ->whereDate('sale_date', $today)
            ->where('status', 'completed')
            ->get();

        $completedSales = $sales->where('is_refund', false);
        $refunds = $sales->where('is_refund', true);

        return [
            'total_sales' => $completedSales->sum('total_amount'),
            'total_refunds' => $refunds->sum('total_amount'),
            'net_sales' => $completedSales->sum('total_amount') - $refunds->sum('total_amount'),
            'transaction_count' => $completedSales->count(),
            'refund_count' => $refunds->count(),
            'average_transaction' => $completedSales->count() > 0 ? $completedSales->avg('total_amount') : 0,
            'payment_methods' => [
                'cash' => $completedSales->where('payment_method', 'cash')->sum('total_amount'),
                'card' => $completedSales->where('payment_method', 'card')->sum('total_amount'),
                'mobile_money' => $completedSales->where('payment_method', 'mobile_money')->sum('total_amount'),
                'other' => $completedSales->whereIn('payment_method', ['bank_transfer', 'mixed'])->sum('total_amount')
            ]
        ];
    }

    /**
     * Get shift summary.
     */
    public function getShiftSummary(int $shiftId): array
    {
        $shift = PosShift::with('cashDrawer')->findOrFail($shiftId);
        
        $sales = PosSale::where('cashier_id', $shift->cashier_id)
            ->whereBetween('sale_date', [$shift->started_at, $shift->ended_at ?? now()])
            ->where('status', 'completed')
            ->get();

        $completedSales = $sales->where('is_refund', false);
        $refunds = $sales->where('is_refund', true);

        return [
            'shift' => $shift,
            'sales_summary' => [
                'total_sales' => $completedSales->sum('total_amount'),
                'total_refunds' => $refunds->sum('total_amount'),
                'net_sales' => $completedSales->sum('total_amount') - $refunds->sum('total_amount'),
                'transaction_count' => $completedSales->count(),
                'refund_count' => $refunds->count()
            ],
            'cash_summary' => [
                'opening_amount' => $shift->cashDrawer->opening_amount,
                'expected_amount' => $shift->cashDrawer->calculateExpectedAmount(),
                'closing_amount' => $shift->cashDrawer->closing_amount,
                'variance' => $shift->cashDrawer->difference_amount,
                'variance_status' => $shift->cashDrawer->getVarianceStatus()
            ]
        ];
    }

    /**
     * Generate shift report.
     */
    public function generateShiftReport(int $shiftId): array
    {
        $summary = $this->getShiftSummary($shiftId);
        $shift = $summary['shift'];
        
        // Get detailed sales data
        $sales = PosSale::where('cashier_id', $shift->cashier_id)
            ->whereBetween('sale_date', [$shift->started_at, $shift->ended_at ?? now()])
            ->where('status', 'completed')
            ->with(['items.product', 'customer'])
            ->get();

        // Get top selling products
        $topProducts = $sales->flatMap->items
            ->groupBy('product_id')
            ->map(function ($items) {
                $first = $items->first();
                return [
                    'product_name' => $first->product_name,
                    'quantity_sold' => $items->sum('quantity'),
                    'total_revenue' => $items->sum('total_price')
                ];
            })
            ->sortByDesc('quantity_sold')
            ->take(10);

        $summary['detailed_sales'] = $sales;
        $summary['top_products'] = $topProducts->values();

        return $summary;
    }

    /**
     * Validate stock availability.
     */
    protected function validateStock(array $items): void
    {
        foreach ($items as $item) {
            $product = Product::findOrFail($item['product_id']);
            
            if ($product->current_stock < $item['quantity']) {
                throw new \Exception("Insufficient stock for product: {$product->name}. Available: {$product->current_stock}, Requested: {$item['quantity']}");
            }
        }
    }

    /**
     * Update product stock.
     */
    protected function updateProductStock(Product $product, int $quantity): void
    {
        $quantityBefore = $product->current_stock;
        $product->decrement('current_stock', $quantity);
        $quantityAfter = $product->current_stock;
        
        // Log stock movement
        StockMovement::create([
            'product_id' => $product->id,
            'type' => 'sale',
            'quantity' => -$quantity,
            'quantity_before' => $quantityBefore,
            'quantity_after' => $quantityAfter,
            'reference_type' => 'pos_sale',
            'reference_id' => null, // Will be updated if needed
            'created_by' => Auth::id(),
            'notes' => "POS Sale - Stock reduced"
        ]);
    }

    /**
     * Calculate item-level discount.
     */
    protected function calculateItemDiscount(Product $product, int $quantity, float $unitPrice): float
    {
        // For now, return 0. Can be enhanced to apply product-specific discounts
        return 0;
    }

    /**
     * Update shift statistics.
     */
    protected function updateShiftStatistics(int $cashierId, PosSale $sale): void
    {
        $shift = PosShift::where('cashier_id', $cashierId)
            ->where('status', 'active')
            ->first();

        if (!$shift) {
            return;
        }

        $shift->increment('total_sales', $sale->total_amount);
        $shift->increment('transaction_count');

        switch ($sale->payment_method) {
            case 'cash':
                $shift->increment('total_cash', $sale->total_amount);
                break;
            case 'card':
                $shift->increment('total_card', $sale->total_amount);
                break;
            case 'mixed':
                $paymentDetails = $sale->payment_details ?? [];
                $shift->increment('total_cash', $paymentDetails['cash'] ?? 0);
                $shift->increment('total_card', $paymentDetails['card'] ?? 0);
                $shift->increment('total_other', $paymentDetails['other'] ?? 0);
                break;
            default:
                $shift->increment('total_other', $sale->total_amount);
                break;
        }
    }
}