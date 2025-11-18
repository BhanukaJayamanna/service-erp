<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\JobCard;
use App\Models\JobCardMaterial;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class BarcodeService
{
    /**
     * Process incoming stock via barcode scanning
     */
    public function processIncomingStock(string $barcode, int $quantity, float $unitCost, int $purchaseOrderId = null): array
    {
        try {
            DB::beginTransaction();
            
            // Find product by barcode
            $product = Product::where('barcode', $barcode)->first();
            
            if (!$product) {
                return [
                    'success' => false,
                    'message' => 'Product not found for barcode: ' . $barcode,
                    'product' => null
                ];
            }
            
            // Update product stock
            $oldStock = $product->current_stock;
            $product->current_stock += $quantity;
            
            // Update cost price if provided
            if ($unitCost > 0) {
                $product->cost_price = $unitCost;
            }
            
            $product->save();
            
            // Create stock movement record
            $stockMovement = StockMovement::create([
                'product_id' => $product->id,
                'type' => 'inward',
                'quantity' => $quantity,
                'unit_cost' => $unitCost,
                'total_cost' => $quantity * $unitCost,
                'reference_type' => $purchaseOrderId ? 'purchase_order' : 'manual_entry',
                'reference_id' => $purchaseOrderId,
                'old_stock' => $oldStock,
                'new_stock' => $product->current_stock,
                'notes' => 'Stock received via barcode scanning',
                'recorded_by' => Auth::id(),
                'recorded_at' => now(),
            ]);
            
            DB::commit();
            
            Log::info("Stock received via barcode: {$barcode}, Qty: {$quantity}, Product: {$product->name}");
            
            return [
                'success' => true,
                'message' => 'Stock updated successfully',
                'product' => $product,
                'stock_movement' => $stockMovement,
                'old_stock' => $oldStock,
                'new_stock' => $product->current_stock
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Barcode stock processing error: " . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Error processing stock: ' . $e->getMessage(),
                'product' => null
            ];
        }
    }
    
    /**
     * Issue material via barcode scanning for job cards
     */
    public function issueMaterial(int $jobCardId, string $barcode, int $quantity): array
    {
        try {
            DB::beginTransaction();
            
            // Find product by barcode
            $product = Product::where('barcode', $barcode)->first();
            
            if (!$product) {
                return [
                    'success' => false,
                    'message' => 'Product not found for barcode: ' . $barcode
                ];
            }
            
            // Check if sufficient stock available
            if ($product->current_stock < $quantity) {
                return [
                    'success' => false,
                    'message' => "Insufficient stock. Available: {$product->current_stock}, Required: {$quantity}"
                ];
            }
            
            // Find job card
            $jobCard = JobCard::find($jobCardId);
            if (!$jobCard) {
                return [
                    'success' => false,
                    'message' => 'Job card not found'
                ];
            }
            
            // Update product stock
            $oldStock = $product->current_stock;
            $product->current_stock -= $quantity;
            $product->save();
            
            // Create job card material entry
            $jobCardMaterial = JobCardMaterial::create([
                'job_card_id' => $jobCardId,
                'product_id' => $product->id,
                'quantity_used' => $quantity,
                'unit_cost' => $product->cost_price,
                'total_cost' => $quantity * $product->cost_price,
                'issued_at' => now(),
                'issued_by' => Auth::id(),
            ]);
            
            // Create stock movement record
            $stockMovement = StockMovement::create([
                'product_id' => $product->id,
                'type' => 'outward',
                'quantity' => $quantity,
                'unit_cost' => $product->cost_price,
                'total_cost' => $quantity * $product->cost_price,
                'reference_type' => 'job_card',
                'reference_id' => $jobCardId,
                'old_stock' => $oldStock,
                'new_stock' => $product->current_stock,
                'notes' => 'Material issued via barcode scanning for Job Card #' . $jobCard->id,
                'recorded_by' => Auth::id(),
                'recorded_at' => now(),
            ]);
            
            // Update job card total
            $jobCard->material_cost += $quantity * $product->cost_price;
            $jobCard->total_amount = $jobCard->service_cost + $jobCard->material_cost;
            $jobCard->save();
            
            DB::commit();
            
            Log::info("Material issued via barcode: {$barcode}, Qty: {$quantity}, Job Card: {$jobCardId}");
            
            return [
                'success' => true,
                'message' => 'Material issued successfully',
                'product' => $product,
                'job_card_material' => $jobCardMaterial,
                'stock_movement' => $stockMovement,
                'old_stock' => $oldStock,
                'new_stock' => $product->current_stock
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Barcode material issuance error: " . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Error issuing material: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Get product information by barcode
     */
    public function getProductByBarcode(string $barcode): ?Product
    {
        return Product::where('barcode', $barcode)->first();
    }
    
    /**
     * Validate barcode format
     */
    public function validateBarcode(string $barcode): bool
    {
        // Basic barcode validation (can be enhanced based on barcode standard)
        return !empty($barcode) && strlen($barcode) >= 6 && strlen($barcode) <= 50;
    }
    
    /**
     * Generate barcode for new products
     */
    public function generateBarcode(string $productCode = null): string
    {
        $prefix = $productCode ? strtoupper(substr($productCode, 0, 3)) : 'PRD';
        $timestamp = now()->format('ymd');
        $random = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        $barcode = $prefix . $timestamp . $random;
        
        // Ensure uniqueness
        while (Product::where('barcode', $barcode)->exists()) {
            $random = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            $barcode = $prefix . $timestamp . $random;
        }
        
        return $barcode;
    }
    
    /**
     * Bulk process barcodes from file upload
     */
    public function processBulkBarcodes(array $barcodeData): array
    {
        $results = [];
        $successCount = 0;
        $errorCount = 0;
        
        foreach ($barcodeData as $row) {
            try {
                $result = $this->processIncomingStock(
                    $row['barcode'],
                    $row['quantity'],
                    $row['unit_cost'] ?? 0,
                    $row['purchase_order_id'] ?? null
                );
                
                if ($result['success']) {
                    $successCount++;
                } else {
                    $errorCount++;
                }
                
                $results[] = $result;
                
            } catch (\Exception $e) {
                $errorCount++;
                $results[] = [
                    'success' => false,
                    'message' => 'Error processing barcode ' . $row['barcode'] . ': ' . $e->getMessage()
                ];
            }
        }
        
        return [
            'total_processed' => count($barcodeData),
            'successful' => $successCount,
            'errors' => $errorCount,
            'results' => $results
        ];
    }
}