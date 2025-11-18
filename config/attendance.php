<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Attendance System Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains all the configuration options for the biometric
    | attendance system in the service station management system.
    |
    */

    'enabled' => env('ATTENDANCE_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Working Hours Configuration
    |--------------------------------------------------------------------------
    |
    | Standard working hours and shift settings
    |
    */
    'working_hours' => [
        'standard_hours_per_day' => 8,
        'standard_days_per_week' => 6,
        'grace_period_minutes' => 15,
        'minimum_working_hours' => 4,
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Shift Timings
    |--------------------------------------------------------------------------
    |
    | Default shift start and end times
    |
    */
    'default_shifts' => [
        'morning' => [
            'start_time' => '09:00:00',
            'end_time' => '18:00:00',
            'break_start' => '12:00:00',
            'break_end' => '13:00:00',
        ],
        'evening' => [
            'start_time' => '14:00:00',
            'end_time' => '23:00:00',
            'break_start' => '18:00:00',
            'break_end' => '19:00:00',
        ],
        'night' => [
            'start_time' => '22:00:00',
            'end_time' => '07:00:00',
            'break_start' => '02:00:00',
            'break_end' => '03:00:00',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Break Time Configuration
    |--------------------------------------------------------------------------
    |
    | Settings for employee breaks
    |
    */
    'breaks' => [
        'default_break_duration' => 60, // minutes
        'maximum_break_duration' => 120, // minutes
        'multiple_breaks_allowed' => true,
        'break_start_time' => '12:00',
        'break_end_time' => '14:00',
    ],

    /*
    |--------------------------------------------------------------------------
    | Overtime Configuration
    |--------------------------------------------------------------------------
    |
    | Settings for overtime calculation
    |
    */
    'overtime' => [
        'enabled' => true,
        'threshold_minutes' => 480, // 8 hours
        'rate_multiplier' => 1.5,
        'maximum_overtime_per_day' => 240, // 4 hours
        'requires_approval' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Late Arrival Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for handling late arrivals
    |
    */
    'late_arrival' => [
        'grace_period_minutes' => 15,
        'maximum_late_minutes' => 120,
        'deduction_rate' => 0.5, // 50% deduction for late minutes
        'notification_threshold' => 3, // notify after 3 late arrivals
    ],

    /*
    |--------------------------------------------------------------------------
    | Early Departure Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for early departures
    |
    */
    'early_departure' => [
        'minimum_notice_minutes' => 30,
        'requires_approval' => true,
        'deduction_rate' => 1.0, // 100% deduction for early departure
    ],

    /*
    |--------------------------------------------------------------------------
    | Biometric Device Configuration
    |--------------------------------------------------------------------------
    |
    | Settings for biometric device integration
    |
    */
    'biometric_device' => [
        'enabled' => env('BIOMETRIC_DEVICE_ENABLED', false),
        'device_type' => env('BIOMETRIC_DEVICE_TYPE', 'fingerprint'), // fingerprint, face, iris
        'device_ip' => env('BIOMETRIC_DEVICE_IP'),
        'device_port' => env('BIOMETRIC_DEVICE_PORT', 4370),
        'sync_interval' => 300, // seconds
        'offline_mode' => true,
        'backup_enabled' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Validation Rules
    |--------------------------------------------------------------------------
    |
    | Business rules for attendance validation
    |
    */
    'validation' => [
        'prevent_duplicate_punch' => true,
        'duplicate_punch_threshold' => 60, // seconds
        'require_biometric_id' => true,
        'allow_manual_entry' => false,
        'admin_override_allowed' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Reporting Configuration
    |--------------------------------------------------------------------------
    |
    | Settings for attendance reports
    |
    */
    'reports' => [
        'default_period' => 'monthly',
        'include_summary' => true,
        'include_charts' => true,
        'export_formats' => ['pdf', 'excel', 'csv'],
        'auto_generate' => [
            'monthly' => true,
            'weekly' => false,
            'daily' => false,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Notifications Configuration
    |--------------------------------------------------------------------------
    |
    | Notification settings for attendance events
    |
    */
    'notifications' => [
        'late_arrival' => [
            'enabled' => true,
            'recipients' => ['hr_manager', 'supervisor'],
            'threshold_count' => 3, // notify after 3 late arrivals in a month
        ],
        
        'absent_without_leave' => [
            'enabled' => true,
            'recipients' => ['hr_manager', 'supervisor'],
            'notification_time' => '10:00', // notify at 10 AM if no check-in
        ],
        
        'overtime_alert' => [
            'enabled' => true,
            'recipients' => ['hr_manager', 'finance_manager'],
            'threshold_hours' => 2,
        ],
        
        'device_offline' => [
            'enabled' => true,
            'recipients' => ['it_admin', 'hr_manager'],
            'check_interval' => 300, // seconds
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Leave Integration
    |--------------------------------------------------------------------------
    |
    | Settings for leave management integration
    |
    */
    'leave_integration' => [
        'enabled' => true,
        'auto_mark_attendance' => true,
        'leave_types' => [
            'casual' => 'Casual Leave',
            'sick' => 'Sick Leave',
            'earned' => 'Earned Leave',
            'maternity' => 'Maternity Leave',
            'paternity' => 'Paternity Leave',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Holiday Configuration
    |--------------------------------------------------------------------------
    |
    | Settings for holiday management
    |
    */
    'holidays' => [
        'auto_exclude_from_attendance' => true,
        'include_weekly_offs' => true,
        'working_on_holidays' => [
            'allowed' => true,
            'rate_multiplier' => 2.0,
            'requires_approval' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Performance Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for system performance optimization
    |
    */
    'performance' => [
        'cache_employee_data' => true,
        'cache_duration' => 3600, // seconds
        'batch_processing' => true,
        'queue_reports' => true,
        'cleanup_old_logs' => true,
        'log_retention_days' => 90,
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Settings
    |--------------------------------------------------------------------------
    |
    | Security configuration for attendance system
    |
    */
    'security' => [
        'encrypt_biometric_data' => true,
        'log_all_activities' => true,
        'require_admin_approval' => [
            'manual_entry' => true,
            'bulk_import' => true,
            'data_modification' => true,
        ],
        'ip_whitelist' => [
            'enabled' => false,
            'allowed_ips' => [],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Integration Settings
    |--------------------------------------------------------------------------
    |
    | External system integrations
    |
    */
    'integrations' => [
        'payroll_system' => [
            'enabled' => env('PAYROLL_INTEGRATION_ENABLED', false),
            'endpoint' => env('PAYROLL_API_ENDPOINT'),
            'api_key' => env('PAYROLL_API_KEY'),
            'sync_frequency' => 'monthly',
        ],
        
        'hrms' => [
            'enabled' => env('HRMS_INTEGRATION_ENABLED', false),
            'endpoint' => env('HRMS_API_ENDPOINT'),
            'api_key' => env('HRMS_API_KEY'),
            'sync_frequency' => 'daily',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Mobile App Configuration
    |--------------------------------------------------------------------------
    |
    | Settings for mobile attendance app
    |
    */
    'mobile_app' => [
        'enabled' => true,
        'geo_fencing' => [
            'enabled' => false,
            'radius_meters' => 100,
            'office_coordinates' => [
                'latitude' => null,
                'longitude' => null,
            ],
        ],
        'face_recognition' => [
            'enabled' => false,
            'accuracy_threshold' => 0.8,
        ],
        'selfie_attendance' => [
            'enabled' => false,
            'require_location' => true,
        ],
    ],
];