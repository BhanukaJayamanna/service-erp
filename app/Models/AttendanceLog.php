<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'biometric_id',
        'punch_type',
        'timestamp',
        'success',
        'ip_address',
        'user_agent',
        'device_id',
        'notes',
    ];

    protected $casts = [
        'timestamp' => 'datetime',
        'success' => 'boolean',
    ];

    /**
     * Get the employee that owns the attendance log.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}