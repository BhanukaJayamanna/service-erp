<?php

use App\Http\Controllers\Api\SystemIntegrationController;
use App\Http\Controllers\Api\BarcodeScanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/*
|--------------------------------------------------------------------------
| Enhanced Barcode Scanning API Routes
|--------------------------------------------------------------------------
|
| Modern barcode scanning API for workflow integration
|
*/

Route::middleware('auth:sanctum')->prefix('barcode-scan')->group(function () {
    // Core barcode scanning operations
    Route::post('process', [BarcodeScanController::class, 'processBarcode']);
    Route::post('bulk', [BarcodeScanController::class, 'processBulk']);
    
    // Barcode scan history and management
    Route::get('history', [BarcodeScanController::class, 'getHistory']);
    Route::get('{id}', [BarcodeScanController::class, 'getScan']);
    Route::delete('{id}', [BarcodeScanController::class, 'deleteScan']);
    
    // Scan statistics and analytics
    Route::get('stats/summary', [BarcodeScanController::class, 'getScanStats']);
    Route::get('stats/products', [BarcodeScanController::class, 'getProductScans']);
});

/*
|--------------------------------------------------------------------------
| System Integration API Routes
|--------------------------------------------------------------------------
|
| Routes for SMS, Barcode, Biometric, and Reporting services
|
*/

Route::prefix('system')->group(function () {
    
    // System Health Check
    Route::get('health', [SystemIntegrationController::class, 'systemHealthCheck']);
    
    // SMS Service Routes
    Route::prefix('sms')->group(function () {
        Route::post('send', [SystemIntegrationController::class, 'sendSms']);
        Route::post('bulk', [SystemIntegrationController::class, 'sendBulkSms']);
        Route::post('birthday-reminders', [SystemIntegrationController::class, 'sendBirthdayReminders']);
        Route::post('service-reminders', [SystemIntegrationController::class, 'sendServiceReminders']);
        Route::post('promotional-campaign', [SystemIntegrationController::class, 'sendPromotionalCampaign']);
    });
    
    // Barcode Service Routes
    Route::prefix('barcode')->group(function () {
        Route::post('stock/receive', [SystemIntegrationController::class, 'processBarcodeStock']);
        Route::post('material/issue', [SystemIntegrationController::class, 'issueBarcodeeMaterial']);
        Route::post('bulk-process', [SystemIntegrationController::class, 'processBulkBarcodes']);
        Route::get('product/{barcode}', [SystemIntegrationController::class, 'getProductByBarcode']);
        Route::post('generate', [SystemIntegrationController::class, 'generateBarcode']);
    });
    
    // Biometric Attendance Routes
    Route::prefix('attendance')->group(function () {
        Route::post('punch', [SystemIntegrationController::class, 'processBiometricPunch']);
        Route::get('summary', [SystemIntegrationController::class, 'getAttendanceSummary']);
        Route::post('sync-device', [SystemIntegrationController::class, 'syncBiometricDevice']);
    });
    
    // Reporting Routes
    Route::prefix('reports')->group(function () {
        Route::get('dashboard', [SystemIntegrationController::class, 'getDashboardMetrics']);
        Route::post('stock-usage', [SystemIntegrationController::class, 'generateStockReport']);
        Route::post('employee-performance', [SystemIntegrationController::class, 'generatePerformanceReport']);
        Route::post('sales', [SystemIntegrationController::class, 'generateSalesReport']);
        Route::post('export', [SystemIntegrationController::class, 'exportReport']);
    });
});

/*
|--------------------------------------------------------------------------
| Additional Service Station API Routes
|--------------------------------------------------------------------------
|
| Add more specific routes for your service station operations
|
*/

// Service Station Management API Routes  
Route::group(['middleware' => []], function () {
    // Vehicle service history
    Route::get('vehicles/{vehicle}/service-history', [App\Http\Controllers\VehicleController::class, 'getServiceHistory']);
    
    // Vehicle default materials
    Route::get('vehicles/{vehicle}/default-materials', [App\Http\Controllers\VehicleController::class, 'getDefaultMaterials']);
    
    // Material suggestions
    Route::get('materials/suggestions', [App\Http\Controllers\ProductController::class, 'getMaterialSuggestions']);
    
    // Barcode scanning for materials
    Route::post('materials/scan', [App\Http\Controllers\ProductController::class, 'scanMaterial']);
});

// You can add more API routes here for other controllers
// Example:
// Route::apiResource('customers', CustomerController::class);
// Route::apiResource('vehicles', VehicleController::class);
// Route::apiResource('job-cards', JobCardController::class);