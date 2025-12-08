@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Attendance Record Details
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                </svg>
                {{ $attendance->employee->first_name }} {{ $attendance->employee->last_name }} - {{ $attendance->date->format('M d, Y') }}
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('attendance.edit', $attendance) }}" class="inline-flex items-center rounded-lg px-4 py-2 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 shadow-sm">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
                Edit Record
            </a>
        </span>
        <span class="ml-3">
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
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Employee Information -->
    <div class="enterprise-card rounded-xl">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Employee Information</h3>
        </div>
        <div class="px-6 py-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Employee Name</label>
                    <p class="text-sm font-semibold text-gray-900">{{ $attendance->employee->first_name }} {{ $attendance->employee->last_name }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Employee ID</label>
                    <p class="text-sm font-semibold text-gray-900">{{ $attendance->employee->employee_id }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Department</label>
                    <p class="text-sm font-semibold text-gray-900">{{ $attendance->employee->department }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Position</label>
                    <p class="text-sm font-semibold text-gray-900">{{ $attendance->employee->position }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Details -->
    <div class="enterprise-card rounded-xl">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Attendance Details</h3>
        </div>
        <div class="px-6 py-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Date</label>
                    <p class="text-sm font-semibold text-gray-900">{{ $attendance->date->format('F d, Y') }}</p>
                    <p class="text-xs text-gray-500">{{ $attendance->date->format('l') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Check In</label>
                    <p class="text-sm font-semibold text-gray-900">{{ $attendance->check_in ? $attendance->check_in->format('h:i A') : 'Not checked in' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Check Out</label>
                    <p class="text-sm font-semibold text-gray-900">{{ $attendance->check_out ? $attendance->check_out->format('h:i A') : 'Not checked out' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Hours Worked</label>
                    <p class="text-sm font-semibold text-gray-900">{{ $attendance->hours_worked ?? 0 }} hours</p>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Status</label>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium\n                        @if($attendance->status === 'present') bg-green-100 text-green-800\n                        @elseif($attendance->status === 'absent') bg-red-100 text-red-800\n                        @elseif($attendance->status === 'late') bg-yellow-100 text-yellow-800\n                        @else bg-blue-100 text-blue-800 @endif\">\n                        {{ ucfirst(str_replace('_', ' ', $attendance->status)) }}\n                    </span>\n                </div>\n                <div>\n                    <label class=\"block text-sm font-medium text-gray-500 mb-1\">Overtime Hours</label>\n                    <p class=\"text-sm font-semibold text-gray-900\">{{ $attendance->overtime_hours ?? 0 }} hours</p>\n                </div>\n            </div>\n\n            @if($attendance->notes)\n            <div class=\"mt-6\">\n                <label class=\"block text-sm font-medium text-gray-500 mb-2\">Notes</label>\n                <div class=\"bg-gray-50 rounded-lg p-4\">\n                    <p class=\"text-sm text-gray-700\">{{ $attendance->notes }}</p>\n                </div>\n            </div>\n            @endif\n        </div>\n    </div>\n\n    <!-- Time Summary -->\n    <div class=\"enterprise-card rounded-xl\">\n        <div class=\"px-6 py-4 border-b border-gray-200\">\n            <h3 class=\"text-lg font-semibold text-gray-900\">Time Summary</h3>\n        </div>\n        <div class=\"px-6 py-6\">\n            <div class=\"grid grid-cols-1 md:grid-cols-3 gap-6\">\n                <div class=\"bg-blue-50 rounded-lg p-4\">\n                    <div class=\"flex items-center\">\n                        <div class=\"flex-shrink-0\">\n                            <svg class=\"h-6 w-6 text-blue-600\" fill=\"none\" viewBox=\"0 0 24 24\" stroke-width=\"1.5\" stroke=\"currentColor\">\n                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z\" />\n                            </svg>\n                        </div>\n                        <div class=\"ml-3\">\n                            <p class=\"text-sm font-medium text-blue-600\">Regular Hours</p>\n                            <p class=\"text-lg font-semibold text-blue-900\">{{ $attendance->hours_worked ?? 0 }}</p>\n                        </div>\n                    </div>\n                </div>\n                \n                <div class=\"bg-green-50 rounded-lg p-4\">\n                    <div class=\"flex items-center\">\n                        <div class=\"flex-shrink-0\">\n                            <svg class=\"h-6 w-6 text-green-600\" fill=\"none\" viewBox=\"0 0 24 24\" stroke-width=\"1.5\" stroke=\"currentColor\">\n                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z\" />\n                            </svg>\n                        </div>\n                        <div class=\"ml-3\">\n                            <p class=\"text-sm font-medium text-green-600\">Overtime Hours</p>\n                            <p class=\"text-lg font-semibold text-green-900\">{{ $attendance->overtime_hours ?? 0 }}</p>\n                        </div>\n                    </div>\n                </div>\n                \n                <div class=\"bg-purple-50 rounded-lg p-4\">\n                    <div class=\"flex items-center\">\n                        <div class=\"flex-shrink-0\">\n                            <svg class=\"h-6 w-6 text-purple-600\" fill=\"none\" viewBox=\"0 0 24 24\" stroke-width=\"1.5\" stroke=\"currentColor\">\n                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H15.75c.621 0 1.125.504 1.125 1.125v.375c0 .621-.504 1.125-1.125 1.125H3.375A1.125 1.125 0 012.25 5.25V4.5m0 0V3.375c0-.621.504-1.125 1.125-1.125h1.5c.621 0 1.125.504 1.125 1.125v1.125m-3.75 0h2.25m-.75 0V18c0 .621.504 1.125 1.125 1.125h2.25c.621 0 1.125-.504 1.125-1.125V4.5M9.75 18c0 .621.504 1.125 1.125 1.125H15c.621 0 1.125-.504 1.125-1.125V4.5m-6.75 14c0 .621.504 1.125 1.125 1.125h2.25c.621 0 1.125-.504 1.125-1.125V4.5m-6.75 14H3\" />\n                            </svg>\n                        </div>\n                        <div class=\"ml-3\">\n                            <p class=\"text-sm font-medium text-purple-600\">Total Hours</p>\n                            <p class=\"text-lg font-semibold text-purple-900\">{{ ($attendance->hours_worked ?? 0) + ($attendance->overtime_hours ?? 0) }}</p>\n                        </div>\n                    </div>\n                </div>\n            </div>\n        </div>\n    </div>\n</div>\n@endsection