<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\JobCard;
use App\Models\Product;
use App\Models\Employee;
use App\Models\Invoice;
use App\Models\StockMovement;
use App\Models\SmsLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get dashboard statistics
        $stats = [
            'total_customers' => Customer::count(),
            'active_customers' => Customer::where('status', 'active')->count(),
            'total_vehicles' => DB::table('customer_vehicles')->count(),
            'total_employees' => Employee::where('status', 'active')->count(),
        ];

        // Today's statistics
        $today = Carbon::today();
        $todayStats = [
            'jobs_today' => JobCard::whereDate('created_at', $today)->count(),
            'jobs_completed_today' => JobCard::whereDate('completed_at', $today)->count(),
            'revenue_today' => Invoice::whereDate('invoice_date', $today)->sum('total_amount'),
            'sms_sent_today' => SmsLog::whereDate('sent_at', $today)->count(),
        ];

        // Monthly statistics
        $thisMonth = Carbon::now()->startOfMonth();
        $monthlyStats = [
            'jobs_this_month' => JobCard::where('created_at', '>=', $thisMonth)->count(),
            'revenue_this_month' => Invoice::where('invoice_date', '>=', $thisMonth)->sum('total_amount'),
            'new_customers_this_month' => Customer::where('created_at', '>=', $thisMonth)->count(),
        ];

        // Recent activities
        $recentJobCards = JobCard::with(['customer', 'vehicle', 'cashier'])
                                ->orderBy('created_at', 'desc')
                                ->limit(10)
                                ->get();

        $recentCustomers = Customer::orderBy('created_at', 'desc')
                                 ->limit(5)
                                 ->get();

        // Low stock products
        $lowStockProducts = Product::where('current_stock', '<=', DB::raw('minimum_stock'))
                                  ->where('status', 'active')
                                  ->orderBy('current_stock', 'asc')
                                  ->limit(10)
                                  ->get();

        // Pending approvals (for supervisors and managers)
        $pendingApprovals = [];
        if ($user->isSupervisor()) {
            $pendingApprovals = JobCard::where('status', 'waiting_approval')
                                     ->with(['customer', 'vehicle', 'cashier'])
                                     ->orderBy('created_at', 'asc')
                                     ->limit(10)
                                     ->get();
        }

        // Service reminders (customers due for service)
        $serviceDue = Customer::whereHas('vehicles', function ($query) {
            $query->whereRaw('next_service_date <= ?', [now()->addDays(7)]);
        })->with(['vehicles' => function ($query) {
            $query->whereRaw('next_service_date <= ?', [now()->addDays(7)]);
        }])->limit(10)->get();

        // Birthday customers
        $birthdayCustomers = Customer::whereMonth('date_of_birth', now()->month)
                                   ->whereDay('date_of_birth', now()->day)
                                   ->where('status', 'active')
                                   ->get();

        // Revenue chart data (last 7 days)
        $revenueChart = $this->getRevenueChartData();

        // Job status chart data
        $jobStatusChart = $this->getJobStatusChartData();

        // Prepare stats for enterprise dashboard
        $enterpriseStats = [
            'total_revenue' => $monthlyStats['revenue_this_month'] ?? 0,
            'active_job_cards' => JobCard::whereIn('status', ['approved', 'in_progress'])->count(),
            'total_customers' => $stats['total_customers'],
            'new_customers_this_month' => $monthlyStats['new_customers_this_month'] ?? 0,
            'low_stock_products' => $lowStockProducts->count(),
            'today_jobs' => $todayStats['jobs_completed_today'] ?? 0,
            'today_revenue' => $todayStats['revenue_today'] ?? 0,
            'pending_jobs' => JobCard::where('status', 'pending')->count(),
        ];

        return view('dashboard-enterprise', compact(
            'stats',
            'recentJobCards',
            'lowStockProducts'
        ))->with('stats', $enterpriseStats)->with('recent_job_cards', $recentJobCards);
    }

    private function getRevenueChartData()
    {
        $days = [];
        $revenues = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $days[] = $date->format('M j');
            $revenues[] = Invoice::whereDate('invoice_date', $date)->sum('total_amount');
        }

        return [
            'labels' => $days,
            'data' => $revenues,
        ];
    }

    private function getJobStatusChartData()
    {
        $statuses = ['created', 'in_progress', 'waiting_approval', 'approved', 'completed', 'invoiced'];
        $data = [];
        
        foreach ($statuses as $status) {
            $data[] = JobCard::where('status', $status)->count();
        }

        return [
            'labels' => array_map('ucwords', str_replace('_', ' ', $statuses)),
            'data' => $data,
        ];
    }

    public function dailyJobsReport(Request $request)
    {
        $date = $request->get('date', now()->format('Y-m-d'));
        
        $jobs = JobCard::with(['customer', 'vehicle', 'cashier', 'items.serviceType'])
                      ->whereDate('created_at', $date)
                      ->orderBy('created_at', 'desc')
                      ->get();

        $summary = [
            'total_jobs' => $jobs->count(),
            'completed_jobs' => $jobs->where('status', 'completed')->count(),
            'total_revenue' => $jobs->sum('total_amount'),
            'average_job_value' => $jobs->avg('total_amount'),
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'jobs' => $jobs,
                'summary' => $summary
            ]);
        }

        return view('reports.daily-jobs', compact('jobs', 'summary', 'date'));
    }

    public function monthlySalesReport(Request $request)
    {
        $month = $request->get('month', now()->format('Y-m'));
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $invoices = Invoice::with(['customer', 'jobCard'])
                          ->whereBetween('invoice_date', [$startDate, $endDate])
                          ->orderBy('invoice_date', 'desc')
                          ->get();

        $summary = [
            'total_invoices' => $invoices->count(),
            'total_revenue' => $invoices->sum('total_amount'),
            'paid_amount' => $invoices->sum('paid_amount'),
            'outstanding_balance' => $invoices->sum('balance'),
        ];

        // Daily breakdown
        $dailyBreakdown = $invoices->groupBy(function ($invoice) {
            return $invoice->invoice_date->format('Y-m-d');
        })->map(function ($dayInvoices) {
            return [
                'count' => $dayInvoices->count(),
                'revenue' => $dayInvoices->sum('total_amount'),
            ];
        });

        return view('reports.monthly-sales', compact('invoices', 'summary', 'dailyBreakdown', 'month'));
    }

    public function inventoryReport(Request $request)
    {
        $products = Product::with(['stockMovements' => function ($query) {
            $query->latest()->limit(5);
        }])->get();

        $summary = [
            'total_products' => $products->count(),
            'low_stock_count' => $products->where('current_stock', '<=', 'minimum_stock')->count(),
            'out_of_stock_count' => $products->where('current_stock', '<=', 0)->count(),
            'total_stock_value' => $products->sum(function ($product) {
                return $product->current_stock * $product->cost_price;
            }),
        ];

        return view('reports.inventory', compact('products', 'summary'));
    }

    public function employeePerformanceReport(Request $request)
    {
        $month = $request->get('month', now()->format('Y-m'));
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $employees = Employee::with([
            'attendances' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('attendance_date', [$startDate, $endDate]);
            },
            'user.jobCardsAsCashier' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }
        ])->get();

        return view('reports.employee-performance', compact('employees', 'month'));
    }
}
