<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class PosDiscount extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
        'type',
        'value',
        'minimum_amount',
        'maximum_discount',
        'is_active',
        'valid_from',
        'valid_until',
        'applicable_products',
        'applicable_categories',
        'requires_manager_approval'
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'minimum_amount' => 'decimal:2',
        'maximum_discount' => 'decimal:2',
        'is_active' => 'boolean',
        'valid_from' => 'date',
        'valid_until' => 'date',
        'applicable_products' => 'array',
        'applicable_categories' => 'array',
        'requires_manager_approval' => 'boolean'
    ];

    /**
     * Check if discount is currently valid.
     */
    public function isValid(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $now = Carbon::now();

        if ($this->valid_from && $now->lt($this->valid_from)) {
            return false;
        }

        if ($this->valid_until && $now->gt($this->valid_until)) {
            return false;
        }

        return true;
    }

    /**
     * Calculate discount amount for given total.
     */
    public function calculateDiscount(float $amount): float
    {
        if (!$this->isValid()) {
            return 0;
        }

        if ($this->minimum_amount && $amount < $this->minimum_amount) {
            return 0;
        }

        $discountAmount = $this->type === 'percentage' 
            ? ($amount * $this->value / 100) 
            : $this->value;

        if ($this->maximum_discount) {
            $discountAmount = min($discountAmount, $this->maximum_discount);
        }

        return round($discountAmount, 2);
    }

    /**
     * Check if discount applies to product.
     */
    public function appliesTo(Product $product): bool
    {
        if (!$this->isValid()) {
            return false;
        }

        // If no specific products or categories, applies to all
        if (empty($this->applicable_products) && empty($this->applicable_categories)) {
            return true;
        }

        // Check specific products
        if (!empty($this->applicable_products) && in_array($product->id, $this->applicable_products)) {
            return true;
        }

        // Check categories
        if (!empty($this->applicable_categories) && in_array($product->category, $this->applicable_categories)) {
            return true;
        }

        return false;
    }

    /**
     * Scope for active discounts.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for currently valid discounts.
     */
    public function scopeValid($query)
    {
        $now = Carbon::now();
        return $query->active()
            ->where(function ($q) use ($now) {
                $q->whereNull('valid_from')
                  ->orWhere('valid_from', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('valid_until')
                  ->orWhere('valid_until', '>=', $now);
            });
    }
}