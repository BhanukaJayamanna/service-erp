<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = [
        'employee_id',
        'biometric_id',
        'user_id',
        'category_id',
        'first_name',
        'last_name',
        'date_of_birth',
        'gender',
        'phone',
        'email',
        'address',
        'position',
        'department',
        'hire_date',
        'employment_type',
        'shift',
        'supervisor_id',
        'basic_salary',
        'hourly_rate',
        'status',
        'normal_start_time',
        'normal_end_time',
        'commission_rate',
        'probation_period',
        'aadhar_number',
        'pan_number',
        'bank_account',
        'ifsc_code',
        'emergency_contact_name',
        'emergency_contact_phone',
        'skills',
        'access_level',
        'can_login',
        'can_handle_cash',
        'notes',
        'photo',
        'allowances'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'hire_date' => 'date',
        'basic_salary' => 'decimal:2',
        'hourly_rate' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'probation_period' => 'integer',
        'allowances' => 'array',
        'normal_start_time' => 'datetime:H:i',
        'normal_end_time' => 'datetime:H:i',
        'can_login' => 'boolean',
        'can_handle_cash' => 'boolean',
    ];

    /**
     * Get the user associated with this employee.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the category associated with this employee.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(EmployeeCategory::class, 'category_id');
    }

    /**
     * Get the attendance records for this employee.
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get the payroll records for this employee.
     */
    public function payrolls(): HasMany
    {
        return $this->hasMany(Payroll::class);
    }

    /**
     * Get the full name attribute.
     */
    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * Generate unique employee ID.
     */
    public static function generateEmployeeId(): string
    {
        $year = now()->format('Y');
        $lastEmployee = self::whereYear('created_at', $year)->latest('id')->first();
        $sequence = $lastEmployee ? (int) substr($lastEmployee->employee_id, -4) + 1 : 1;
        
        return 'EMP' . $year . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get the employee's full name.
     */
    public function getNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * Calculate monthly salary including overtime.
     */
    public function calculateMonthlySalary(string $period): float
    {
        $attendances = $this->attendances()
            ->whereYear('attendance_date', substr($period, 0, 4))
            ->whereMonth('attendance_date', substr($period, 5, 2))
            ->get();

        $totalRegularHours = $attendances->sum('regular_hours');
        $totalOvertimeHours = $attendances->sum('overtime_hours');

        $regularPay = ($this->basic_salary / 30) * $attendances->where('status', 'present')->count();
        $overtimePay = $this->hourly_rate * $totalOvertimeHours * 1.5; // 1.5x for overtime

        return $regularPay + $overtimePay;
    }
}
