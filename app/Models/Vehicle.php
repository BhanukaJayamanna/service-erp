<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory;
    protected $fillable = [
        'make',
        'model',
        'vehicle_type',
        'year',
        'license_plate',
        'vin',
        'color',
        'fuel_type',
        'transmission',
        'engine_capacity',
        'engine_number',
        'chassis_number',
        'current_mileage',
        'purchase_date',
        'insurance_company',
        'insurance_expiry',
        'notes',
        'status'
    ];

    /**
     * Get the customers who own this vehicle.
     */
    public function customers(): BelongsToMany
    {
        return $this->belongsToMany(Customer::class, 'customer_vehicles')
                    ->withPivot(['purchase_date', 'mileage', 'last_service_date', 'next_service_date', 'notes'])
                    ->withTimestamps();
    }

    /**
     * Get the job cards for this vehicle.
     */
    public function jobCards(): HasMany
    {
        return $this->hasMany(JobCard::class);
    }

    /**
     * Get compatible materials for this vehicle.
     */
    public function compatibleMaterials()
    {
        return VehicleMaterialCompatibility::getCompatibleMaterials($this);
    }

    /**
     * Get required materials for this vehicle.
     */
    public function requiredMaterials()
    {
        return VehicleMaterialCompatibility::getCompatibleMaterials($this, 'required');
    }

    /**
     * Get recommended materials for this vehicle.
     */
    public function recommendedMaterials()
    {
        return VehicleMaterialCompatibility::getCompatibleMaterials($this, 'recommended');
    }

    /**
     * Check if a specific product is compatible with this vehicle.
     */
    public function isProductCompatible(Product $product): bool
    {
        return VehicleMaterialCompatibility::isProductCompatible($product, $this);
    }

    /**
     * Get the vehicle's full description.
     */
    public function getFullDescriptionAttribute(): string
    {
        return "{$this->year} {$this->make} {$this->model} ({$this->license_plate})";
    }

    /**
     * Check if vehicle is due for service.
     */
    public function isDueForService(): bool
    {
        $customerVehicle = $this->customers()->first();
        if ($customerVehicle && $customerVehicle->pivot->next_service_date) {
            return $customerVehicle->pivot->next_service_date <= now();
        }
        return false;
    }

    /**
     * Get the service due soon status.
     */
    public function getServiceDueSoonAttribute(): bool
    {
        $customerVehicle = $this->customers()->first();
        if ($customerVehicle && $customerVehicle->pivot->next_service_date) {
            return $customerVehicle->pivot->next_service_date <= now()->addDays(30);
        }
        return false;
    }

    /**
     * Get the primary customer model for this vehicle.
     */
    public function getPrimaryCustomer()
    {
        return $this->customers()->first();
    }

    /**
     * Get the registration number (alias for license_plate).
     */
    public function getRegistrationNumberAttribute()
    {
        return $this->license_plate;
    }

    /**
     * Set the registration number (alias for license_plate).
     */
    public function setRegistrationNumberAttribute($value)
    {
        $this->attributes['license_plate'] = $value;
    }

    /**
     * Get the current mileage for this vehicle.
     */
    public function getCurrentMileageAttribute()
    {
        $customerVehicle = $this->customers()->first();
        return $customerVehicle ? $customerVehicle->pivot->mileage : null;
    }

    /**
     * Get the last service date for this vehicle.
     */
    public function getLastServiceDateAttribute()
    {
        $customerVehicle = $this->customers()->first();
        return $customerVehicle ? $customerVehicle->pivot->last_service_date : null;
    }
}
