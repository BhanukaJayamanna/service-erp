<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Attendance;
use App\Models\AttendanceLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class BiometricService
{
    /**
     * Process biometric attendance punch
     */
    public function processBiometricPunch(string $biometricId, string $punchType = 'auto'): array
    {
        try {
            // Find employee by biometric ID
            $employee = Employee::where('biometric_id', $biometricId)
                              ->where('status', 'active')
                              ->first();
            
            if (!$employee) {
                return [
                    'success' => false,
                    'message' => 'Employee not found or inactive',
                    'employee' => null,
                    'punch_type' => null
                ];
            }
            
            $now = now();
            $today = $now->format('Y-m-d');
            
            // Get today's attendance record
            $attendance = Attendance::where('employee_id', $employee->id)
                                   ->where('date', $today)
                                   ->first();
            
            // Determine punch type if auto
            if ($punchType === 'auto') {
                $punchType = $this->determinePunchType($employee->id, $today);
            }
            
            // Process based on punch type
            $result = match($punchType) {
                'check_in' => $this->processCheckIn($employee, $attendance, $now, $today),
                'check_out' => $this->processCheckOut($employee, $attendance, $now),
                'break_start' => $this->processBreakStart($employee, $attendance, $now),
                'break_end' => $this->processBreakEnd($employee, $attendance, $now),
                default => ['success' => false, 'message' => 'Invalid punch type']
            };
            
            // Log the biometric punch
            $this->logBiometricPunch($employee->id, $biometricId, $punchType, $result['success'], $now);
            
            return array_merge($result, [
                'employee' => $employee,
                'punch_type' => $punchType,
                'timestamp' => $now->format('Y-m-d H:i:s')
            ]);
            
        } catch (\Exception $e) {
            Log::error("Biometric punch processing error: " . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'System error during biometric processing',
                'employee' => null,
                'punch_type' => null
            ];
        }
    }
    
    /**
     * Process check-in
     */
    private function processCheckIn(Employee $employee, ?Attendance $attendance, Carbon $now, string $today): array
    {
        try {
            DB::beginTransaction();
            
            if ($attendance && $attendance->check_in_time) {
                DB::rollBack();
                return [
                    'success' => false,
                    'message' => 'Already checked in today at ' . $attendance->check_in_time->format('H:i')
                ];
            }
            
            // Calculate if late
            $shiftStartTime = Carbon::parse($today . ' ' . ($employee->shift_start_time ?? '09:00:00'));
            $gracePeriod = config('attendance.grace_period_minutes', 15);
            $isLate = $now->gt($shiftStartTime->addMinutes($gracePeriod));
            
            if ($attendance) {
                // Update existing record
                $attendance->update([
                    'check_in_time' => $now,
                    'status' => 'present',
                    'is_late' => $isLate,
                    'late_minutes' => $isLate ? $now->diffInMinutes($shiftStartTime) : 0,
                ]);
            } else {
                // Create new attendance record
                $attendance = Attendance::create([
                    'employee_id' => $employee->id,
                    'date' => $today,
                    'check_in_time' => $now,
                    'status' => 'present',
                    'is_late' => $isLate,
                    'late_minutes' => $isLate ? $now->diffInMinutes($shiftStartTime) : 0,
                    'shift_start_time' => $employee->shift_start_time,
                    'shift_end_time' => $employee->shift_end_time,
                ]);
            }
            
            DB::commit();
            
            return [
                'success' => true,
                'message' => $isLate ? 
                    'Checked in (Late by ' . $attendance->late_minutes . ' minutes)' : 
                    'Checked in successfully',
                'attendance' => $attendance,
                'is_late' => $isLate
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Error processing check-in: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Process check-out
     */
    private function processCheckOut(Employee $employee, ?Attendance $attendance, Carbon $now): array
    {
        try {
            DB::beginTransaction();
            
            if (!$attendance || !$attendance->check_in_time) {
                DB::rollBack();
                return [
                    'success' => false,
                    'message' => 'No check-in found for today'
                ];
            }
            
            if ($attendance->check_out_time) {
                DB::rollBack();
                return [
                    'success' => false,
                    'message' => 'Already checked out at ' . $attendance->check_out_time->format('H:i')
                ];
            }
            
            // Calculate working hours
            $totalMinutes = $attendance->check_in_time->diffInMinutes($now);
            $breakMinutes = $attendance->break_minutes ?? 0;
            $workingMinutes = $totalMinutes - $breakMinutes;
            $workingHours = round($workingMinutes / 60, 2);
            
            // Calculate if early departure
            $shiftEndTime = Carbon::parse($attendance->date . ' ' . ($employee->shift_end_time ?? '18:00:00'));
            $isEarlyDeparture = $now->lt($shiftEndTime);
            $earlyMinutes = $isEarlyDeparture ? $shiftEndTime->diffInMinutes($now) : 0;
            
            // Calculate overtime
            $standardHours = config('attendance.standard_working_hours', 8);
            $overtimeMinutes = max(0, $workingMinutes - ($standardHours * 60));
            
            $attendance->update([
                'check_out_time' => $now,
                'total_hours' => $workingHours,
                'working_minutes' => $workingMinutes,
                'is_early_departure' => $isEarlyDeparture,
                'early_departure_minutes' => $earlyMinutes,
                'overtime_minutes' => $overtimeMinutes,
            ]);
            
            DB::commit();
            
            return [
                'success' => true,
                'message' => 'Checked out successfully. Total working hours: ' . $workingHours,
                'attendance' => $attendance,
                'working_hours' => $workingHours,
                'overtime' => round($overtimeMinutes / 60, 2)
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Error processing check-out: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Process break start
     */
    private function processBreakStart(Employee $employee, ?Attendance $attendance, Carbon $now): array
    {
        if (!$attendance || !$attendance->check_in_time) {
            return [
                'success' => false,
                'message' => 'No check-in found for today'
            ];
        }
        
        if ($attendance->break_start_time && !$attendance->break_end_time) {
            return [
                'success' => false,
                'message' => 'Break already started at ' . $attendance->break_start_time->format('H:i')
            ];
        }
        
        $attendance->update([
            'break_start_time' => $now,
            'break_end_time' => null, // Reset break end time
        ]);
        
        return [
            'success' => true,
            'message' => 'Break started',
            'attendance' => $attendance
        ];
    }
    
    /**
     * Process break end
     */
    private function processBreakEnd(Employee $employee, ?Attendance $attendance, Carbon $now): array
    {
        if (!$attendance || !$attendance->break_start_time) {
            return [
                'success' => false,
                'message' => 'No break start time found'
            ];
        }
        
        if ($attendance->break_end_time) {
            return [
                'success' => false,
                'message' => 'Break already ended at ' . $attendance->break_end_time->format('H:i')
            ];
        }
        
        $breakMinutes = $attendance->break_start_time->diffInMinutes($now);
        $totalBreakMinutes = ($attendance->break_minutes ?? 0) + $breakMinutes;
        
        $attendance->update([
            'break_end_time' => $now,
            'break_minutes' => $totalBreakMinutes,
        ]);
        
        return [
            'success' => true,
            'message' => 'Break ended. Break duration: ' . $breakMinutes . ' minutes',
            'attendance' => $attendance,
            'break_duration' => $breakMinutes
        ];
    }
    
    /**
     * Determine punch type automatically
     */
    private function determinePunchType(int $employeeId, string $date): string
    {
        $attendance = Attendance::where('employee_id', $employeeId)
                                ->where('date', $date)
                                ->first();
        
        if (!$attendance || !$attendance->check_in_time) {
            return 'check_in';
        }
        
        if ($attendance->check_out_time) {
            return 'check_in'; // Next day check-in
        }
        
        if ($attendance->break_start_time && !$attendance->break_end_time) {
            return 'break_end';
        }
        
        // Check if it's break time
        $now = now();
        $breakStartTime = config('attendance.break_start_time', '12:00');
        $breakEndTime = config('attendance.break_end_time', '13:00');
        
        if ($now->format('H:i') >= $breakStartTime && $now->format('H:i') <= $breakEndTime) {
            if (!$attendance->break_start_time) {
                return 'break_start';
            }
        }
        
        return 'check_out';
    }
    
    /**
     * Log biometric punch for audit trail
     */
    private function logBiometricPunch(int $employeeId, string $biometricId, string $punchType, bool $success, Carbon $timestamp): void
    {
        try {
            AttendanceLog::create([
                'employee_id' => $employeeId,
                'biometric_id' => $biometricId,
                'punch_type' => $punchType,
                'timestamp' => $timestamp,
                'success' => $success,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Exception $e) {
            Log::error("Failed to log biometric punch: " . $e->getMessage());
        }
    }
    
    /**
     * Get employee attendance summary
     */
    public function getAttendanceSummary(int $employeeId, Carbon $startDate, Carbon $endDate): array
    {
        $attendances = Attendance::where('employee_id', $employeeId)
                                ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                                ->orderBy('date')
                                ->get();
        
        $totalDays = $attendances->count();
        $presentDays = $attendances->where('status', 'present')->count();
        $lateDays = $attendances->where('is_late', true)->count();
        $earlyDepartures = $attendances->where('is_early_departure', true)->count();
        $totalWorkingHours = $attendances->sum('total_hours');
        $totalOvertimeHours = round($attendances->sum('overtime_minutes') / 60, 2);
        $averageWorkingHours = $totalDays > 0 ? round($totalWorkingHours / $totalDays, 2) : 0;
        
        return [
            'period' => [
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
            ],
            'summary' => [
                'total_days' => $totalDays,
                'present_days' => $presentDays,
                'absent_days' => $totalDays - $presentDays,
                'late_days' => $lateDays,
                'early_departures' => $earlyDepartures,
                'attendance_percentage' => $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0,
            ],
            'working_hours' => [
                'total_hours' => $totalWorkingHours,
                'average_hours' => $averageWorkingHours,
                'overtime_hours' => $totalOvertimeHours,
            ],
            'attendances' => $attendances
        ];
    }
    
    /**
     * Sync with biometric device
     */
    public function syncBiometricDevice(string $deviceId): array
    {
        try {
            // This would integrate with actual biometric device API
            $cacheKey = "biometric_sync_{$deviceId}";
            
            if (Cache::has($cacheKey)) {
                return [
                    'success' => false,
                    'message' => 'Sync already in progress'
                ];
            }
            
            Cache::put($cacheKey, true, 300); // 5 minutes
            
            // Placeholder for actual device sync logic
            // This would call the biometric device API to:
            // 1. Download punch logs
            // 2. Upload employee data
            // 3. Sync time settings
            
            $result = [
                'success' => true,
                'message' => 'Biometric device synced successfully',
                'records_synced' => 0,
                'last_sync' => now()->format('Y-m-d H:i:s')
            ];
            
            Cache::forget($cacheKey);
            
            return $result;
            
        } catch (\Exception $e) {
            Log::error("Biometric device sync error: " . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Sync failed: ' . $e->getMessage()
            ];
        }
    }
}