<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SmsLog extends Model
{
    protected $fillable = [
        'phone_number',
        'message',
        'type',
        'status',
        'sms_gateway_id',
        'gateway_response',
        'sent_at',
        'delivered_at',
        'reference_type',
        'reference_id',
        'cost',
        'sent_by',
        'twilio_sid',
        'error_message'
    ];

    protected $casts = [
        'gateway_response' => 'array',
        'sent_at' => 'datetime',
        'delivered_at' => 'datetime',
        'cost' => 'decimal:4',
    ];

    /**
     * Get the user who sent this SMS.
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sent_by');
    }

    /**
     * Get the reference model (polymorphic).
     */
    public function reference()
    {
        if ($this->reference_type && $this->reference_id) {
            $modelClass = 'App\\Models\\' . str_replace('_', '', ucwords($this->reference_type, '_'));
            if (class_exists($modelClass)) {
                return $modelClass::find($this->reference_id);
            }
        }
        return null;
    }

    /**
     * Mark SMS as sent.
     */
    public function markAsSent(string $gatewayId = null, array $response = null): void
    {
        $this->update([
            'status' => 'sent',
            'sent_at' => now(),
            'sms_gateway_id' => $gatewayId,
            'gateway_response' => $response,
        ]);
    }

    /**
     * Mark SMS as delivered.
     */
    public function markAsDelivered(): void
    {
        $this->update([
            'status' => 'delivered',
            'delivered_at' => now(),
        ]);
    }
}
