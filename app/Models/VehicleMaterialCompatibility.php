<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class VehicleMaterialCompatibility extends Model
{
    protected $table = 'vehicle_material_compatibility';

    protected $fillable = [
        'vehicle_make',
        'vehicle_model',
        'vehicle_year_from',
        'vehicle_year_to',
        'engine_type',
        'engine_capacity',
        'transmission',
        'product_id',
        'compatibility_type',
        'quantity_min',
        'quantity_max',
        'specification',
        'notes',
        'is_active',
        'created_by'
    ];

    protected $casts = [
        'quantity_min' => 'decimal:2',
        'quantity_max' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Get the product that this compatibility rule applies to.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the user who created this compatibility rule.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scope to get only active compatibility rules.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter by vehicle specifications.
     */
    public function scopeForVehicle(Builder $query, Vehicle $vehicle): Builder
    {
        return $query->where(function ($q) use ($vehicle) {
            // Match vehicle make
            $q->where('vehicle_make', $vehicle->make);
            
            // Match vehicle model if specified, or include wildcards
            $q->where(function ($modelQuery) use ($vehicle) {
                $modelQuery->whereNull('vehicle_model')
                          ->orWhere('vehicle_model', $vehicle->model)
                          ->orWhere('vehicle_model', '*'); // Wildcard for all models
            });
            
            // Match year range
            $q->where(function ($yearQuery) use ($vehicle) {
                $yearQuery->where(function ($range) use ($vehicle) {
                    $range->where(function ($fromTo) use ($vehicle) {
                        $fromTo->whereNull('vehicle_year_from')
                               ->orWhere('vehicle_year_from', '<=', $vehicle->year);
                    })->where(function ($toFrom) use ($vehicle) {
                        $toFrom->whereNull('vehicle_year_to')
                               ->orWhere('vehicle_year_to', '>=', $vehicle->year);
                    });
                });
            });
            
            // Match engine type if available
            if ($vehicle->fuel_type) {
                $q->where(function ($engineQuery) use ($vehicle) {
                    $engineQuery->whereNull('engine_type')
                               ->orWhere('engine_type', $vehicle->fuel_type);
                });
            }
            
            // Match engine capacity if available
            if ($vehicle->engine_capacity) {
                $q->where(function ($capacityQuery) use ($vehicle) {
                    $capacityQuery->whereNull('engine_capacity')
                                 ->orWhere('engine_capacity', $vehicle->engine_capacity);
                });
            }
            
            // Match transmission if available
            if ($vehicle->transmission) {
                $q->where(function ($transQuery) use ($vehicle) {
                    $transQuery->whereNull('transmission')
                              ->orWhere('transmission', $vehicle->transmission);
                });
            }
        });
    }

    /**
     * Scope to filter by compatibility type.
     */
    public function scopeByCompatibilityType(Builder $query, string $type): Builder
    {
        return $query->where('compatibility_type', $type);
    }

    /**
     * Get compatible materials for a specific vehicle.
     */
    public static function getCompatibleMaterials(Vehicle $vehicle, string $compatibilityType = null): \Illuminate\Database\Eloquent\Collection
    {
        $query = static::active()
            ->forVehicle($vehicle)
            ->with(['product']);

        if ($compatibilityType) {
            $query->byCompatibilityType($compatibilityType);
        } else {
            // Exclude incompatible materials by default
            $query->where('compatibility_type', '!=', 'incompatible');
        }

        return $query->get();
    }

    /**
     * Check if a specific product is compatible with a vehicle.
     */
    public static function isProductCompatible(Product $product, Vehicle $vehicle): bool
    {
        return static::active()
            ->forVehicle($vehicle)
            ->where('product_id', $product->id)
            ->where('compatibility_type', '!=', 'incompatible')
            ->exists();
    }

    /**
     * Get recommended quantity for a product and vehicle combination.
     */
    public static function getRecommendedQuantity(Product $product, Vehicle $vehicle): ?array
    {
        $compatibility = static::active()
            ->forVehicle($vehicle)
            ->where('product_id', $product->id)
            ->first();

        if ($compatibility) {
            return [
                'min' => $compatibility->quantity_min,
                'max' => $compatibility->quantity_max,
                'specification' => $compatibility->specification,
                'type' => $compatibility->compatibility_type
            ];
        }

        return null;
    }

    /**
     * Get the display name for the vehicle compatibility rule.
     */
    public function getDisplayNameAttribute(): string
    {
        $parts = [$this->vehicle_make];
        
        if ($this->vehicle_model && $this->vehicle_model !== '*') {
            $parts[] = $this->vehicle_model;
        }
        
        if ($this->vehicle_year_from || $this->vehicle_year_to) {
            $yearRange = '';
            if ($this->vehicle_year_from && $this->vehicle_year_to) {
                if ($this->vehicle_year_from === $this->vehicle_year_to) {
                    $yearRange = $this->vehicle_year_from;
                } else {
                    $yearRange = $this->vehicle_year_from . '-' . $this->vehicle_year_to;
                }
            } elseif ($this->vehicle_year_from) {
                $yearRange = $this->vehicle_year_from . '+';
            } elseif ($this->vehicle_year_to) {
                $yearRange = 'up to ' . $this->vehicle_year_to;
            }
            $parts[] = "({$yearRange})";
        }
        
        if ($this->engine_capacity) {
            $parts[] = $this->engine_capacity;
        }
        
        if ($this->engine_type) {
            $parts[] = ucfirst($this->engine_type);
        }

        return implode(' ', $parts);
    }
}
