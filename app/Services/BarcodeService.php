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
                'type' => 'purchase',
                'quantity' => $quantity,
                'quantity_before' => $oldStock,
                'quantity_after' => $product->current_stock,
                'unit_cost' => $unitCost,
                'reference_type' => $purchaseOrderId ? 'purchase_order' : 'manual_entry',
                'reference_id' => $purchaseOrderId,
                'notes' => 'Stock received via barcode scanning',
                'created_by' => Auth::id(),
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
                'type' => 'sale', // or 'issue' - using 'sale' for job card material usage
                'quantity' => -$quantity,
                'quantity_before' => $oldStock,
                'quantity_after' => $product->current_stock,
                'unit_cost' => $product->cost_price,
                'reference_type' => 'job_card',
                'reference_id' => $jobCardId,
                'notes' => 'Material issued via barcode scanning for Job Card #' . $jobCard->id,
                'created_by' => Auth::id(),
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
     * Get product by barcode for POS sale
     */
    public function getProductForPosSale(string $barcode): array
    {
        try {
            if (!$this->validateBarcode($barcode)) {
                return [
                    'success' => false,
                    'message' => 'Invalid barcode format'
                ];
            }

            $product = Product::where('barcode', $barcode)
                ->where('current_stock', '>', 0)
                ->first();

            if (!$product) {
                return [
                    'success' => false,
                    'message' => 'Product not found or out of stock'
                ];
            }

            return [
                'success' => true,
                'product' => $product,
                'available_stock' => $product->current_stock,
                'selling_price' => $product->selling_price
            ];

        } catch (\Exception $e) {
            Log::error("POS barcode lookup error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error looking up product'
            ];
        }
    }

    /**
     * Search products by barcode pattern for POS
     */
    public function searchProductsByBarcode(string $pattern, int $limit = 10): array
    {
        return Product::where('barcode', 'LIKE', "%{$pattern}%")
            ->where('current_stock', '>', 0)
            ->select(['id', 'name', 'code', 'barcode', 'selling_price', 'current_stock'])
            ->limit($limit)
            ->get()
            ->toArray();
    }

    /**
     * Process POS sale and update stock via barcode
     */
    public function processPosSale(array $items, int $saleId): array
    {
        $results = [];
        $totalProcessed = 0;
        
        try {
            DB::beginTransaction();

            foreach ($items as $item) {
                $product = Product::where('barcode', $item['barcode'])->first();
                
                if (!$product) {
                    $results[] = [
                        'barcode' => $item['barcode'],
                        'success' => false,
                        'message' => 'Product not found'
                    ];
                    continue;
                }

                if ($product->current_stock < $item['quantity']) {
                    $results[] = [
                        'barcode' => $item['barcode'],
                        'success' => false,
                        'message' => 'Insufficient stock'
                    ];
                    continue;
                }

                // Update stock
                $oldStock = $product->current_stock;
                $product->current_stock -= $item['quantity'];
                $product->save();

                // Create stock movement
                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'sale',
                    'quantity' => -$item['quantity'],
                    'quantity_before' => $oldStock,
                    'quantity_after' => $product->current_stock,
                    'reference_type' => 'pos_sale',
                    'reference_id' => $saleId,
                    'notes' => "POS Sale - Stock reduced via barcode {$item['barcode']}",
                    'created_by' => Auth::id(),
                ]);

                $results[] = [
                    'barcode' => $item['barcode'],
                    'success' => true,
                    'product' => $product->name,
                    'quantity_sold' => $item['quantity'],
                    'new_stock' => $product->current_stock
                ];

                $totalProcessed++;
            }

            DB::commit();

            return [
                'success' => true,
                'total_processed' => $totalProcessed,
                'results' => $results
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("POS barcode processing error: " . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Error processing sale: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Generate QR code for product
     */
    public function generateProductQrCode(Product $product): string
    {
        $productData = [
            'id' => $product->id,
            'name' => $product->name,
            'code' => $product->code,
            'price' => $product->selling_price,
            'barcode' => $product->barcode
        ];

        return base64_encode(json_encode($productData));
    }

    /**
     * Process QR code scan for POS
     */
    public function processQrCodeScan(string $qrData): array
    {
        try {
            $productData = json_decode(base64_decode($qrData), true);
            
            if (!$productData || !isset($productData['id'])) {
                return [
                    'success' => false,
                    'message' => 'Invalid QR code'
                ];
            }

            $product = Product::find($productData['id']);
            
            if (!$product || $product->current_stock <= 0) {
                return [
                    'success' => false,
                    'message' => 'Product not found or out of stock'
                ];
            }

            return [
                'success' => true,
                'product' => $product
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error processing QR code'
            ];
        }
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