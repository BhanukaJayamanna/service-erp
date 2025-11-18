<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceType extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'estimated_time',
        'category',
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
}
