<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PosSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_number',
        'customer_id',
        'cashier_id',
        'sale_date',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'total_amount',
        'paid_amount',
        'change_amount',
        'payment_method',
        'status',
        'notes',
        'payment_details',
        'is_refund',
        'original_sale_id'
    ];

    protected $casts = [
        'sale_date' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'change_amount' => 'decimal:2',
        'payment_details' => 'array',
        'is_refund' => 'boolean'
    ];

    /**
     * Get the customer that owns the sale.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the cashier that processed the sale.
     */
    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    /**
     * Get the sale items for this sale.
     */
    public function items(): HasMany
    {
        return $this->hasMany(PosSaleItem::class);
    }

    /**
     * Get the original sale if this is a refund.
     */
    public function originalSale(): BelongsTo
    {
        return $this->belongsTo(PosSale::class, 'original_sale_id');
    }

    /**
     * Get the refunds for this sale.
     */
    public function refunds(): HasMany
    {
        return $this->hasMany(PosSale::class, 'original_sale_id');
    }

    /**
     * Generate a unique sale number.
     */
    public static function generateSaleNumber(): string
    {
        $prefix = 'POS';
        $date = now()->format('Ymd');
        $lastSale = self::whereDate('created_at', now())
            ->orderBy('id', 'desc')
            ->first();
        
        $sequence = $lastSale ? (int) substr($lastSale->sale_number, -4) + 1 : 1;
        
        return sprintf('%s-%s-%04d', $prefix, $date, $sequence);
    }

    /**
     * Calculate totals and update the sale.
     */
    public function calculateTotals(): void
    {
        $subtotal = $this->items->sum('total_price');
        $taxAmount = $this->items->sum('tax_amount');
        $discountAmount = $this->items->sum('discount_amount');
        
        $this->update([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'discount_amount' => $discountAmount,
            'total_amount' => $subtotal + $taxAmount - $discountAmount
        ]);
    }

    /**
     * Check if sale can be refunded.
     */
    public function canBeRefunded(): bool
    {
        return $this->status === 'completed' && 
               !$this->is_refund && 
               $this->refunds()->count() === 0;
    }

    /**
     * Get the profit for this sale.
     */
    public function getProfit(): float
    {
        $profit = 0;
        foreach ($this->items as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                $costPrice = $product->cost_price * $item->quantity;
                $sellingPrice = $item->total_price;
                $profit += $sellingPrice - $costPrice;
            }
        }
        return $profit;
    }

    /**
     * Scope for today's sales.
     */
    public function scopeToday($query)
    {
        return $query->whereDate('sale_date', now()->toDateString());
    }

    /**
     * Scope for this week's sales.
     */
    public function scopeThisWeek($query)
    {
        return $query->whereBetween('sale_date', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ]);
    }

    /**
     * Scope for this month's sales.
     */
    public function scopeThisMonth($query)
    {
        return $query->whereMonth('sale_date', now()->month)
                    ->whereYear('sale_date', now()->year);
    }
}