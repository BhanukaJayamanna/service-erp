<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SmsService;
use App\Services\BarcodeService;
use App\Services\BiometricService;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SystemIntegrationController extends Controller
{
    protected SmsService $smsService;
    protected BarcodeService $barcodeService;
    protected BiometricService $biometricService;
    protected ReportService $reportService;

    public function __construct(
        SmsService $smsService,
        BarcodeService $barcodeService,
        BiometricService $biometricService,
        ReportService $reportService
    ) {
        $this->smsService = $smsService;
        $this->barcodeService = $barcodeService;
        $this->biometricService = $biometricService;
        $this->reportService = $reportService;
    }

    /**
     * SMS Integration Endpoints
     */
    
    /**
     * Send SMS to customer
     */
    public function sendSms(Request $request): JsonResponse
    {
        $request->validate([
            'phone' => 'required|string|max:15',
            'message' => 'required|string|max:160',
            'template' => 'nullable|string',
            'variables' => 'nullable|array',
        ]);

        $result = $this->smsService->sendSms(
            $request->phone,
            $request->message,
            $request->template,
            $request->variables ?? []
        );

        return response()->json($result);
    }

    /**
     * Send bulk SMS
     */
    public function sendBulkSms(Request $request): JsonResponse
    {
        $request->validate([
            'recipients' => 'required|array',
            'recipients.*.phone' => 'required|string|max:15',
            'recipients.*.message' => 'required|string|max:160',
            'template' => 'nullable|string',
            'variables' => 'nullable|array',
        ]);

        $result = $this->smsService->sendBulkSms(
            $request->recipients,
            $request->template,
            $request->variables ?? []
        );

        return response()->json($result);
    }

    /**
     * Send birthday reminders
     */
    public function sendBirthdayReminders(): JsonResponse
    {
        // Placeholder for birthday reminders - implement in SmsService
        $result = ['success' => true, 'message' => 'Birthday reminders feature to be implemented'];
        return response()->json($result);
    }

    /**
     * Send service reminders
     */
    public function sendServiceReminders(): JsonResponse
    {
        // Placeholder for service reminders - implement in SmsService
        $result = ['success' => true, 'message' => 'Service reminders feature to be implemented'];
        return response()->json($result);
    }

    /**
     * Send promotional campaigns
     */
    public function sendPromotionalCampaign(Request $request): JsonResponse
    {
        $request->validate([
            'campaign_name' => 'required|string|max:100',
            'message' => 'required|string|max:160',
            'target_audience' => 'required|string|in:all,premium,regular,inactive',
            'schedule_time' => 'nullable|date_format:Y-m-d H:i:s',
        ]);

        // Placeholder for promotional campaign - implement in SmsService
        $result = ['success' => true, 'message' => 'Promotional campaign feature to be implemented'];

        return response()->json($result);
    }

    /**
     * Barcode System Endpoints
     */
    
    /**
     * Process incoming stock via barcode
     */
    public function processBarcodeStock(Request $request): JsonResponse
    {
        $request->validate([
            'barcode' => 'required|string|max:50',
            'quantity' => 'required|integer|min:1',
            'unit_cost' => 'nullable|numeric|min:0',
            'purchase_order_id' => 'nullable|integer|exists:purchase_orders,id',
        ]);

        if (!$this->barcodeService->validateBarcode($request->barcode)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid barcode format'
            ], 422);
        }

        $result = $this->barcodeService->processIncomingStock(
            $request->barcode,
            $request->quantity,
            $request->unit_cost ?? 0,
            $request->purchase_order_id
        );

        return response()->json($result);
    }

    /**
     * Issue material via barcode
     */
    public function issueBarcodeeMaterial(Request $request): JsonResponse
    {
        $request->validate([
            'job_card_id' => 'required|integer|exists:job_cards,id',
            'barcode' => 'required|string|max:50',
            'quantity' => 'required|integer|min:1',
        ]);

        if (!$this->barcodeService->validateBarcode($request->barcode)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid barcode format'
            ], 422);
        }

        $result = $this->barcodeService->issueMaterial(
            $request->job_card_id,
            $request->barcode,
            $request->quantity
        );

        return response()->json($result);
    }

    /**
     * Get product by barcode
     */
    public function getProductByBarcode(Request $request): JsonResponse
    {
        $request->validate([
            'barcode' => 'required|string|max:50',
        ]);

        $product = $this->barcodeService->getProductByBarcode($request->barcode);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
                'product' => null
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product found',
            'product' => $product
        ]);
    }

    /**
     * Generate barcode for product
     */
    public function generateBarcode(Request $request): JsonResponse
    {
        $request->validate([
            'product_code' => 'nullable|string|max:10',
        ]);

        $barcode = $this->barcodeService->generateBarcode($request->product_code);

        return response()->json([
            'success' => true,
            'barcode' => $barcode
        ]);
    }

    /**
     * Process bulk barcodes
     */
    public function processBulkBarcodes(Request $request): JsonResponse
    {
        $request->validate([
            'barcode_data' => 'required|array',
            'barcode_data.*.barcode' => 'required|string|max:50',
            'barcode_data.*.quantity' => 'required|integer|min:1',
            'barcode_data.*.unit_cost' => 'nullable|numeric|min:0',
            'barcode_data.*.purchase_order_id' => 'nullable|integer',
        ]);

        $result = $this->barcodeService->processBulkBarcodes($request->barcode_data);

        return response()->json($result);
    }

    /**
     * Biometric Attendance Endpoints
     */
    
    /**
     * Process biometric punch
     */
    public function processBiometricPunch(Request $request): JsonResponse
    {
        $request->validate([
            'biometric_id' => 'required|string|max:50',
            'punch_type' => 'nullable|string|in:auto,check_in,check_out,break_start,break_end',
        ]);

        $result = $this->biometricService->processBiometricPunch(
            $request->biometric_id,
            $request->punch_type ?? 'auto'
        );

        return response()->json($result);
    }

    /**
     * Get employee attendance summary
     */
    public function getAttendanceSummary(Request $request): JsonResponse
    {
        $request->validate([
            'employee_id' => 'required|integer|exists:employees,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $result = $this->biometricService->getAttendanceSummary(
            $request->employee_id,
            Carbon::parse($request->start_date),
            Carbon::parse($request->end_date)
        );

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }

    /**
     * Sync biometric device
     */
    public function syncBiometricDevice(Request $request): JsonResponse
    {
        $request->validate([
            'device_id' => 'required|string|max:50',
        ]);

        $result = $this->biometricService->syncBiometricDevice($request->device_id);

        return response()->json($result);
    }

    /**
     * Reporting System Endpoints
     */
    
    /**
     * Generate stock usage report
     */
    public function generateStockReport(Request $request): JsonResponse
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'product_category' => 'nullable|string',
            'movement_type' => 'nullable|string|in:inward,outward',
        ]);

        $filters = array_filter([
            'product_category' => $request->product_category,
            'movement_type' => $request->movement_type,
        ]);

        $result = $this->reportService->generateStockUsageReport(
            Carbon::parse($request->start_date),
            Carbon::parse($request->end_date),
            $filters
        );

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }

    /**
     * Generate employee performance report
     */
    public function generatePerformanceReport(Request $request): JsonResponse
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'department' => 'nullable|string',
            'designation' => 'nullable|string',
        ]);

        $filters = array_filter([
            'department' => $request->department,
            'designation' => $request->designation,
        ]);

        $result = $this->reportService->generateEmployeePerformanceReport(
            Carbon::parse($request->start_date),
            Carbon::parse($request->end_date),
            $filters
        );

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }

    /**
     * Generate sales report
     */
    public function generateSalesReport(Request $request): JsonResponse
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'service_type' => 'nullable|string',
            'sale_type' => 'nullable|string',
        ]);

        $filters = array_filter([
            'service_type' => $request->service_type,
            'sale_type' => $request->sale_type,
        ]);

        $result = $this->reportService->generateSalesReport(
            Carbon::parse($request->start_date),
            Carbon::parse($request->end_date),
            $filters
        );

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }

    /**
     * Get dashboard metrics
     */
    public function getDashboardMetrics(): JsonResponse
    {
        $result = $this->reportService->generateDashboardReport();

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }

    /**
     * Export report
     */
    public function exportReport(Request $request): JsonResponse
    {
        $request->validate([
            'report_type' => 'required|string|in:stock_usage,employee_performance,sales',
            'format' => 'required|string|in:pdf,excel',
            'data' => 'required|array',
            'options' => 'nullable|array',
        ]);

        try {
            if ($request->format === 'pdf') {
                $fileName = $this->reportService->exportToPdf(
                    $request->report_type,
                    $request->data,
                    $request->options ?? []
                );
            } else {
                $fileName = $this->reportService->exportToExcel(
                    $request->report_type,
                    $request->data
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Report exported successfully',
                'file_name' => $fileName,
                'download_url' => asset('storage/reports/' . $fileName)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Export failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * System Health Check
     */
    public function systemHealthCheck(): JsonResponse
    {
        $health = [
            'sms_service' => $this->checkSmsService(),
            'barcode_service' => $this->checkBarcodeService(),
            'biometric_service' => $this->checkBiometricService(),
            'database' => $this->checkDatabase(),
            'storage' => $this->checkStorage(),
        ];

        $overallHealth = collect($health)->every(fn($status) => $status['status'] === 'healthy');

        return response()->json([
            'overall_status' => $overallHealth ? 'healthy' : 'degraded',
            'timestamp' => now()->toISOString(),
            'services' => $health
        ]);
    }

    /**
     * Check SMS service health
     */
    private function checkSmsService(): array
    {
        try {
            // Test SMS service configuration
            $config = config('sms');
            
            return [
                'status' => $config['enabled'] ? 'healthy' : 'disabled',
                'provider' => $config['default_provider'] ?? 'not_configured',
                'last_check' => now()->toISOString()
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'unhealthy',
                'error' => $e->getMessage(),
                'last_check' => now()->toISOString()
            ];
        }
    }

    /**
     * Check barcode service health
     */
    private function checkBarcodeService(): array
    {
        try {
            $config = config('barcode');
            
            return [
                'status' => $config['enabled'] ? 'healthy' : 'disabled',
                'scanner_type' => $config['scanner']['type'] ?? 'not_configured',
                'last_check' => now()->toISOString()
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'unhealthy',
                'error' => $e->getMessage(),
                'last_check' => now()->toISOString()
            ];
        }
    }

    /**
     * Check biometric service health
     */
    private function checkBiometricService(): array
    {
        try {
            $config = config('attendance');
            
            return [
                'status' => $config['enabled'] ? 'healthy' : 'disabled',
                'device_enabled' => $config['biometric_device']['enabled'] ?? false,
                'last_check' => now()->toISOString()
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'unhealthy',
                'error' => $e->getMessage(),
                'last_check' => now()->toISOString()
            ];
        }
    }

    /**
     * Check database health
     */
    private function checkDatabase(): array
    {
        try {
            DB::connection()->getPdo();
            
            return [
                'status' => 'healthy',
                'connection' => config('database.default'),
                'last_check' => now()->toISOString()
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'unhealthy',
                'error' => $e->getMessage(),
                'last_check' => now()->toISOString()
            ];
        }
    }

    /**
     * Check storage health
     */
    private function checkStorage(): array
    {
        try {
            $storagePath = storage_path('app');
            $writable = is_writable($storagePath);
            
            return [
                'status' => $writable ? 'healthy' : 'unhealthy',
                'writable' => $writable,
                'path' => $storagePath,
                'last_check' => now()->toISOString()
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'unhealthy',
                'error' => $e->getMessage(),
                'last_check' => now()->toISOString()
            ];
        }
    }
}