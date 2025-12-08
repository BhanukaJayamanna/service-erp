<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BarcodeScan extends Model
{
    use HasFactory;
    protected $fillable = [
        'barcode_value',
        'scan_type',
        'scanned_item_id',
        'scanned_item_type',
        'user_id',
        'scan_context',
        'context_id',
        'scan_metadata',
        'scan_location',
        'is_valid',
        'validation_notes'
    ];

    protected $casts = [
        'scan_metadata' => 'array',
        'is_valid' => 'boolean'
    ];

    /**
     * Get the user who performed the scan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the scanned item (polymorphic relationship).
     */
    public function scannedItem(): MorphTo
    {
        return $this->morphTo('scanned_item', 'scanned_item_type', 'scanned_item_id');
    }

    /**
     * Create a barcode scan record.
     */
    public static function createScan(
        string $barcodeValue,
        string $scanType,
        User $user,
        ?Model $scannedItem = null,
        string $context = null,
        int $contextId = null,
        array $metadata = []
    ): self {
        return self::create([
            'barcode_value' => $barcodeValue,
            'scan_type' => $scanType,
            'scanned_item_id' => $scannedItem?->id,
            'scanned_item_type' => $scannedItem ? get_class($scannedItem) : null,
            'user_id' => $user->id,
            'scan_context' => $context,
            'context_id' => $contextId,
            'scan_metadata' => $metadata,
            'scan_location' => request()->ip() // Simple location tracking
        ]);
    }

    /**
     * Process barcode scan and find associated item.
     */
    public static function processScan(string $barcode, User $user, string $context = null): array
    {
        $result = [
            'success' => false,
            'item' => null,
            'type' => null,
            'message' => 'Barcode not found'
        ];

        // Try to find product by barcode
        $product = Product::where('barcode', $barcode)->first();
        if ($product) {
            $scan = self::createScan($barcode, 'product', $user, $product, $context);
            return [
                'success' => true,
                'item' => $product,
                'type' => 'product',
                'scan' => $scan,
                'message' => 'Product found successfully'
            ];
        }

        // Try to find by QR code
        $qrProduct = Product::where('qr_code', $barcode)->first();
        if ($qrProduct) {
            $scan = self::createScan($barcode, 'product', $user, $qrProduct, $context);
            return [
                'success' => true,
                'item' => $qrProduct,
                'type' => 'product',
                'scan' => $scan,
                'message' => 'Product found by QR code'
            ];
        }

        // Record failed scan
        self::createScan($barcode, 'unknown', $user, null, $context, null, ['error' => 'Item not found']);

        return $result;
    }

    /**
     * Get scan statistics for a user.
     */
    public static function getScanStats(User $user, int $days = 30): array
    {
        $scans = self::where('user_id', $user->id)
            ->where('created_at', '>=', now()->subDays($days))
            ->get();

        return [
            'total_scans' => $scans->count(),
            'successful_scans' => $scans->where('is_valid', true)->count(),
            'failed_scans' => $scans->where('is_valid', false)->count(),
            'scan_types' => $scans->groupBy('scan_type')->map->count(),
            'daily_average' => round($scans->count() / $days, 2)
        ];
    }

    /**
     * Validate barcode format.
     */
    public static function validateBarcodeFormat(string $barcode): bool
    {
        // Check common barcode formats
        $patterns = [
            '/^\d{12,13}$/',  // UPC/EAN
            '/^\d{8}$/',      // EAN-8
            '/^[A-Z0-9]{1,20}$/', // Code 39
            '/^[0-9A-Fa-f]{32}$/' // Custom hex format
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $barcode)) {
                return true;
            }
        }

        return false;
    }
}