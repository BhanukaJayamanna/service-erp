<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'code',
        'barcode',
        'qr_code',
        'description',
        'category',
        'unit',
        'cost_price',
        'selling_price',
        'current_stock',
        'minimum_stock',
        'maximum_stock',
        'location',
        'status',
        'supplier_id',
        'barcode_metadata'
    ];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'current_stock' => 'integer',
        'minimum_stock' => 'integer',
        'maximum_stock' => 'integer',
        'barcode_metadata' => 'array',
    ];

    /**
     * Get the supplier for this product.
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get the purchase order items for this product.
     */
    public function purchaseOrderItems(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    /**
     * Get the stock movements for this product.
     */
    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Get the job card materials for this product.
     */
    public function jobCardMaterials(): HasMany
    {
        return $this->hasMany(JobCardMaterial::class);
    }

    /**
     * Get the vehicle compatibility rules for this product.
     */
    public function vehicleCompatibilities(): HasMany
    {
        return $this->hasMany(VehicleMaterialCompatibility::class);
    }

    /**
     * Get active vehicle compatibility rules for this product.
     */
    public function activeVehicleCompatibilities(): HasMany
    {
        return $this->vehicleCompatibilities()->where('is_active', true);
    }

    /**
     * Check if this product is compatible with a specific vehicle.
     */
    public function isCompatibleWith(Vehicle $vehicle): bool
    {
        return VehicleMaterialCompatibility::isProductCompatible($this, $vehicle);
    }

    /**
     * Get recommended quantity for a specific vehicle.
     */
    public function getRecommendedQuantityFor(Vehicle $vehicle): ?array
    {
        return VehicleMaterialCompatibility::getRecommendedQuantity($this, $vehicle);
    }

    /**
     * Check if product is low in stock.
     */
    public function isLowStock(): bool
    {
        return $this->current_stock <= $this->minimum_stock;
    }

    /**
     * Check if product is out of stock.
     */
    public function isOutOfStock(): bool
    {
        return $this->current_stock <= 0;
    }

    /**
     * Calculate profit margin.
     */
    public function getProfitMarginAttribute(): float
    {
        if ($this->cost_price == 0) return 0;
        return (($this->selling_price - $this->cost_price) / $this->cost_price) * 100;
    }

    /**
     * Get the barcode scans for this product.
     */
    public function barcodeScans(): HasMany
    {
        return $this->hasMany(BarcodeScan::class, 'scanned_item_id')
                    ->where('scanned_item_type', self::class);
    }

    /**
     * Generate barcode for product if not exists.
     */
    public function generateBarcode(): string
    {
        if ($this->barcode) {
            return $this->barcode;
        }

        $barcode = 'SS' . str_pad($this->id, 8, '0', STR_PAD_LEFT);
        $this->update(['barcode' => $barcode]);
        
        return $barcode;
    }

    /**
     * Generate QR code data.
     */
    public function generateQRCode(): string
    {
        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'barcode' => $this->barcode,
            'price' => $this->selling_price,
            'stock' => $this->current_stock
        ];

        return base64_encode(json_encode($data));
    }

    /**
     * Find product by barcode or QR code.
     */
    public static function findByCode(string $code): ?self
    {
        return self::where('barcode', $code)
                  ->orWhere('qr_code', $code)
                  ->first();
    }

    /**
     * Update stock level.
     */
    public function updateStock(int $quantity, string $type, string $referenceType = null, int $referenceId = null, int $userId = null): void
    {
        $quantityBefore = $this->current_stock;
        
        if ($type === 'purchase' || $type === 'adjustment') {
            $this->current_stock += $quantity;
        } else {
            $this->current_stock -= $quantity;
        }
        
        $this->save();

        // Log stock movement
        StockMovement::create([
            'product_id' => $this->id,
            'type' => $type,
            'quantity' => $quantity,
            'quantity_before' => $quantityBefore,
            'quantity_after' => $this->current_stock,
            'unit_cost' => $this->cost_price,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'created_by' => $userId ?? Auth::id(),
        ]);
    }
}
