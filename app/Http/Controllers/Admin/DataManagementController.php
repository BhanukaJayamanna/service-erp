<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\JobCard;
use App\Models\Employee;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\PurchaseOrder;
use App\Models\Invoice;
use App\Models\Attendance;
use App\Models\SmsLog;

class DataManagementController extends Controller
{
    /**
     * Show the data management dashboard
     */
    public function index(): View
    {
        $stats = [
            'customers' => Customer::count(),
            'vehicles' => Vehicle::count(),
            'job_cards' => JobCard::count(),
            'employees' => Employee::whereNotNull('user_id')->count(), // Only employees with user accounts (excluding system users)
            'products' => Product::count(),
            'suppliers' => Supplier::count(),
            'purchase_orders' => PurchaseOrder::count(),
            'invoices' => Invoice::count(),
            'attendances' => Attendance::count(),
            'sms_logs' => SmsLog::count(),
        ];

        return view('admin.data-management.index', compact('stats'));
    }

    /**
     * Delete all customer data
     */
    public function deleteCustomers(Request $request): RedirectResponse
    {
        $this->validateAdminAction($request);

        try {
            DB::beginTransaction();

            // Delete related data first (due to foreign key constraints)
            JobCard::truncate();
            DB::table('customer_vehicle')->truncate();
            Vehicle::truncate();
            Customer::truncate();

            DB::commit();

            Log::info('Admin deleted all customer data', ['admin_id' => Auth::id()]);

            return redirect()->route('admin.data-management.index')
                ->with('success', 'All customer data has been successfully deleted.');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to delete customer data', ['error' => $e->getMessage(), 'admin_id' => Auth::id()]);

            return redirect()->route('admin.data-management.index')
                ->with('error', 'Failed to delete customer data: ' . $e->getMessage());
        }
    }

    /**
     * Delete all vehicle data
     */
    public function deleteVehicles(Request $request): RedirectResponse
    {
        $this->validateAdminAction($request);

        try {
            DB::beginTransaction();

            JobCard::truncate();
            DB::table('customer_vehicle')->truncate();
            Vehicle::truncate();

            DB::commit();

            Log::info('Admin deleted all vehicle data', ['admin_id' => Auth::id()]);

            return redirect()->route('admin.data-management.index')
                ->with('success', 'All vehicle data has been successfully deleted.');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to delete vehicle data', ['error' => $e->getMessage(), 'admin_id' => Auth::id()]);

            return redirect()->route('admin.data-management.index')
                ->with('error', 'Failed to delete vehicle data: ' . $e->getMessage());
        }
    }

    /**
     * Delete all job card data
     */
    public function deleteJobCards(Request $request): RedirectResponse
    {
        $this->validateAdminAction($request);

        try {
            DB::beginTransaction();

            // Delete related job card data
            DB::table('job_card_items')->truncate();
            DB::table('job_card_materials')->truncate();
            Invoice::truncate();
            JobCard::truncate();

            DB::commit();

            Log::info('Admin deleted all job card data', ['admin_id' => Auth::id()]);

            return redirect()->route('admin.data-management.index')
                ->with('success', 'All job card data has been successfully deleted.');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to delete job card data', ['error' => $e->getMessage(), 'admin_id' => Auth::id()]);

            return redirect()->route('admin.data-management.index')
                ->with('error', 'Failed to delete job card data: ' . $e->getMessage());
        }
    }

    /**
     * Delete employee data (excluding admin accounts)
     */
    public function deleteEmployees(Request $request): RedirectResponse
    {
        $this->validateAdminAction($request);

        try {
            DB::beginTransaction();

            // Get admin users to preserve
            $adminUserIds = DB::table('users')
                ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                ->where('roles.name', 'admin')
                ->pluck('users.id');

            // Delete attendance records
            Attendance::truncate();

            // Delete employee records (but preserve admin user accounts)
            Employee::whereNotIn('user_id', $adminUserIds)->delete();

            DB::commit();

            Log::info('Admin deleted all employee data (preserving admin accounts)', ['admin_id' => Auth::id()]);

            return redirect()->route('admin.data-management.index')
                ->with('success', 'All employee data has been successfully deleted (admin accounts preserved).');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to delete employee data', ['error' => $e->getMessage(), 'admin_id' => Auth::id()]);

            return redirect()->route('admin.data-management.index')
                ->with('error', 'Failed to delete employee data: ' . $e->getMessage());
        }
    }

