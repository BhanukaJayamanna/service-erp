<?php

namespace App\Services;

use App\Models\SmsLog;
use Twilio\Rest\Client;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected $twilio;
    protected $from;

    public function __construct()
    {
        $sid = config('services.twilio.sid');
        $token = config('services.twilio.token');
        $this->from = config('services.twilio.from');

        if ($sid && $token) {
            $this->twilio = new Client($sid, $token);
        }
    }

    /**
     * Send single SMS using Twilio
     */
    public function sendSms(string $phoneNumber, string $message, string $type = 'general'): bool
    {
        if (!$this->twilio) {
            Log::error('Twilio not configured');
            $this->logSms($phoneNumber, $message, $type, false, 'Twilio not configured');
            return false;
        }

        try {
            // Clean and format phone number
            $phoneNumber = $this->cleanPhoneNumber($phoneNumber);
            
            $twilioMessage = $this->twilio->messages->create(
                $phoneNumber,
                [
                    'from' => $this->from,
                    'body' => $message
                ]
            );

            // Log successful SMS
            $this->logSms($phoneNumber, $message, $type, true, null, $twilioMessage->sid);
            
            Log::info("SMS sent successfully to {$phoneNumber}", [
                'sid' => $twilioMessage->sid,
                'status' => $twilioMessage->status
            ]);
            
            return true;

        } catch (\Exception $e) {
            Log::error("SMS failed to {$phoneNumber}: " . $e->getMessage());
            $this->logSms($phoneNumber, $message, $type, false, $e->getMessage());
            return false;
        }
    }

    /**
     * Check if Twilio is properly configured
     */
    public function isConfigured(): bool
    {
        return !is_null($this->twilio);
    }

    /**
     * Send bulk SMS
     */
    public function sendBulkSms(array $recipients, string $message, string $type = 'bulk'): array
    {
        $results = [];
        
        foreach ($recipients as $recipient) {
            $phoneNumber = is_array($recipient) ? $recipient['phone'] : $recipient;
            $personalizedMessage = is_array($recipient) && isset($recipient['message']) 
                ? $recipient['message'] 
                : $message;
                
            $results[] = [
                'phone' => $phoneNumber,
                'success' => $this->sendSms($phoneNumber, $personalizedMessage, $type)
            ];
            
            // Small delay to avoid rate limiting
            usleep(100000); // 100ms delay
        }
        
        return $results;
    }

    /**
     * Send birthday SMS
     */
    public function sendBirthdaySms(string $phoneNumber, string $customerName): bool
    {
        $message = "🎉 Happy Birthday {$customerName}! 🎂\n\n";
        $message .= "Wishing you a wonderful year ahead! As a birthday treat, enjoy 10% off on your next service.\n\n";
        $message .= "Thank you for being our valued customer!\n";
        $message .= "- " . config('app.name');
        
        return $this->sendSms($phoneNumber, $message, 'birthday');
    }

    /**
     * Send service reminder SMS
     */
    public function sendServiceReminderSms(string $phoneNumber, string $customerName, string $vehicleNumber, \Carbon\Carbon $dueDate): bool
    {
        $message = "🚗 Service Reminder\n\n";
        $message .= "Dear {$customerName},\n\n";
        $message .= "Your vehicle {$vehicleNumber} is due for service on {$dueDate->format('Y/m/d')}.\n\n";
        $message .= "Book your appointment today for the best service experience!\n\n";
        $message .= "Call us: " . config('sms.contact_number') . "\n";
        $message .= "- " . config('app.name');
        
        return $this->sendSms($phoneNumber, $message, 'service_reminder');
    }

    /**
     * Send promotional SMS
     */
    public function sendPromotionalSms(string $phoneNumber, string $customerName, string $offer): bool
    {
        $message = "🎊 Special Offer Just for You!\n\n";
        $message .= "Hi {$customerName},\n\n";
        $message .= $offer . "\n\n";
        $message .= "Valid till " . now()->addDays(7)->format('Y/m/d') . "\n\n";
        $message .= "Visit us today!\n";
        $message .= "- " . config('app.name');
        
        return $this->sendSms($phoneNumber, $message, 'promotional');
    }

    /**
     * Clean phone number format for Sri Lanka
     */
    private function cleanPhoneNumber(string $phoneNumber): string
    {
        // Remove all non-numeric characters
        $cleaned = preg_replace('/[^0-9+]/', '', $phoneNumber);
        
        // If starts with 0, replace with +94 (Sri Lanka)
        if (substr($cleaned, 0, 1) === '0') {
            $cleaned = '+94' . substr($cleaned, 1);
        }
        // If doesn't start with +94 and is 9 digits, add +94
        else if (!str_starts_with($cleaned, '+94') && strlen($cleaned) === 9) {
            $cleaned = '+94' . $cleaned;
        }
        // If doesn't start with + and is 11 digits starting with 94, add +
        else if (!str_starts_with($cleaned, '+') && strlen($cleaned) === 11 && str_starts_with($cleaned, '94')) {
            $cleaned = '+' . $cleaned;
        }
        
        return $cleaned;
    }

    /**
     * Log SMS activity
     */
    private function logSms(string $phoneNumber, string $message, string $type, bool $success, string $error = null, string $twilioSid = null): void
    {
        SmsLog::create([
            'phone_number' => $phoneNumber,
            'message' => $message,
            'type' => $type,
            'status' => $success ? 'sent' : 'failed',
            'error_message' => $error,
            'twilio_sid' => $twilioSid,
            'sent_at' => now(),
            'sent_by' => auth()->id(),
        ]);
    }

    /**
     * Get SMS statistics
     */
    public function getSmsStats(int $days = 30): array
    {
        $startDate = now()->subDays($days);
        
        return [
            'total_sent' => SmsLog::where('sent_at', '>=', $startDate)->where('status', 'sent')->count(),
            'total_failed' => SmsLog::where('sent_at', '>=', $startDate)->where('status', 'failed')->count(),
            'by_type' => SmsLog::where('sent_at', '>=', $startDate)
                ->where('status', 'sent')
                ->selectRaw('type, COUNT(*) as count')
                ->groupBy('type')
                ->pluck('count', 'type')
                ->toArray(),
        ];
    }
}