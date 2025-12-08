<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PosSaleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'pos_sale_id',
        'product_id',
        'product_name',
        'product_code',
        'quantity',
        'unit_price',
        'discount_amount',
        'tax_amount',
        'total_price'
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_price' => 'decimal:2'
    ];

    /**
     * Get the sale that owns this item.
     */
    public function sale(): BelongsTo
    {
        return $this->belongsTo(PosSale::class, 'pos_sale_id');
    }

    /**
     * Get the product for this sale item.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Calculate the line total.
     */
    public function calculateTotal(): float
    {
        $lineTotal = ($this->unit_price * $this->quantity) - $this->discount_amount + $this->tax_amount;
        return round($lineTotal, 2);
    }

    /**
     * Update the total price.
     */
    public function updateTotal(): void
    {
        $this->total_price = $this->calculateTotal();
        $this->save();
    }
}