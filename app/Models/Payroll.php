<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payroll extends Model
{
    protected $fillable = [
        'employee_id',
        'payroll_period',
        'pay_date',
        'basic_salary',
        'overtime_pay',
        'allowances',
        'gross_salary',
        'deductions',
        'net_salary',
        'days_worked',
        'overtime_hours',
        'status',
        'notes'
    ];

    protected $casts = [
        'pay_date' => 'date',
        'basic_salary' => 'decimal:2',
        'overtime_pay' => 'decimal:2',
        'allowances' => 'array',
        'gross_salary' => 'decimal:2',
        'deductions' => 'array',
        'net_salary' => 'decimal:2',
        'days_worked' => 'decimal:2',
        'overtime_hours' => 'decimal:2',
    ];

    /**
     * Get the employee for this payroll.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get total allowances amount.
     */
    public function getTotalAllowancesAttribute(): float
    {
        return $this->allowances ? array_sum($this->allowances) : 0;
    }

    /**
     * Get total deductions amount.
     */
    public function getTotalDeductionsAttribute(): float
    {
        return $this->deductions ? array_sum($this->deductions) : 0;
    }
}
