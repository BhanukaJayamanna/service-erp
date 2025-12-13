<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductCategory extends Model
{
    protected $fillable = [
        'name',
        'code',
        'description',
        'color',
        'icon',
        'default_markup_percentage',
        'sort_order',
        'is_active',
        'settings'
    ];

    protected $casts = [
        'default_markup_percentage' => 'decimal:2',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
        'settings' => 'array'
    ];

    /**
     * Get the products for this category.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    /**
     * Get products count for this category
     */
    public function getProductsCountAttribute(): int
    {
        return $this->products()->count();
    }

    /**
     * Get total inventory value for this category
     */
    public function getTotalValueAttribute(): float
    {
        return $this->products()->selectRaw('SUM(current_stock * cost_price)')->value('SUM(current_stock * cost_price)') ?? 0;
    }

    /**
     * Scope to get active categories
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get ordered categories
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Generate unique code if not provided
     */
    public static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (!$category->code) {
                $category->code = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $category->name), 0, 3)) . 
                                 str_pad(static::count() + 1, 3, '0', STR_PAD_LEFT);
            }
        });
    }
}
