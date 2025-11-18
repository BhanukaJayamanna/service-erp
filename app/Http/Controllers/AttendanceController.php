<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class AttendanceController extends Controller
{
    /**
     * Display a listing of attendance records.
     */
    public function index(Request $request): View
    {
        $query = Attendance::with(['employee']);

        // Apply filters
        if ($request->filled('date_from')) {
            $query->whereDate('attendance_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('attendance_date', '<=', $request->date_to);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $attendanceRecords = $query->latest('attendance_date')->paginate(20);

        // Get employees for filter dropdown
        $employees = Employee::where('status', 'active')->orderBy('first_name')->get();

        // Calculate statistics for today
        $today = now()->format('Y-m-d');
        $totalEmployees = Employee::where('status', 'active')->count();
        $presentToday = Attendance::whereDate('attendance_date', $today)
            ->where('status', 'present')
            ->count();
        $lateToday = Attendance::whereDate('attendance_date', $today)
            ->where('status', 'present')
            ->where('late_minutes', '>', 0)
            ->count();
        $absentToday = $totalEmployees - $presentToday;

        return view('attendance.index', compact(
            'attendanceRecords',
            'employees',
            'totalEmployees',
            'presentToday',
            'lateToday',
            'absentToday'
        ));
    }

    /**
     * Store a newly created attendance record.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'attendance_date' => 'required|date',
            'clock_in' => 'nullable|date_format:H:i',
            'clock_out' => 'nullable|date_format:H:i|after:clock_in',
            'break_start' => 'nullable|date_format:H:i',
            'break_end' => 'nullable|date_format:H:i|after:break_start',
            'status' => 'required|in:present,absent,half_day,leave',
            'leave_type' => 'nullable|string|required_if:status,leave',
            'notes' => 'nullable|string|max:500'
        ]);

        // Check if attendance already exists for this employee and date
        $existing = Attendance::where('employee_id', $validated['employee_id'])
            ->whereDate('attendance_date', $validated['attendance_date'])
            ->first();

        if ($existing) {
            return redirect()->back()
                ->with('error', 'Attendance record already exists for this employee on this date.');
        }

        $employee = Employee::findOrFail($validated['employee_id']);

        // Calculate hours and late minutes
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

            // Calculate late minutes
            if ($employee->normal_start_time) {
                $shiftStart = \Carbon\Carbon::parse($employee->normal_start_time);
                if ($clockIn->gt($shiftStart)) {
                    $lateMinutes = $shiftStart->diffInMinutes($clockIn);
                }
            }
        } elseif ($validated['status'] === 'half_day') {
            $regularHours = 4; // Half day is 4 hours
        }

        Attendance::create([
            'employee_id' => $validated['employee_id'],
            'attendance_date' => $validated['attendance_date'],
            'clock_in' => $validated['clock_in'],
            'clock_out' => $validated['clock_out'],
            'break_start' => $validated['break_start'],
            'break_end' => $validated['break_end'],
            'regular_hours' => $regularHours,
            'overtime_hours' => $overtimeHours,
            'late_minutes' => $lateMinutes,
            'status' => $validated['status'],
            'leave_type' => $validated['leave_type'],
            'notes' => $validated['notes']
        ]);

        return redirect()->back()
            ->with('success', 'Attendance recorded successfully.');
    }

    /**
     * Update the specified attendance record.
     */
    public function update(Request $request, Attendance $attendance): RedirectResponse
    {
        $validated = $request->validate([
            'attendance_date' => 'required|date',
            'clock_in' => 'nullable|date_format:H:i',
            'clock_out' => 'nullable|date_format:H:i|after:clock_in',
            'break_start' => 'nullable|date_format:H:i',
            'break_end' => 'nullable|date_format:H:i|after:break_start',
            'status' => 'required|in:present,absent,half_day,leave',
            'leave_type' => 'nullable|string|required_if:status,leave',
            'notes' => 'nullable|string|max:500'
        ]);

        // Recalculate hours and late minutes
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
            $regularHours = min($totalHours, 8);
            $overtimeHours = max(0, $totalHours - 8);

            // Calculate late minutes
            if ($attendance->employee->normal_start_time) {
                $shiftStart = \Carbon\Carbon::parse($attendance->employee->normal_start_time);
                if ($clockIn->gt($shiftStart)) {
                    $lateMinutes = $shiftStart->diffInMinutes($clockIn);
                }
            }
        } elseif ($validated['status'] === 'half_day') {
            $regularHours = 4;
        }

        $attendance->update([
            'attendance_date' => $validated['attendance_date'],
            'clock_in' => $validated['clock_in'],
            'clock_out' => $validated['clock_out'],
            'break_start' => $validated['break_start'],
            'break_end' => $validated['break_end'],
            'regular_hours' => $regularHours,
            'overtime_hours' => $overtimeHours,
            'late_minutes' => $lateMinutes,
            'status' => $validated['status'],
            'leave_type' => $validated['leave_type'],
            'notes' => $validated['notes']
        ]);

        return redirect()->back()
            ->with('success', 'Attendance updated successfully.');
    }

    /**
     * Store bulk attendance records.
     */
    public function bulkCreate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'employees' => 'required|array',
            'employees.*.employee_id' => 'required|exists:employees,id',
            'employees.*.status' => 'required|in:present,absent,half_day,leave',
            'employees.*.clock_in' => 'nullable|date_format:H:i',
            'employees.*.clock_out' => 'nullable|date_format:H:i',
            'employees.*.break_start' => 'nullable|date_format:H:i',
            'employees.*.break_end' => 'nullable|date_format:H:i',
        ]);

        $created = 0;
        $skipped = 0;

        foreach ($validated['employees'] as $employeeData) {
            // Skip if attendance already exists
            $existing = Attendance::where('employee_id', $employeeData['employee_id'])
                ->whereDate('attendance_date', $validated['date'])
                ->first();

            if ($existing) {
                $skipped++;
                continue;
            }

            // Skip if status is absent and no clock times are provided
            if ($employeeData['status'] === 'absent' && !$employeeData['clock_in']) {
                Attendance::create([
                    'employee_id' => $employeeData['employee_id'],
                    'attendance_date' => $validated['date'],
                    'status' => 'absent',
                    'regular_hours' => 0,
                    'overtime_hours' => 0,
                    'late_minutes' => 0
                ]);
                $created++;
                continue;
            }

            // Calculate hours for present employees
            $regularHours = 0;
            $overtimeHours = 0;
            $lateMinutes = 0;

            if ($employeeData['status'] === 'present' && $employeeData['clock_in'] && $employeeData['clock_out']) {
                $clockIn = \Carbon\Carbon::parse($employeeData['clock_in']);
                $clockOut = \Carbon\Carbon::parse($employeeData['clock_out']);

                $totalMinutes = $clockIn->diffInMinutes($clockOut);

                // Subtract break time if available
                if ($employeeData['break_start'] && $employeeData['break_end']) {
                    $breakStart = \Carbon\Carbon::parse($employeeData['break_start']);
                    $breakEnd = \Carbon\Carbon::parse($employeeData['break_end']);
                    $breakMinutes = $breakStart->diffInMinutes($breakEnd);
                    $totalMinutes -= $breakMinutes;
                }

                $totalHours = $totalMinutes / 60;
                $regularHours = min($totalHours, 8);
                $overtimeHours = max(0, $totalHours - 8);

                // Calculate late minutes
                $employee = Employee::find($employeeData['employee_id']);
                if ($employee && $employee->normal_start_time) {
                    $shiftStart = \Carbon\Carbon::parse($employee->normal_start_time);
                    if ($clockIn->gt($shiftStart)) {
                        $lateMinutes = $shiftStart->diffInMinutes($clockIn);
                    }
                }
            } elseif ($employeeData['status'] === 'half_day') {
                $regularHours = 4;
            }

            Attendance::create([
                'employee_id' => $employeeData['employee_id'],
                'attendance_date' => $validated['date'],
                'clock_in' => $employeeData['clock_in'],
                'clock_out' => $employeeData['clock_out'],
                'break_start' => $employeeData['break_start'],
                'break_end' => $employeeData['break_end'],
                'regular_hours' => $regularHours,
                'overtime_hours' => $overtimeHours,
                'late_minutes' => $lateMinutes,
                'status' => $employeeData['status']
            ]);

            $created++;
        }

        $message = "Bulk attendance processed: {$created} records created";
        if ($skipped > 0) {
            $message .= ", {$skipped} records skipped (already exist)";
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Get attendance data for API/AJAX requests.
     */
    public function show(Attendance $attendance): JsonResponse
    {
        $attendance->load('employee');
        return response()->json($attendance);
    }

    /**
     * Remove the specified attendance record.
     */
    public function destroy(Attendance $attendance): RedirectResponse
    {
        $attendance->delete();

        return redirect()->back()
            ->with('success', 'Attendance record deleted successfully.');
    }
}
