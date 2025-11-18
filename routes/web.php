<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\JobCardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeCategoryController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\Customer\CustomerAuthController;
use App\Http\Controllers\Customer\CustomerPortalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Customer Portal Routes
|--------------------------------------------------------------------------
|
| Customer-facing portal for service booking, history, and account management
|
*/

Route::prefix('customer')->name('customer.')->group(function () {
    // Authentication routes (guest only)
    Route::middleware('guest:customer')->group(function () {
        Route::get('login', [CustomerAuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [CustomerAuthController::class, 'login']);
        Route::get('register', [CustomerAuthController::class, 'showRegisterForm'])->name('register');
        Route::post('register', [CustomerAuthController::class, 'register']);
        Route::get('reset-password', [CustomerAuthController::class, 'showResetForm'])->name('reset-password');
        Route::post('reset-password', [CustomerAuthController::class, 'resetPassword']);
    });
    
    // Protected customer routes
    Route::middleware(['customer'])->group(function () {
        Route::post('logout', [CustomerAuthController::class, 'logout'])->name('logout');
        Route::get('dashboard', [CustomerPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('profile', [CustomerPortalController::class, 'profile'])->name('profile');
        Route::put('profile', [CustomerPortalController::class, 'updateProfile']);
        Route::get('vehicles', [CustomerPortalController::class, 'vehicles'])->name('vehicles');
        Route::get('service-history', [CustomerPortalController::class, 'serviceHistory'])->name('service-history');
        Route::get('job-cards/{id}', [CustomerPortalController::class, 'jobCardDetails'])->name('job-card-details');
        Route::get('job-cards/{id}/invoice', [CustomerPortalController::class, 'downloadInvoice'])->name('download-invoice');
        Route::get('loyalty-rewards', [CustomerPortalController::class, 'loyaltyRewards'])->name('loyalty-rewards');
        Route::post('change-password', [CustomerAuthController::class, 'changePassword'])->name('change-password');
    });
});

/*
|--------------------------------------------------------------------------
| Admin/Staff Portal Routes  
|--------------------------------------------------------------------------
|
| Main application routes for staff and administration
|
*/

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Customer Management
    Route::resource('customers', CustomerController::class);
    Route::post('customers/{customer}/vehicles', [CustomerController::class, 'addVehicle'])->name('customers.add-vehicle');
    Route::post('customers/birthday-messages', [CustomerController::class, 'sendBirthdayMessages'])->name('customers.birthday-messages');
    Route::get('customers-service-due', [CustomerController::class, 'serviceDue'])->name('customers.service-due');
    Route::post('customers/service-reminders', [CustomerController::class, 'sendServiceReminders'])->name('customers.service-reminders');

    // Vehicle Management
    Route::resource('vehicles', VehicleController::class);

    // Inventory Management
    Route::resource('products', ProductController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('purchase-orders', PurchaseOrderController::class);
    Route::post('purchase-orders/{purchaseOrder}/receive', [PurchaseOrderController::class, 'receive'])->name('purchase-orders.receive');
    Route::get('purchase-orders/{purchaseOrder}/pdf', [PurchaseOrderController::class, 'downloadPdf'])->name('purchase-orders.pdf');
    Route::post('purchase-orders/{purchaseOrder}/duplicate', [PurchaseOrderController::class, 'duplicate'])->name('purchase-orders.duplicate');
    Route::post('purchase-orders/create-from-reorder', [PurchaseOrderController::class, 'createFromReorder'])->name('purchase-orders.create-from-reorder');
    Route::get('inventory/low-stock', [ProductController::class, 'lowStock'])->name('inventory.low-stock');
    Route::get('inventory/reports', [ProductController::class, 'reports'])->name('inventory.reports');

    // Enhanced Inventory Management
    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::get('/dashboard', [InventoryController::class, 'dashboard'])->name('dashboard');
        Route::get('/movements', [InventoryController::class, 'movements'])->name('movements');
        Route::get('/adjustments', [InventoryController::class, 'adjustments'])->name('adjustments');
        Route::post('/adjustments', [InventoryController::class, 'processAdjustment'])->name('adjustments.process');
        Route::get('/reorder', [InventoryController::class, 'reorder'])->name('reorder');
        Route::get('/barcodes', [InventoryController::class, 'barcodes'])->name('barcodes');
        Route::get('/low-stock-reports', [InventoryController::class, 'lowStockReports'])->name('low-stock-reports');
        Route::get('/export', [InventoryController::class, 'export'])->name('export');
        Route::post('/bulk-update', [InventoryController::class, 'bulkUpdate'])->name('bulk-update');
        Route::get('/search-barcode/{barcode}', [InventoryController::class, 'searchByBarcode'])->name('search-barcode');
        Route::post('/search-product', [InventoryController::class, 'searchProduct'])->name('search-product');
    });

    // Operations Management
    Route::resource('job-cards', JobCardController::class);
    Route::post('job-cards/{jobCard}/approve', [JobCardController::class, 'approve'])->name('job-cards.approve');
    Route::post('job-cards/{jobCard}/complete', [JobCardController::class, 'complete'])->name('job-cards.complete');
    Route::post('job-cards/{jobCard}/add-service', [JobCardController::class, 'addService'])->name('job-cards.add-service');
    Route::post('job-cards/{jobCard}/add-material', [JobCardController::class, 'addMaterial'])->name('job-cards.add-material');
    Route::get('job-cards/{jobCard}/invoice', [JobCardController::class, 'generateInvoice'])->name('job-cards.invoice');

    // Employee Management
    Route::resource('employees', EmployeeController::class);
    Route::resource('employee-categories', EmployeeCategoryController::class);
    Route::post('employees/{employee}/attendance', [EmployeeController::class, 'recordAttendance'])->name('employees.attendance');
    Route::get('employees/{employee}/payroll', [EmployeeController::class, 'payroll'])->name('employees.payroll');
    Route::post('employees/payroll/generate', [EmployeeController::class, 'generatePayroll'])->name('employees.generate-payroll');

    // Attendance Management
    Route::resource('attendance', AttendanceController::class);
    Route::post('attendance/bulk-create', [AttendanceController::class, 'bulkCreate'])->name('attendance.bulk-create');

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportsController::class, 'index'])->name('index');
        Route::get('daily-jobs', [ReportsController::class, 'dailyJobs'])->name('daily-jobs');
        Route::get('monthly-sales', [ReportsController::class, 'monthlySales'])->name('monthly-sales');
        Route::get('inventory', [ReportsController::class, 'inventory'])->name('inventory');
        Route::get('employee-performance', [ReportsController::class, 'employeePerformance'])->name('employee-performance');
        Route::get('attendance', [ReportsController::class, 'attendance'])->name('attendance');
        Route::get('customer-analysis', [ReportsController::class, 'customerAnalysis'])->name('customer-analysis');
    });

    // Admin Data Management (Admin only)
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        // Vehicle-Material Compatibility Management
        Route::resource('vehicle-material-compatibility', \App\Http\Controllers\Admin\VehicleMaterialCompatibilityController::class);
        Route::get('vehicle-models/{make}', [\App\Http\Controllers\Admin\VehicleMaterialCompatibilityController::class, 'getVehicleModels'])->name('vehicle-models');
        Route::get('compatible-materials/{vehicle}', [\App\Http\Controllers\Admin\VehicleMaterialCompatibilityController::class, 'getCompatibleMaterials'])->name('compatible-materials');

        Route::prefix('data-management')->name('data-management.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\DataManagementController::class, 'index'])->name('index');
            Route::post('delete-customers', [\App\Http\Controllers\Admin\DataManagementController::class, 'deleteCustomers'])->name('delete-customers');
            Route::post('delete-vehicles', [\App\Http\Controllers\Admin\DataManagementController::class, 'deleteVehicles'])->name('delete-vehicles');
            Route::post('delete-job-cards', [\App\Http\Controllers\Admin\DataManagementController::class, 'deleteJobCards'])->name('delete-job-cards');
            Route::post('delete-employees', [\App\Http\Controllers\Admin\DataManagementController::class, 'deleteEmployees'])->name('delete-employees');
            Route::post('delete-inventory', [\App\Http\Controllers\Admin\DataManagementController::class, 'deleteInventory'])->name('delete-inventory');
            Route::post('delete-system-logs', [\App\Http\Controllers\Admin\DataManagementController::class, 'deleteSystemLogs'])->name('delete-system-logs');
            Route::post('delete-all', [\App\Http\Controllers\Admin\DataManagementController::class, 'deleteAllData'])->name('delete-all');
        });
    });


    // API endpoints for AJAX calls
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('customers/search', [CustomerController::class, 'index'])->name('customers.search');
        Route::get('customers/{customer}/vehicles', [CustomerController::class, 'getVehicles'])->name('customers.vehicles');
        Route::get('products/search', [ProductController::class, 'search'])->name('products.search');
        Route::get('products/{product}/barcode', [ProductController::class, 'getByBarcode'])->name('products.barcode');
        Route::post('barcode/scan', [ProductController::class, 'scanBarcode'])->name('barcode.scan');
        Route::get('attendance/{attendance}', [AttendanceController::class, 'show'])->name('attendance.show');
    });
    
    // Debug route to test customer vehicles
    Route::get('/debug/customer/{customer}/vehicles', function($customerId) {
        $customer = \App\Models\Customer::find($customerId);
        if (!$customer) {
            return response()->json(['error' => 'Customer not found'], 404);
        }
        
        $vehicles = $customer->vehicles()
            ->select('vehicles.id', 'vehicles.make', 'vehicles.model', 'vehicles.license_plate')
            ->get();
            
        return response()->json([
            'customer' => $customer->name,
            'vehicle_count' => $vehicles->count(),
            'vehicles' => $vehicles
        ]);
    });
});

require __DIR__.'/auth.php';
