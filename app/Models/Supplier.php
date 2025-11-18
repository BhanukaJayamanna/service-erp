<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $fillable = [
        'name',
        'contact_person',
        'email',
        'phone',
        'address',
        'tax_number',
        'credit_limit',
        'payment_terms',
        'status'
    ];

    protected $casts = [
        'credit_limit' => 'decimal:2',
    ];

    /**
     * Get the purchase orders for this supplier.
     */
    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    /**
     * Get the products for this supplier.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Scope active suppliers.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Get total outstanding orders.
     */
    public function getTotalOutstandingAttribute(): float
    {
        return $this->purchaseOrders()
                   ->whereIn('status', ['pending', 'ordered', 'partial_received'])
                   ->sum('total_amount');
    }
}
