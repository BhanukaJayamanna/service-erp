@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Edit Attendance Record
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
                Modify attendance record for {{ $attendance->employee->first_name }} {{ $attendance->employee->last_name }}
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('attendance.index') }}" class="inline-flex items-center rounded-lg px-4 py-2 text-sm font-semibold text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 shadow-sm">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Back to Attendance
            </a>
        </span>
    </div>
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="enterprise-card rounded-xl">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Edit Attendance Record</h3>
            <p class="mt-1 text-sm text-gray-600">Update attendance information for {{ $attendance->employee->first_name }} {{ $attendance->employee->last_name }}</p>
        </div>
        <div class="px-6 py-6">
            <form method="POST" action="{{ route('attendance.update', $attendance) }}" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Employee (Read Only) -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Employee</label>
                        <div class="enterprise-input bg-gray-50">
                            {{ $attendance->employee->first_name }} {{ $attendance->employee->last_name }} - {{ $attendance->employee->employee_id }}
                        </div>
                    </div>

                    <!-- Date -->
                    <div>
                        <label for="date" class="block text-sm font-semibold text-gray-700 mb-2">Date</label>
                        <input type="date" id="date" name="date" value="{{ old('date', $attendance->date->format('Y-m-d')) }}" class="enterprise-input" placeholder="yyyy/mm/dd" required>
                        @error('date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Check In Time -->
                    <div>
                        <label for="check_in" class="block text-sm font-semibold text-gray-700 mb-2">Check In Time</label>
                        <input type="time" id="check_in" name="check_in" value="{{ old('check_in', $attendance->check_in?->format('H:i')) }}" class="enterprise-input" required>
                        @error('check_in')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Check Out Time -->
                    <div>
                        <label for="check_out" class="block text-sm font-semibold text-gray-700 mb-2">Check Out Time</label>
                        <input type="time" id="check_out" name="check_out" value="{{ old('check_out', $attendance->check_out?->format('H:i')) }}" class="enterprise-input">
                        @error('check_out')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                        <select id="status" name="status" class="enterprise-select" required>
                            <option value="present" {{ old('status', $attendance->status) === 'present' ? 'selected' : '' }}>Present</option>
                            <option value="absent" {{ old('status', $attendance->status) === 'absent' ? 'selected' : '' }}>Absent</option>
                            <option value="late" {{ old('status', $attendance->status) === 'late' ? 'selected' : '' }}>Late</option>
                            <option value="half_day" {{ old('status', $attendance->status) === 'half_day' ? 'selected' : '' }}>Half Day</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Hours Worked (Read Only) -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Hours Worked</label>
                        <div class="enterprise-input bg-gray-50">
                            {{ $attendance->hours_worked ?? 0 }} hours
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">Notes</label>
                    <textarea id="notes" name="notes" rows="3" class="enterprise-input" placeholder="Any additional notes...">{{ old('notes', $attendance->notes) }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Buttons -->
                <div class="flex justify-end space-x-3 pt-6">
                    <a href="{{ route('attendance.index') }}" class="enterprise-btn-secondary">
                        Cancel
                    </a>
                    <button type="submit" class="enterprise-btn-primary">
                        <svg class="-ml-0.5 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        Update Attendance
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection