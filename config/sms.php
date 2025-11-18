<?php

return [
    /*
    |--------------------------------------------------------------------------
    | SMS Configuration
    |--------------------------------------------------------------------------
    */

    'api_url' => env('SMS_API_URL', 'https://api.textlocal.in/send/'),
    'api_key' => env('SMS_API_KEY', ''),
    'sender_id' => env('SMS_SENDER_ID', 'SERVICE'),
    'contact_number' => env('SMS_CONTACT_NUMBER', '+91-XXXXXXXXXX'),
    
    /*
    |--------------------------------------------------------------------------
    | SMS Templates
    |--------------------------------------------------------------------------
    */
    
    'templates' => [
        'birthday' => '🎉 Happy Birthday {name}! 🎂 Enjoy 10% off on your next service. Thank you for being our valued customer! - {company}',
        
        'service_reminder' => '🚗 Dear {name}, your vehicle {vehicle} is due for service on {date}. Book your appointment today! Call: {contact} - {company}',
        
        'service_completed' => '✅ Your vehicle {vehicle} service is completed. Total: ₹{amount}. Thank you for choosing us! - {company}',
        
        'payment_reminder' => '💳 Payment Reminder: Outstanding amount ₹{amount} for vehicle {vehicle}. Please clear dues at earliest. - {company}',
        
        'promotional_offer' => '🎊 Special Offer! {offer} Valid till {date}. Visit us today! - {company}',
        
        'appointment_confirmation' => '📅 Appointment confirmed for {date} at {time} for vehicle {vehicle}. We look forward to serving you! - {company}',
        
        'job_approved' => '✅ Your service request for {vehicle} has been approved. Work will commence shortly. - {company}',
        
        'invoice_generated' => '📄 Invoice #{invoice} generated for ₹{amount}. Payment link: {link} - {company}',
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Automation Settings
    |--------------------------------------------------------------------------
    */
    
    'automation' => [
        'birthday_enabled' => env('SMS_BIRTHDAY_ENABLED', true),
        'birthday_time' => env('SMS_BIRTHDAY_TIME', '09:00'), // 9 AM
        
        'service_reminder_enabled' => env('SMS_SERVICE_REMINDER_ENABLED', true),
        'service_reminder_days' => env('SMS_SERVICE_REMINDER_DAYS', 7), // 7 days before
        'service_reminder_time' => env('SMS_SERVICE_REMINDER_TIME', '10:00'), // 10 AM
        
        'auto_notifications' => env('SMS_AUTO_NOTIFICATIONS', true),
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Rate Limiting
    |--------------------------------------------------------------------------
    */
    
    'rate_limit' => [
        'per_minute' => env('SMS_RATE_LIMIT_PER_MINUTE', 10),
        'per_hour' => env('SMS_RATE_LIMIT_PER_HOUR', 100),
        'per_day' => env('SMS_RATE_LIMIT_PER_DAY', 1000),
    ],
];