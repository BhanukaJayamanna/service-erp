<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = [
        'employee_id',
        'attendance_date',
        'clock_in',
        'clock_out',
        'break_start',
        'break_end',
        'late_minutes',
        'regular_hours',
        'overtime_hours',
        'status',
        'leave_type',
        'notes'
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'clock_in' => 'datetime:H:i',
        'clock_out' => 'datetime:H:i',
        'break_start' => 'datetime:H:i',
        'break_end' => 'datetime:H:i',
        'regular_hours' => 'decimal:2',
        'overtime_hours' => 'decimal:2',
    ];

    /**
     * Get the employee for this attendance record.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Calculate total hours worked.
     */
    public function getTotalHoursAttribute(): float
    {
        return $this->regular_hours + $this->overtime_hours;
    }

    /**
     * Check if employee was late.
     */
    public function wasLate(): bool
    {
        return $this->late_minutes > 0;
    }
}
