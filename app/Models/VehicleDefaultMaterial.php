<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleDefaultMaterial extends Model
{
    protected $fillable = [
        'vehicle_id',
        'product_id',
        'default_quantity',
        'is_active'
    ];

    protected $casts = [
        'default_quantity' => 'decimal:2',
        'is_active' => 'boolean'
    ];

    /**
     * Get the vehicle that owns this default material.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Get the product for this default material.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Scope to get only active default materials.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
