<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceType extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'price',
        'estimated_time',
        'category',
        'vehicle_type',
        'is_default',
        'sort_order',
        'requires_materials',
        'status'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'requires_materials' => 'boolean',
    ];

    /**
     * Get the job card items for this service type.
     */
    public function jobCardItems(): HasMany
    {
        return $this->hasMany(JobCardItem::class);
    }

    /**
     * Scope active service types.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Get formatted time duration.
     */
    public function getFormattedTimeAttribute(): string
    {
        if (!$this->estimated_time) return 'N/A';
        
        $hours = floor($this->estimated_time / 60);
        $minutes = $this->estimated_time % 60;
        
        if ($hours > 0) {
            return $hours . 'h ' . ($minutes > 0 ? $minutes . 'm' : '');
        }
        
        return $minutes . 'm';
    }

    /**
     * Scope to filter by vehicle type.
     */
    public function scopeForVehicleType($query, string $vehicleType)
    {
        return $query->where(function ($q) use ($vehicleType) {
            $q->where('vehicle_type', $vehicleType)
              ->orWhere('vehicle_type', 'all');
        });
    }

    /**
     * Scope to get default tasks.
     */
    public function scopeDefaultTasks($query)
    {
        return $query->where('is_default', true);
    }

    /**
     * Get tasks for a specific vehicle type.
     */
    public static function getTasksForVehicleType(string $vehicleType): \Illuminate\Database\Eloquent\Collection
    {
        return static::active()
            ->forVehicleType($vehicleType)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get default tasks for a vehicle type.
     */
    public static function getDefaultTasksForVehicle(string $vehicleType): \Illuminate\Database\Eloquent\Collection
    {
        return static::active()
            ->forVehicleType($vehicleType)
            ->defaultTasks()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }
}
