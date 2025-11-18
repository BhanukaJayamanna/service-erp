<?php

namespace App\Services;

use App\Models\SmsLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected $apiUrl;
    protected $apiKey;
    protected $senderId;

    public function __construct()
    {
        $this->apiUrl = config('sms.api_url');
        $this->apiKey = config('sms.api_key');
        $this->senderId = config('sms.sender_id');
    }

    /**
     * Send single SMS
     */
    public function sendSms(string $phoneNumber, string $message, string $type = 'general'): bool
    {
        try {
            // Clean phone number
            $phoneNumber = $this->cleanPhoneNumber($phoneNumber);
            
            // Prepare SMS data
            $smsData = [
                'api_key' => $this->apiKey,
                'sender_id' => $this->senderId,
                'message' => $message,
                'phone' => $phoneNumber,
            ];

            // Send SMS via HTTP API
            $response = Http::timeout(30)->post($this->apiUrl, $smsData);
            
            // Log the SMS
            $this->logSms($phoneNumber, $message, $type, $response->successful());
            
            if ($response->successful()) {
                Log::info("SMS sent successfully to {$phoneNumber}");
                return true;
            } else {
                Log::error("SMS failed to {$phoneNumber}: " . $response->body());
                return false;
            }
            
        } catch (\Exception $e) {
            Log::error("SMS Exception: " . $e->getMessage());
            $this->logSms($phoneNumber, $message, $type, false, $e->getMessage());
            return false;
        }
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
        $message .= "Your vehicle {$vehicleNumber} is due for service on {$dueDate->format('d M Y')}.\n\n";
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
        $message .= "Valid till " . now()->addDays(7)->format('d M Y') . "\n\n";
        $message .= "Visit us today!\n";
        $message .= "- " . config('app.name');
        
        return $this->sendSms($phoneNumber, $message, 'promotional');
    }

    /**
     * Clean phone number format
     */
    private function cleanPhoneNumber(string $phoneNumber): string
    {
        // Remove all non-numeric characters
        $cleaned = preg_replace('/[^0-9]/', '', $phoneNumber);
        
        // Add country code if not present (assuming India +91)
        if (strlen($cleaned) === 10) {
            $cleaned = '91' . $cleaned;
        }
        
        return $cleaned;
    }

    /**
     * Log SMS activity
     */
    private function logSms(string $phoneNumber, string $message, string $type, bool $success, string $error = null): void
    {
        SmsLog::create([
            'phone_number' => $phoneNumber,
            'message' => $message,
            'type' => $type,
            'status' => $success ? 'sent' : 'failed',
            'error_message' => $error,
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