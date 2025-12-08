<?php

namespace App\Http\Controllers;

use App\Models\JobCard;
use App\Models\Employee;
use App\Models\Product;
use App\Models\Attendance;
use App\Models\Customer;
use App\Models\Invoice;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\Response;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReportsController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Display the reports index page.
     */
    public function index(): View
    {
        $stats = [
            'total_jobs_today' => JobCard::whereDate('created_at', today())->count(),
            'total_sales_today' => JobCard::whereDate('created_at', today())->sum('total_amount'),
            'total_customers' => Customer::count(),
            'total_employees' => Employee::where('status', 'active')->count(),
            'low_stock_items' => Product::where('current_stock', '<=', 'reorder_level')->count(),
            'pending_job_cards' => JobCard::where('status', 'pending')->count(),
        ];

        return view('reports.index', compact('stats'));
    }

    /**
     * Generate daily jobs report.
     */
    public function dailyJobs(Request $request)
    {
        $date = $request->input('date', today());

        $jobCards = JobCard::with(['customer', 'vehicle', 'items.serviceType'])
            ->whereDate('created_at', $date)
            ->orderBy('created_at')
            ->get();

        $summary = [
            'total_jobs' => $jobCards->count(),
            'total_revenue' => $jobCards->sum('total_amount'),
            'completed_jobs' => $jobCards->where('status', 'completed')->count(),
            'pending_jobs' => $jobCards->where('status', 'pending')->count(),
            'in_progress_jobs' => $jobCards->where('status', 'in_progress')->count(),
        ];

        if ($request->input('format') === 'pdf') {
            $pdf = Pdf::loadView('reports.daily-jobs-pdf', [
                'jobCards' => $jobCards,
                'summary' => $summary,
                'date' => $date
            ]);
            return $pdf->download('daily-jobs-' . $date . '.pdf');
        }

        if ($request->input('format') === 'excel') {
            // Implement Excel export
            return $this->exportDailyJobsExcel($jobCards, $date);
        }

        return view('reports.daily-jobs', compact('jobCards', 'summary', 'date'));
    }

    /**
     * Generate monthly sales report.
     */
    public function monthlySales(Request $request)
    {
        $month = $request->input('month', now()->format('Y-m'));
        $startDate = \Carbon\Carbon::parse($month . '-01');
        $endDate = $startDate->copy()->endOfMonth();

        $salesData = JobCard::with(['customer'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->orderBy('created_at')
            ->get();

        $dailySales = $salesData->groupBy(function($item) {
            return $item->created_at->format('Y-m-d');
        })->map(function($items) {
            return [
                'count' => $items->count(),
                'total' => $items->sum('total_amount')
            ];
        });

        $summary = [
            'total_jobs' => $salesData->count(),
            'total_revenue' => $salesData->sum('total_amount'),
            'average_job_value' => $salesData->count() > 0 ? $salesData->sum('total_amount') / $salesData->count() : 0,
            'days_with_sales' => $dailySales->count(),
        ];

        if ($request->input('format') === 'pdf') {
            $pdf = Pdf::loadView('reports.monthly-sales-pdf', [
                'salesData' => $salesData,
                'dailySales' => $dailySales,
                'summary' => $summary,
                'month' => $month
            ]);
            return $pdf->download('monthly-sales-' . $month . '.pdf');
        }

        return view('reports.monthly-sales', compact('salesData', 'dailySales', 'summary', 'month'));
    }

    /**
     * Generate inventory report.
     */
    public function inventory(Request $request)
    {
        $products = Product::with(['supplier'])
            ->when($request->input('category'), function($query, $category) {
                return $query->where('category', $category);
            })
            ->when($request->input('low_stock'), function($query) {
                return $query->whereColumn('current_stock', '<=', 'reorder_level');
            })
            ->orderBy('name')
            ->get();

        $summary = [
            'total_products' => $products->count(),
            'total_value' => $products->sum(function($product) {
                return $product->current_stock * $product->cost_price;
            }),
            'low_stock_items' => $products->where('current_stock', '<=', 'reorder_level')->count(),
            'out_of_stock' => $products->where('current_stock', 0)->count(),
        ];

        $categories = Product::distinct('category')->pluck('category')->filter();

        if ($request->input('format') === 'pdf') {
            $pdf = Pdf::loadView('reports.inventory-pdf', [
                'products' => $products,
                'summary' => $summary
            ]);
            return $pdf->download('inventory-report-' . now()->format('Y-m-d') . '.pdf');
        }

        return view('reports.inventory', compact('products', 'summary', 'categories'));
    }

    /**
     * Generate employee performance report.
     */
    public function employeePerformance(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth());
        $endDate = $request->input('end_date', now()->endOfMonth());

        $employees = Employee::with(['attendances' => function($query) use ($startDate, $endDate) {
            $query->whereBetween('attendance_date', [$startDate, $endDate]);
        }, 'payrolls' => function($query) use ($startDate, $endDate) {
            $query->whereBetween('pay_period_start', [$startDate, $endDate]);
        }])->where('status', 'active')->get();

        $performanceData = $employees->map(function($employee) use ($startDate, $endDate) {
            $attendanceRecords = $employee->attendances;
            $totalDays = \Carbon\Carbon::parse($startDate)->diffInDays(\Carbon\Carbon::parse($endDate)) + 1;

            return [
                'employee' => $employee,
                'total_days' => $totalDays,
                'present_days' => $attendanceRecords->where('status', 'present')->count(),
                'absent_days' => $attendanceRecords->where('status', 'absent')->count(),
                'late_days' => $attendanceRecords->where('late_minutes', '>', 0)->count(),
                'total_hours' => $attendanceRecords->sum('regular_hours'),
                'overtime_hours' => $attendanceRecords->sum('overtime_hours'),
                'attendance_percentage' => $totalDays > 0 ?
                    ($attendanceRecords->whereIn('status', ['present', 'half_day'])->count() / $totalDays) * 100 : 0
            ];
        });

        if ($request->input('format') === 'pdf') {
            $pdf = Pdf::loadView('reports.employee-performance-pdf', [
                'performanceData' => $performanceData,
                'startDate' => $startDate,
                'endDate' => $endDate
            ]);
            return $pdf->download('employee-performance-' . now()->format('Y-m-d') . '.pdf');
        }

        return view('reports.employee-performance', compact('performanceData', 'startDate', 'endDate'));
    }

    /**
     * Generate attendance report.
     */
    public function attendance(Request $request)
    {
        $validated = $request->validate([
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
            'employee_id' => 'nullable|exists:employees,id',
            'format' => 'required|in:pdf,excel'
        ]);

        $query = Attendance::with(['employee'])
            ->whereBetween('attendance_date', [$validated['date_from'], $validated['date_to']]);

        if ($validated['employee_id']) {
            $query->where('employee_id', $validated['employee_id']);
        }

        $attendanceRecords = $query->orderBy('attendance_date')->get();

        $summary = [
            'total_records' => $attendanceRecords->count(),
            'present_count' => $attendanceRecords->where('status', 'present')->count(),
            'absent_count' => $attendanceRecords->where('status', 'absent')->count(),
            'late_count' => $attendanceRecords->where('late_minutes', '>', 0)->count(),
            'total_hours' => $attendanceRecords->sum('regular_hours'),
            'overtime_hours' => $attendanceRecords->sum('overtime_hours'),
        ];

        if ($validated['format'] === 'pdf') {
            $pdf = Pdf::loadView('reports.attendance-pdf', [
                'attendanceRecords' => $attendanceRecords,
                'summary' => $summary,
                'dateFrom' => $validated['date_from'],
                'dateTo' => $validated['date_to']
            ]);
            return $pdf->download('attendance-report-' . $validated['date_from'] . '-to-' . $validated['date_to'] . '.pdf');
        }

        // Excel export would be implemented here
        return $this->exportAttendanceExcel($attendanceRecords, $validated['date_from'], $validated['date_to']);
    }

    /**
     * Generate customer analysis report.
     */
    public function customerAnalysis(Request $request)
    {
        $customers = Customer::with(['jobCards' => function($query) {
            $query->where('status', 'completed');
        }, 'vehicles'])->get();

        $customerData = $customers->map(function($customer) {
            $jobCards = $customer->jobCards;
            return [
                'customer' => $customer,
                'total_jobs' => $jobCards->count(),
                'total_spent' => $jobCards->sum('total_amount'),
                'average_job_value' => $jobCards->count() > 0 ? $jobCards->sum('total_amount') / $jobCards->count() : 0,
                'last_visit' => $jobCards->max('created_at'),
                'vehicles_count' => $customer->vehicles->count(),
            ];
        })->sortByDesc('total_spent');

        $summary = [
            'total_customers' => $customers->count(),
            'active_customers' => $customerData->where('total_jobs', '>', 0)->count(),
            'total_revenue' => $customerData->sum('total_spent'),
            'average_customer_value' => $customers->count() > 0 ? $customerData->sum('total_spent') / $customers->count() : 0,
        ];

        if ($request->input('format') === 'pdf') {
            $pdf = Pdf::loadView('reports.customer-analysis-pdf', [
                'customerData' => $customerData,
                'summary' => $summary
            ]);
            return $pdf->download('customer-analysis-' . now()->format('Y-m-d') . '.pdf');
        }

        return view('reports.customer-analysis', compact('customerData', 'summary'));
    }

    /**
     * Export daily jobs to Excel.
     */
    private function exportDailyJobsExcel($jobCards, $date)
    {
        // Implementation would use Laravel Excel package
        // This is a placeholder for the actual implementation
        return response()->json(['message' => 'Excel export not yet implemented']);
    }

    /**
     * Export attendance to Excel.
     */
    private function exportAttendanceExcel($attendanceRecords, $dateFrom, $dateTo)
    {
        // Implementation would use Laravel Excel package
        // This is a placeholder for the actual implementation
        return response()->json(['message' => 'Excel export not yet implemented']);
    }
}