    /**
     * Delete all inventory data
     */
    public function deleteInventory(Request $request): RedirectResponse
    {
        $this->validateAdminAction($request);

        try {
            DB::beginTransaction();

            // Delete inventory related data
            DB::table('purchase_order_items')->truncate();
            DB::table('stock_movements')->truncate();
            DB::table('job_card_materials')->truncate();
            PurchaseOrder::truncate();
            Product::truncate();
            Supplier::truncate();

            DB::commit();

            Log::info('Admin deleted all inventory data', ['admin_id' => Auth::id()]);

            return redirect()->route('admin.data-management.index')
                ->with('success', 'All inventory data has been successfully deleted.');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to delete inventory data', ['error' => $e->getMessage(), 'admin_id' => Auth::id()]);

            return redirect()->route('admin.data-management.index')
                ->with('error', 'Failed to delete inventory data: ' . $e->getMessage());
        }
    }

    /**
     * Delete all system logs and communications
     */
    public function deleteSystemLogs(Request $request): RedirectResponse
    {
        $this->validateAdminAction($request);

        try {
            DB::beginTransaction();

            SmsLog::truncate();
            Attendance::truncate();

            DB::commit();

            Log::info('Admin deleted all system logs', ['admin_id' => Auth::id()]);

            return redirect()->route('admin.data-management.index')
                ->with('success', 'All system logs have been successfully deleted.');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to delete system logs', ['error' => $e->getMessage(), 'admin_id' => Auth::id()]);

            return redirect()->route('admin.data-management.index')
                ->with('error', 'Failed to delete system logs: ' . $e->getMessage());
        }
    }

    /**
     * Delete ALL data (nuclear option)
     */
    public function deleteAllData(Request $request): RedirectResponse
    {
        $this->validateAdminAction($request);
        
        // Additional confirmation for this dangerous operation
        if ($request->input('confirmation') !== 'DELETE ALL DATA') {
            return redirect()->route('admin.data-management.index')
                ->with('error', 'You must type "DELETE ALL DATA" exactly to confirm this action.');
        }

        try {
            DB::beginTransaction();

            // Get admin users to preserve
            $adminUserIds = DB::table('users')
                ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                ->where('roles.name', 'admin')
                ->pluck('users.id');

            // Delete in correct order due to foreign key constraints
            DB::table('job_card_materials')->truncate();
            DB::table('job_card_items')->truncate();
            Invoice::truncate();
            JobCard::truncate();
            DB::table('customer_vehicle')->truncate();
            Vehicle::truncate();
            Customer::truncate();

            DB::table('purchase_order_items')->truncate();
            DB::table('stock_movements')->truncate();
            PurchaseOrder::truncate();
            Product::truncate();
            Supplier::truncate();

            Attendance::truncate();
            Employee::whereNotIn('user_id', $adminUserIds)->delete();
            SmsLog::truncate();

            // Reset auto-increment counters
            $tables = [
                'customers', 'vehicles', 'job_cards', 'employees', 'products', 
                'suppliers', 'purchase_orders', 'invoices', 'attendances', 'sms_logs'
            ];

            foreach ($tables as $table) {
                DB::statement("ALTER TABLE {$table} AUTO_INCREMENT = 1");
            }

            DB::commit();

            Log::warning('Admin performed COMPLETE DATA DELETION', ['admin_id' => Auth::id()]);

            return redirect()->route('admin.data-management.index')
                ->with('success', 'ALL DATA has been successfully deleted. Only admin accounts and system data remain.');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to delete all data', ['error' => $e->getMessage(), 'admin_id' => Auth::id()]);

            return redirect()->route('admin.data-management.index')
                ->with('error', 'Failed to delete all data: ' . $e->getMessage());
        }
    }

    /**
     * Validate admin action with password confirmation
     */
    private function validateAdminAction(Request $request): void
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);
    }
}