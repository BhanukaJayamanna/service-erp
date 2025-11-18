<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Barcode Scanner Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains all the configuration options for barcode scanning
    | functionality in the service station management system.
    |
    */

    'enabled' => env('BARCODE_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Barcode Format Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for barcode generation and validation
    |
    */
    'format' => [
        'min_length' => 6,
        'max_length' => 50,
        'prefix' => 'PRD',
        'include_date' => true,
        'date_format' => 'ymd',
    ],

    /*
    |--------------------------------------------------------------------------
    | Scanner Hardware Configuration
    |--------------------------------------------------------------------------
    |
    | Settings for different barcode scanner types and hardware integration
    |
    */
    'scanner' => [
        'type' => env('BARCODE_SCANNER_TYPE', 'usb'), // usb, bluetooth, camera
        'auto_submit' => true, // Auto-submit after scanning
        'beep_on_scan' => true,
        'validation_mode' => 'strict', // strict, lenient
    ],

    /*
    |--------------------------------------------------------------------------
    | Stock Management Integration
    |--------------------------------------------------------------------------
    |
    | Settings for stock management via barcode scanning
    |
    */
    'stock_management' => [
        'auto_create_movement' => true,
        'require_approval' => false,
        'batch_processing' => true,
        'max_batch_size' => 500,
        'low_stock_alert' => true,
        'negative_stock_allowed' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Material Issuance Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for material issuance via barcode scanning
    |
    */
    'material_issuance' => [
        'require_job_card' => true,
        'auto_calculate_cost' => true,
        'allow_partial_issuance' => true,
        'track_returnable_items' => true,
        'require_technician_approval' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Integration Settings
    |--------------------------------------------------------------------------
    |
    | External system integrations for barcode functionality
    |
    */
    'integrations' => [
        'erp_system' => [
            'enabled' => env('ERP_INTEGRATION_ENABLED', false),
            'endpoint' => env('ERP_BARCODE_ENDPOINT'),
            'api_key' => env('ERP_API_KEY'),
            'sync_frequency' => 'hourly', // realtime, hourly, daily
        ],
        
        'supplier_catalog' => [
            'enabled' => env('SUPPLIER_CATALOG_ENABLED', false),
            'auto_lookup' => true,
            'update_pricing' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Audit and Logging
    |--------------------------------------------------------------------------
    |
    | Configuration for barcode scanning audit trails and logging
    |
    */
    'audit' => [
        'log_all_scans' => true,
        'log_failed_scans' => true,
        'retention_days' => 90,
        'include_user_details' => true,
        'include_location_data' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Performance Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for optimizing barcode scanning performance
    |
    */
    'performance' => [
        'cache_product_lookups' => true,
        'cache_duration' => 3600, // seconds
        'parallel_processing' => true,
        'queue_bulk_operations' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Validation Rules
    |--------------------------------------------------------------------------
    |
    | Business rules for barcode scanning operations
    |
    */
    'validation' => [
        'duplicate_scan_threshold' => 5, // seconds
        'required_fields' => [
            'incoming_stock' => ['barcode', 'quantity'],
            'material_issuance' => ['barcode', 'quantity', 'job_card_id'],
        ],
        'quantity_limits' => [
            'min_quantity' => 1,
            'max_quantity' => 9999,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Supported Barcode Types
    |--------------------------------------------------------------------------
    |
    | List of supported barcode formats for scanning
    |
    */
    'supported_formats' => [
        'CODE128',
        'CODE39',
        'EAN13',
        'EAN8',
        'UPC_A',
        'UPC_E',
        'QR_CODE',
        'DATA_MATRIX',
    ],

    /*
    |--------------------------------------------------------------------------
    | Mobile App Configuration
    |--------------------------------------------------------------------------
    |
    | Settings specific to mobile barcode scanning
    |
    */
    'mobile' => [
        'camera_resolution' => 'auto', // auto, high, medium, low
        'flash_support' => true,
        'offline_mode' => true,
        'sync_interval' => 300, // seconds
        'max_offline_scans' => 1000,
    ],

    /*
    |--------------------------------------------------------------------------
    | Notifications
    |--------------------------------------------------------------------------
    |
    | Notification settings for barcode scanning events
    |
    */
    'notifications' => [
        'stock_received' => [
            'enabled' => true,
            'recipients' => ['inventory_manager', 'store_keeper'],
            'threshold' => 100, // minimum quantity for notification
        ],
        
        'material_issued' => [
            'enabled' => true,
            'recipients' => ['service_manager', 'technician'],
        ],
        
        'low_stock_alert' => [
            'enabled' => true,
            'recipients' => ['inventory_manager', 'purchase_manager'],
            'threshold_percentage' => 20,
        ],
        
        'failed_scans' => [
            'enabled' => true,
            'recipients' => ['system_admin'],
            'threshold_count' => 10, // per hour
        ],
    ],
];