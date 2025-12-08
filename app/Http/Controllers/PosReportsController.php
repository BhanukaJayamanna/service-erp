<?php

namespace App\Http\Controllers;

use App\Models\PosSale;
use App\Models\PosSaleItem;
use App\Models\PosShift;
use App\Models\Product;
use App\Services\PosReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PosReportsController extends Controller
{
    protected $reportService;

    public function __construct(PosReportService $reportService)
    {
        $this->reportService = $reportService;
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!in_array(Auth::user()->user_type, ['cashier', 'supervisor', 'manager', 'admin'])) {
                abort(403, 'Unauthorized');
            }
            return $next($request);
        });
    }

    /**
     * Show reports dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get quick stats
        $todayStats = $this->reportService->getDailyStats(now()->toDateString(), $user->id);
        $weekStats = $this->reportService->getWeeklyStats(now()->startOfWeek(), now()->endOfWeek(), $user->id);
        $monthStats = $this->reportService->getMonthlyStats(now()->year, now()->month, $user->id);

        return view('pos.reports.index', compact('todayStats', 'weekStats', 'monthStats'));
    }

    /**
     * Sales invoices listing.
     */
    public function salesInvoices(Request $request)
    {
        $user = Auth::user();
        
        // Build query
        $query = PosSale::with(['items', 'customer', 'cashier'])
            ->where('status', 'completed')
            ->where('is_refund', false);

        // Filter by cashier if not admin/manager
        if (!in_array($user->user_type, ['manager', 'admin'])) {
            $query->where('cashier_id', $user->id);
        }

        // Apply filters
        if ($request->filled('date_from')) {
            $query->whereDate('sale_date', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('sale_date', '<=', $request->date_to);
        }
        
        if ($request->filled('cashier_id')) {
            $query->where('cashier_id', $request->cashier_id);
        }
        
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }
        
        if ($request->filled('min_amount')) {
            $query->where('total_amount', '>=', $request->min_amount);
        }
        
        if ($request->filled('max_amount')) {
            $query->where('total_amount', '<=', $request->max_amount);
        }

        // Sort and paginate
        $sortBy = $request->get('sort_by', 'sale_date');
        $sortDirection = $request->get('sort_direction', 'desc');
        
        $sales = $query->orderBy($sortBy, $sortDirection)
                      ->paginate(20)
                      ->appends($request->query());

        // Get filter options
        $cashiers = \App\Models\User::whereIn('user_type', ['cashier', 'supervisor', 'manager', 'admin'])
                                   ->select('id', 'name')
                                   ->get();
        
        $customers = \App\Models\Customer::select('id', 'name')->get();

        return view('pos.reports.sales-invoices', compact('sales', 'cashiers', 'customers'));
    }

    /**
     * Daily sales report.
     */
    public function dailySales(Request $request)
    {
        $request->validate([
            'date' => 'nullable|date',
            'cashier_id' => 'nullable|exists:users,id'
        ]);

        $date = $request->get('date', now()->toDateString());
        $cashierId = $request->get('cashier_id');
        
        // If not manager/admin, restrict to own sales
        if (!in_array(Auth::user()->user_type, ['manager', 'admin'])) {
            $cashierId = Auth::id();
        }

        $report = $this->reportService->getDailySalesReport($date, $cashierId);

        if ($request->expectsJson()) {
            return response()->json($report);
        }

        return view('pos.reports.daily-sales', compact('report', 'date', 'cashierId'));
    }

    /**
     * Sales summary report.
     */
    public function salesSummary(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'group_by' => 'nullable|in:day,week,month',
            'cashier_id' => 'nullable|exists:users,id'
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $groupBy = $request->get('group_by', 'day');
        $cashierId = $request->get('cashier_id');

        // Restrict to own sales if not manager/admin
        if (!in_array(Auth::user()->user_type, ['manager', 'admin'])) {
            $cashierId = Auth::id();
        }

        $report = $this->reportService->getSalesSummaryReport($startDate, $endDate, $groupBy, $cashierId);

        if ($request->expectsJson()) {
            return response()->json($report);
        }

        return view('pos.reports.sales-summary', compact('report', 'startDate', 'endDate', 'groupBy', 'cashierId'));
    }

    /**
     * Product sales report.
     */
    public function productSales(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'product_id' => 'nullable|exists:products,id',
            'category' => 'nullable|string',
            'limit' => 'nullable|integer|min:1|max:100'
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $productId = $request->get('product_id');
        $category = $request->get('category');
        $limit = $request->get('limit', 20);

        $report = $this->reportService->getProductSalesReport($startDate, $endDate, $productId, $category, $limit);

        if ($request->expectsJson()) {
            return response()->json($report);
        }

        return view('pos.reports.product-sales', compact('report', 'startDate', 'endDate', 'productId', 'category', 'limit'));
    }

    /**
     * Payment method analysis.
     */
    public function paymentMethods(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'cashier_id' => 'nullable|exists:users,id'
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $cashierId = $request->get('cashier_id');

        // Restrict to own sales if not manager/admin
        if (!in_array(Auth::user()->user_type, ['manager', 'admin'])) {
            $cashierId = Auth::id();
        }

        $report = $this->reportService->getPaymentMethodsReport($startDate, $endDate, $cashierId);

        if ($request->expectsJson()) {
            return response()->json($report);
        }

        return view('pos.reports.payment-methods', compact('report', 'startDate', 'endDate', 'cashierId'));
    }

    /**
     * Hourly sales analysis.
     */
    public function hourlySales(Request $request)
    {
        $request->validate([
            'date' => 'nullable|date',
            'cashier_id' => 'nullable|exists:users,id'
        ]);

        $date = $request->get('date', now()->toDateString());
        $cashierId = $request->get('cashier_id');

        // Restrict to own sales if not manager/admin
        if (!in_array(Auth::user()->user_type, ['manager', 'admin'])) {
            $cashierId = Auth::id();
        }

        $report = $this->reportService->getHourlySalesReport($date, $cashierId);

        if ($request->expectsJson()) {
            return response()->json($report);
        }

        return view('pos.reports.hourly-sales', compact('report', 'date', 'cashierId'));
    }

    /**
     * Customer analysis report.
     */
    public function customerAnalysis(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'limit' => 'nullable|integer|min:1|max:100'
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $limit = $request->get('limit', 20);

        $report = $this->reportService->getCustomerAnalysisReport($startDate, $endDate, $limit);

        if ($request->expectsJson()) {
            return response()->json($report);
        }

        return view('pos.reports.customer-analysis', compact('report', 'startDate', 'endDate', 'limit'));
    }

    /**
     * Shift performance report.
     */
    public function shiftPerformance(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'cashier_id' => 'nullable|exists:users,id'
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $cashierId = $request->get('cashier_id');

        // Restrict to own shifts if not manager/admin
        if (!in_array(Auth::user()->user_type, ['manager', 'admin'])) {
            $cashierId = Auth::id();
        }

        $report = $this->reportService->getShiftPerformanceReport($startDate, $endDate, $cashierId);

        if ($request->expectsJson()) {
            return response()->json($report);
        }

        return view('pos.reports.shift-performance', compact('report', 'startDate', 'endDate', 'cashierId'));
    }

    /**
     * Profit analysis report.
     */
    public function profitAnalysis(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'group_by' => 'nullable|in:product,category,day'
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $groupBy = $request->get('group_by', 'product');

        $report = $this->reportService->getProfitAnalysisReport($startDate, $endDate, $groupBy);

        if ($request->expectsJson()) {
            return response()->json($report);
        }

        return view('pos.reports.profit-analysis', compact('report', 'startDate', 'endDate', 'groupBy'));
    }

    /**
     * Export daily sales report to PDF.
     */
    public function exportDailySalesPdf(Request $request)
    {
        $date = $request->get('date', now()->toDateString());
        $cashierId = $request->get('cashier_id');

        // Restrict to own sales if not manager/admin
        if (!in_array(Auth::user()->user_type, ['manager', 'admin'])) {
            $cashierId = Auth::id();
        }

        $report = $this->reportService->getDailySalesReport($date, $cashierId);

        $pdf = Pdf::loadView('pos.reports.pdf.daily-sales', compact('report', 'date'));
        
        $filename = "daily-sales-report-{$date}.pdf";
        
        return $pdf->download($filename);
    }

    /**
     * Export sales summary report to PDF.
     */
    public function exportSalesSummaryPdf(Request $request)
    {
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $groupBy = $request->get('group_by', 'day');
        $cashierId = $request->get('cashier_id');

        // Restrict to own sales if not manager/admin
        if (!in_array(Auth::user()->user_type, ['manager', 'admin'])) {
            $cashierId = Auth::id();
        }

        $report = $this->reportService->getSalesSummaryReport($startDate, $endDate, $groupBy, $cashierId);

        $pdf = Pdf::loadView('pos.reports.pdf.sales-summary', compact('report', 'startDate', 'endDate', 'groupBy'));
        
        $filename = "sales-summary-{$startDate->format('Y-m-d')}-to-{$endDate->format('Y-m-d')}.pdf";
        
        return $pdf->download($filename);
    }

    /**
     * Export product sales report to Excel.
     */
    public function exportProductSalesExcel(Request $request)
    {
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $productId = $request->get('product_id');
        $category = $request->get('category');

        $report = $this->reportService->getProductSalesReport($startDate, $endDate, $productId, $category, null);

        // Use Excel export (would need to implement with maatwebsite/excel)
        $filename = "product-sales-{$startDate->format('Y-m-d')}-to-{$endDate->format('Y-m-d')}.xlsx";
        
        // For now, return JSON data
        return response()->json($report)
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    /**
     * Dashboard API data.
     */
    public function dashboardData(Request $request)
    {
        $period = $request->get('period', 'today'); // today, week, month
        $user = Auth::user();
        $cashierId = in_array($user->user_type, ['manager', 'admin']) ? null : $user->id;

        $data = [];

        switch ($period) {
            case 'today':
                $data = $this->reportService->getDailyStats(now()->toDateString(), $cashierId);
                break;
            case 'week':
                $data = $this->reportService->getWeeklyStats(now()->startOfWeek(), now()->endOfWeek(), $cashierId);
                break;
            case 'month':
                $data = $this->reportService->getMonthlyStats(now()->year, now()->month, $cashierId);
                break;
        }

        return response()->json($data);
    }

    /**
     * Real-time sales chart data.
     */
    public function salesChartData(Request $request)
    {
        $type = $request->get('type', 'hourly'); // hourly, daily, weekly
        $cashierId = in_array(Auth::user()->user_type, ['manager', 'admin']) ? null : Auth::id();

        $chartData = $this->reportService->getSalesChartData($type, $cashierId);

        return response()->json($chartData);
    }

    /**
     * Top products API.
     */
    public function topProducts(Request $request)
    {
        $limit = $request->get('limit', 10);
        $period = $request->get('period', 'week'); // day, week, month
        
        $topProducts = $this->reportService->getTopProducts($limit, $period);

        return response()->json($topProducts);
    }
}
