<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $employees = Employee::with(['user', 'category', 'attendances' => function($query) {
            $query->whereDate('clock_in', today());
        }])->paginate(15);

        // Calculate statistics
        $stats = [
            'total_employees' => Employee::count(),
            'active_employees' => Employee::where('status', 'active')->count(),
            'present_today' => Employee::whereHas('attendances', function($query) {
                $query->whereDate('clock_in', today())
                      ->whereNull('clock_out');
            })->count(),
            'on_leave' => Employee::where('status', 'on_leave')->count()
        ];

        return view('employees.index', compact('employees', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = EmployeeCategory::active()->get();
        $supervisors = Employee::where('status', 'active')
            ->whereIn('position', ['Manager', 'Supervisor', 'Team Lead'])
            ->orWhere('department', 'management')
            ->get();
        return view('employees.create', compact('categories', 'supervisors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|string|unique:employees',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|unique:employees,email',
            'address' => 'nullable|string',
            'position' => 'required|string|max:255',
            'department' => 'required|in:service,sales,administration,management',
            'category_id' => 'nullable|exists:employee_categories,id',
            'hire_date' => 'required|date',
            'employment_type' => 'nullable|in:full_time,part_time,contract,temporary',
            'shift' => 'nullable|in:morning,evening,night,rotating',
            'supervisor_id' => 'nullable|exists:employees,id',
            'basic_salary' => 'required|numeric|min:0',
            'hourly_rate' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive,on_leave,terminated',
            'normal_start_time' => 'required|date_format:H:i',
            'normal_end_time' => 'required|date_format:H:i|after:normal_start_time',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'probation_period' => 'nullable|integer|min:0',
            'aadhar_number' => 'nullable|string|max:14',
            'pan_number' => 'nullable|string|max:10',
            'bank_account' => 'nullable|string|max:255',
            'ifsc_code' => 'nullable|string|max:11',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'skills' => 'nullable|string',
            'biometric_id' => 'nullable|string|unique:employees',
            'access_level' => 'nullable|in:basic,standard,supervisor,admin',
            'can_login' => 'boolean',
            'can_handle_cash' => 'boolean',
            'notes' => 'nullable|string',
            'photo' => 'nullable|image|max:2048', // 2MB max
        ]);

        $employee = Employee::create($validated);

        // Handle photo upload if present
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('employee_photos', 'public');
            $employee->update(['photo' => $photoPath]);
        }

        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee): View
    {
        $employee->load(['user', 'attendances' => function($query) {
            $query->latest()->limit(30);
        }, 'payrolls' => function($query) {
            $query->latest()->limit(12);
        }]);

        return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee): View
    {
        $categories = EmployeeCategory::active()->get();
        return view('employees.edit', compact('employee', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|string|unique:employees,employee_id,' . $employee->id,
            'biometric_id' => 'nullable|string|unique:employees,biometric_id,' . $employee->id,
            'category_id' => 'nullable|exists:employee_categories,id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'date_of_birth' => 'required|date|before:today',
            'hire_date' => 'required|date',
            'position' => 'required|string|max:255',
            'department' => 'required|in:service,sales,administration,management',
            'basic_salary' => 'required|numeric|min:0',
            'hourly_rate' => 'nullable|numeric|min:0',
            'allowances' => 'nullable|array',
            'normal_start_time' => 'required|date_format:H:i',
            'normal_end_time' => 'required|date_format:H:i|after:normal_start_time',
            'status' => 'required|in:active,inactive,on_leave,terminated'
        ]);

        $employee->update($validated);

        // Update associated user if exists
        if ($employee->user) {
            $employee->user->update([
                'name' => $validated['first_name'] . ' ' . $validated['last_name'],
                'email' => $validated['email']
            ]);
        }

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee): RedirectResponse
    {
        // Check if employee has active attendances or payrolls
        $hasActiveRecords = $employee->attendances()->whereDate('clock_in', '>=', now()->subMonths(3))->exists() ||
                           $employee->payrolls()->where('period_end', '>=', now()->subMonths(3))->exists();

        if ($hasActiveRecords) {
            return redirect()->route('employees.index')
                           ->with('error', 'Cannot delete employee with recent attendance or payroll records. Consider marking as inactive instead.');
        }

        // Delete associated user account if exists
        if ($employee->user) {
            $employee->user->delete();
        }

        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }

    /**
     * Show payroll information for the employee.
     */
    public function payroll(Employee $employee): View
    {
        $employee->load(['payrolls' => function($query) {
            $query->latest();
        }]);

        // Calculate payroll summary
        $payrollSummary = [
            'total_earnings' => $employee->payrolls->sum('total_pay'),
            'current_month' => $employee->payrolls()
                ->whereMonth('pay_period_start', now()->month)
                ->whereYear('pay_period_start', now()->year)
                ->sum('total_pay'),
            'total_regular_hours' => $employee->payrolls->sum('regular_hours'),
            'total_overtime_hours' => $employee->payrolls->sum('overtime_hours'),
        ];

        return view('employees.payroll', compact('employee', 'payrollSummary'));
    }

    /**
     * Record attendance for the employee.
     */
    public function recordAttendance(Request $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validate([
            'attendance_date' => 'required|date',
            'clock_in' => 'nullable|date_format:H:i',
            'clock_out' => 'nullable|date_format:H:i',
            'break_start' => 'nullable|date_format:H:i',
            'break_end' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,absent,half_day,leave',
            'notes' => 'nullable|string|max:255'
        ]);

        // Check if attendance already exists for this date
        $existingAttendance = $employee->attendances()
            ->whereDate('attendance_date', $validated['attendance_date'])
            ->first();

        if ($existingAttendance) {
            return redirect()->back()
                ->with('error', 'Attendance already recorded for this date.');
        }

        // Calculate hours and late minutes if present
        $regularHours = 0;
        $overtimeHours = 0;
        $lateMinutes = 0;

        if ($validated['status'] === 'present' && $validated['clock_in'] && $validated['clock_out']) {
            $clockIn = \Carbon\Carbon::parse($validated['clock_in']);
            $clockOut = \Carbon\Carbon::parse($validated['clock_out']);

            $totalMinutes = $clockIn->diffInMinutes($clockOut);

            // Subtract break time if available
            if ($validated['break_start'] && $validated['break_end']) {
                $breakStart = \Carbon\Carbon::parse($validated['break_start']);
                $breakEnd = \Carbon\Carbon::parse($validated['break_end']);
                $breakMinutes = $breakStart->diffInMinutes($breakEnd);
                $totalMinutes -= $breakMinutes;
            }

            $totalHours = $totalMinutes / 60;
            $regularHours = min($totalHours, 8); // Assuming 8 hours is regular
            $overtimeHours = max(0, $totalHours - 8);

            // Calculate late minutes (assuming shift starts at employee's normal_start_time)
            if ($employee->normal_start_time) {
                $shiftStart = \Carbon\Carbon::parse($employee->normal_start_time);
                if ($clockIn->gt($shiftStart)) {
                    $lateMinutes = $shiftStart->diffInMinutes($clockIn);
                }
            }
        }

        $employee->attendances()->create([
            'attendance_date' => $validated['attendance_date'],
            'clock_in' => $validated['clock_in'],
            'clock_out' => $validated['clock_out'],
            'break_start' => $validated['break_start'],
            'break_end' => $validated['break_end'],
            'regular_hours' => $regularHours,
            'overtime_hours' => $overtimeHours,
            'late_minutes' => $lateMinutes,
            'status' => $validated['status'],
            'notes' => $validated['notes']
        ]);

        return redirect()->back()
            ->with('success', 'Attendance recorded successfully.');
    }

    /**
     * Generate payroll for the employee.
     */
    public function generatePayroll(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'pay_period_start' => 'required|date',
            'pay_period_end' => 'required|date|after:pay_period_start',
            'regular_hours' => 'required|numeric|min:0',
            'overtime_hours' => 'required|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:255'
        ]);

        $employee = Employee::findOrFail($validated['employee_id']);

        // Check if payroll already exists for this period
        $existingPayroll = $employee->payrolls()
            ->where('pay_period_start', $validated['pay_period_start'])
            ->where('pay_period_end', $validated['pay_period_end'])
            ->first();

        if ($existingPayroll) {
            return redirect()->back()
                ->with('error', 'Payroll already exists for this period.');
        }

        // Calculate pay amounts
        $regularPay = $validated['regular_hours'] * $employee->hourly_rate;
        $overtimePay = $validated['overtime_hours'] * ($employee->hourly_rate * 1.5); // 1.5x for overtime
        $bonus = $validated['bonus'] ?? 0;
        $deductions = $validated['deductions'] ?? 0;
        $totalPay = $regularPay + $overtimePay + $bonus - $deductions;

        $employee->payrolls()->create([
            'pay_period_start' => $validated['pay_period_start'],
            'pay_period_end' => $validated['pay_period_end'],
            'regular_hours' => $validated['regular_hours'],
            'overtime_hours' => $validated['overtime_hours'],
            'regular_pay' => $regularPay,
            'overtime_pay' => $overtimePay,
            'bonus' => $bonus,
            'deductions' => $deductions,
            'total_pay' => $totalPay,
            'status' => 'pending',
            'notes' => $validated['notes']
        ]);

        return redirect()->route('employees.payroll', $employee)
            ->with('success', 'Payroll generated successfully.');
    }
}
