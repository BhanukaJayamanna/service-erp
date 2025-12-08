<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobCardItem extends Model
{
    protected $fillable = [
        'job_card_id',
        'service_type_id',
        'description',
        'quantity',
        'unit_price',
        'total_price',
        'estimated_time',
        'notes'
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    /**
     * Get the job card that owns this item.
     */
    public function jobCard(): BelongsTo
    {
        return $this->belongsTo(JobCard::class);
    }

    /**
     * Get the service type for this item.
     */
    public function serviceType(): BelongsTo
    {
        return $this->belongsTo(ServiceType::class);
    }

    /**
     * Calculate total price when saving.
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($jobCardItem) {
            $jobCardItem->total_price = $jobCardItem->quantity * $jobCardItem->unit_price;
        });
    }
}
