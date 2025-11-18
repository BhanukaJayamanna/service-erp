<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\JobCard;
use App\Models\Customer;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Carbon\Carbon;


class ReportService
{
    /**
     * Generate inventory stock usage report
     */
    public function generateStockUsageReport(Carbon $startDate, Carbon $endDate, array $filters = []): array
    {
        $query = StockMovement::with(['product'])
            ->whereBetween('recorded_at', [$startDate, $endDate]);
        
        // Apply filters
        if (isset($filters['product_category'])) {
            $query->whereHas('product', function($q) use ($filters) {
                $q->where('category', $filters['product_category']);
            });
        }
        
        if (isset($filters['movement_type'])) {
            $query->where('type', $filters['movement_type']);
        }
        
        $movements = $query->orderBy('recorded_at', 'desc')->get();
        
        // Aggregate data
        $summary = [
            'total_inward' => $movements->where('type', 'inward')->sum('quantity'),
            'total_outward' => $movements->where('type', 'outward')->sum('quantity'),
            'total_inward_value' => $movements->where('type', 'inward')->sum('total_cost'),
            'total_outward_value' => $movements->where('type', 'outward')->sum('total_cost'),
        ];
        
        // Product-wise summary
        $productSummary = $movements->groupBy('product_id')->map(function($group) {
            $product = $group->first()->product;
            return [
                'product_name' => $product->name,
                'product_code' => $product->code,
                'total_inward' => $group->where('type', 'inward')->sum('quantity'),
                'total_outward' => $group->where('type', 'outward')->sum('quantity'),
                'net_movement' => $group->where('type', 'inward')->sum('quantity') - $group->where('type', 'outward')->sum('quantity'),
                'total_value' => $group->sum('total_cost'),
            ];
        });
        
        // Category-wise summary
        $categorySummary = $movements->groupBy('product.category')->map(function($group, $category) {
            return [
                'category' => $category,
                'total_inward' => $group->where('type', 'inward')->sum('quantity'),
                'total_outward' => $group->where('type', 'outward')->sum('quantity'),
                'total_value' => $group->sum('total_cost'),
                'product_count' => $group->pluck('product_id')->unique()->count(),
            ];
        });
        
        return [
            'period' => [
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
            ],
            'summary' => $summary,
            'product_summary' => $productSummary->values(),
            'category_summary' => $categorySummary->values(),
            'movements' => $movements,
            'total_transactions' => $movements->count(),
        ];
    }
    
    /**
     * Generate employee performance report
     */
    public function generateEmployeePerformanceReport(Carbon $startDate, Carbon $endDate, array $filters = []): array
    {
        $query = Employee::with(['attendances', 'jobCards']);
        
        // Apply filters
        if (isset($filters['department'])) {
            $query->where('department', $filters['department']);
        }
        
        if (isset($filters['designation'])) {
            $query->where('designation', $filters['designation']);
        }
        
        $employees = $query->where('status', 'active')->get();
        
        $performanceData = $employees->map(function($employee) use ($startDate, $endDate) {
            // Attendance metrics
            $attendances = $employee->attendances()
                ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                ->get();
            
            $totalDays = $startDate->diffInDays($endDate) + 1;
            $presentDays = $attendances->where('status', 'present')->count();
            $lateDays = $attendances->where('is_late', true)->count();
            $totalWorkingHours = $attendances->sum('total_hours');
            $overtimeHours = round($attendances->sum('overtime_minutes') / 60, 2);
            
            // Job card metrics
            $jobCards = $employee->jobCards()
                ->whereBetween('created_at', [$startDate, $endDate])
                ->get();
            
            $completedJobs = $jobCards->where('status', 'completed')->count();
            $avgCompletionTime = $jobCards->where('status', 'completed')->avg('total_hours') ?? 0;
            $totalRevenue = $jobCards->where('status', 'completed')->sum('total_amount');
            
            // Customer satisfaction (if feedback exists)
            $avgRating = $jobCards->whereNotNull('customer_rating')->avg('customer_rating') ?? 0;
            
            return [
                'employee_id' => $employee->id,
                'employee_name' => $employee->name,
                'employee_code' => $employee->employee_code,
                'department' => $employee->department,
                'designation' => $employee->designation,
                'attendance' => [
                    'total_days' => $totalDays,
                    'present_days' => $presentDays,
                    'absent_days' => $totalDays - $presentDays,
                    'late_days' => $lateDays,
                    'attendance_percentage' => $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0,
                    'total_working_hours' => $totalWorkingHours,
                    'overtime_hours' => $overtimeHours,
                ],
                'performance' => [
                    'jobs_assigned' => $jobCards->count(),
                    'jobs_completed' => $completedJobs,
                    'completion_rate' => $jobCards->count() > 0 ? round(($completedJobs / $jobCards->count()) * 100, 2) : 0,
                    'avg_completion_time' => round($avgCompletionTime, 2),
                    'total_revenue' => $totalRevenue,
                    'avg_customer_rating' => round($avgRating, 2),
                ],
                'productivity_score' => $this->calculateProductivityScore($presentDays, $totalDays, $completedJobs, $jobCards->count(), $avgRating),
            ];
        });
        
        // Department-wise summary
        $departmentSummary = collect();
        foreach ($performanceData->groupBy('department') as $department => $employees) {
            $attendanceSum = 0;
            $completionSum = 0;
            $revenueSum = 0;
            $productivitySum = 0;
            $count = count($employees);
            
            foreach ($employees as $employee) {
                $attendanceSum += $employee['attendance']['attendance_percentage'];
                $completionSum += $employee['performance']['completion_rate'];
                $revenueSum += $employee['performance']['total_revenue'];
                $productivitySum += $employee['productivity_score'];
            }
            
            $departmentSummary->push([
                'department' => $department,
                'employee_count' => $count,
                'avg_attendance' => $count > 0 ? round($attendanceSum / $count, 2) : 0,
                'avg_completion_rate' => $count > 0 ? round($completionSum / $count, 2) : 0,
                'total_revenue' => $revenueSum,
                'avg_productivity_score' => $count > 0 ? round($productivitySum / $count, 2) : 0,
            ]);
        }
        
        return [
            'period' => [
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
            ],
            'employee_performance' => $performanceData->values(),
            'department_summary' => $departmentSummary->values(),
            'overall_metrics' => [
                'total_employees' => $employees->count(),
                'avg_attendance' => round($performanceData->avg('attendance.attendance_percentage'), 2),
                'avg_productivity' => round($performanceData->avg('productivity_score'), 2),
                'total_revenue' => $performanceData->sum('performance.total_revenue'),
            ],
        ];
    }
    
    /**
     * Generate sales and revenue report
     */
    public function generateSalesReport(Carbon $startDate, Carbon $endDate, array $filters = []): array
    {
        // Job cards (service revenue)
        $jobCardQuery = JobCard::with(['customer', 'vehicle', 'employee'])
            ->whereBetween('created_at', [$startDate, $endDate]);
        
        if (isset($filters['service_type'])) {
            $jobCardQuery->where('service_type', $filters['service_type']);
        }
        
        $jobCards = $jobCardQuery->get();
        
        // Direct sales (if exists)
        $salesQuery = DB::table('sales')
            ->whereBetween('sale_date', [$startDate, $endDate]);
        
        if (isset($filters['sale_type'])) {
            $salesQuery->where('type', $filters['sale_type']);
        }
        
        $sales = collect(); // Placeholder for actual sales data
        
        // Service revenue analysis
        $serviceRevenue = [
            'total_jobs' => $jobCards->count(),
            'completed_jobs' => $jobCards->where('status', 'completed')->count(),
            'service_revenue' => $jobCards->where('status', 'completed')->sum('service_cost'),
            'material_revenue' => $jobCards->where('status', 'completed')->sum('material_cost'),
            'total_revenue' => $jobCards->where('status', 'completed')->sum('total_amount'),
            'avg_job_value' => $jobCards->where('status', 'completed')->avg('total_amount') ?? 0,
        ];
        
        // Customer analysis
        $customerAnalysis = $jobCards->groupBy('customer_id')->map(function($group) {
            $customer = $group->first()->customer;
            return [
                'customer_name' => $customer->name,
                'customer_phone' => $customer->phone,
                'total_jobs' => $group->count(),
                'total_spent' => $group->where('status', 'completed')->sum('total_amount'),
                'avg_job_value' => $group->where('status', 'completed')->avg('total_amount') ?? 0,
                'last_visit' => $group->max('created_at'),
            ];
        })->sortByDesc('total_spent');
        
        // Service type analysis
        $serviceTypeAnalysis = $jobCards->groupBy('service_type')->map(function($group, $serviceType) {
            return [
                'service_type' => $serviceType,
                'job_count' => $group->count(),
                'completed_jobs' => $group->where('status', 'completed')->count(),
                'total_revenue' => $group->where('status', 'completed')->sum('total_amount'),
                'avg_revenue' => $group->where('status', 'completed')->avg('total_amount') ?? 0,
            ];
        });
        
        // Monthly trend
        $monthlyTrend = $jobCards->groupBy(function($item) {
            return $item->created_at->format('Y-m');
        })->map(function($group, $month) {
            return [
                'month' => $month,
                'job_count' => $group->count(),
                'revenue' => $group->where('status', 'completed')->sum('total_amount'),
                'avg_job_value' => $group->where('status', 'completed')->avg('total_amount') ?? 0,
            ];
        });
        
        return [
            'period' => [
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
            ],
            'service_revenue' => $serviceRevenue,
            'customer_analysis' => $customerAnalysis->take(10)->values(), // Top 10 customers
            'service_type_analysis' => $serviceTypeAnalysis->values(),
            'monthly_trend' => $monthlyTrend->values(),
            'job_cards' => $jobCards,
        ];
    }
    
    /**
     * Generate comprehensive dashboard report
     */
    public function generateDashboardReport(): array
    {
        $today = now();
        $currentMonth = $today->startOfMonth();
        $lastMonth = $today->copy()->subMonth()->startOfMonth();
        
        // Today's metrics
        $todayMetrics = [
            'jobs_created' => JobCard::whereDate('created_at', $today)->count(),
            'jobs_completed' => JobCard::whereDate('updated_at', $today)->where('status', 'completed')->count(),
            'revenue_today' => JobCard::whereDate('updated_at', $today)->where('status', 'completed')->sum('total_amount'),
            'employees_present' => Attendance::whereDate('date', $today)->where('status', 'present')->count(),
        ];
        
        // Current month vs last month
        $currentMonthMetrics = [
            'jobs_created' => JobCard::whereDate('created_at', '>=', $currentMonth)->count(),
            'jobs_completed' => JobCard::where('status', 'completed')->whereDate('updated_at', '>=', $currentMonth)->count(),
            'revenue' => JobCard::where('status', 'completed')->whereDate('updated_at', '>=', $currentMonth)->sum('total_amount'),
        ];
        
        $lastMonthMetrics = [
            'jobs_created' => JobCard::whereBetween('created_at', [$lastMonth, $currentMonth])->count(),
            'jobs_completed' => JobCard::where('status', 'completed')->whereBetween('updated_at', [$lastMonth, $currentMonth])->count(),
            'revenue' => JobCard::where('status', 'completed')->whereBetween('updated_at', [$lastMonth, $currentMonth])->sum('total_amount'),
        ];
        
        // Low stock alerts
        $lowStockProducts = Product::where('current_stock', '<=', DB::raw('minimum_stock_level'))
            ->where('status', 'active')
            ->orderBy('current_stock')
            ->limit(10)
            ->get();
        
        // Pending jobs
        $pendingJobs = JobCard::whereIn('status', ['pending', 'in_progress'])
            ->with(['customer', 'vehicle', 'employee'])
            ->orderBy('created_at')
            ->limit(5)
            ->get();
        
        // Recent customers
        $recentCustomers = Customer::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return [
            'today' => $todayMetrics,
            'current_month' => $currentMonthMetrics,
            'last_month' => $lastMonthMetrics,
            'growth_rates' => [
                'jobs' => $this->calculateGrowthRate($currentMonthMetrics['jobs_created'], $lastMonthMetrics['jobs_created']),
                'completion' => $this->calculateGrowthRate($currentMonthMetrics['jobs_completed'], $lastMonthMetrics['jobs_completed']),
                'revenue' => $this->calculateGrowthRate($currentMonthMetrics['revenue'], $lastMonthMetrics['revenue']),
            ],
            'alerts' => [
                'low_stock_count' => $lowStockProducts->count(),
                'pending_jobs_count' => $pendingJobs->count(),
                'overdue_jobs_count' => JobCard::where('expected_delivery', '<', now())->whereIn('status', ['pending', 'in_progress'])->count(),
            ],
            'low_stock_products' => $lowStockProducts,
            'pending_jobs' => $pendingJobs,
            'recent_customers' => $recentCustomers,
        ];
    }
    
    /**
     * Export report to PDF
     */
    public function exportToPdf(string $reportType, array $data, array $options = []): string
    {
        $fileName = $reportType . '_report_' . now()->format('Y_m_d_H_i_s') . '.pdf';
        
        // Placeholder for PDF export - requires PDF library installation
        // Example: composer require barryvdh/laravel-dompdf
        
        // For now, return filename as placeholder
        $filePath = storage_path('app/public/reports/' . $fileName);
        
        // Create directory if it doesn't exist
        if (!file_exists(dirname($filePath))) {
            mkdir(dirname($filePath), 0755, true);
        }
        
        // Create placeholder file
        file_put_contents($filePath, 'PDF report placeholder - install PDF library to enable export');
        
        return $fileName;
    }
    
    /**
     * Export report to Excel
     */
    public function exportToExcel(string $reportType, array $data): string
    {
        // Implementation depends on Laravel Excel package
        $fileName = $reportType . '_report_' . now()->format('Y_m_d_H_i_s') . '.xlsx';
        
        // Placeholder for Excel export logic
        // This would use Laravel Excel or similar package
        
        return $fileName;
    }
    
    /**
     * Calculate productivity score
     */
    private function calculateProductivityScore(int $presentDays, int $totalDays, int $completedJobs, int $totalJobs, float $avgRating): float
    {
        $attendanceScore = $totalDays > 0 ? ($presentDays / $totalDays) * 40 : 0;
        $completionScore = $totalJobs > 0 ? ($completedJobs / $totalJobs) * 40 : 0;
        $qualityScore = $avgRating > 0 ? ($avgRating / 5) * 20 : 0;
        
        return round($attendanceScore + $completionScore + $qualityScore, 2);
    }
    
    /**
     * Calculate growth rate percentage
     */
    private function calculateGrowthRate(float $current, float $previous): float
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }
        
        return round((($current - $previous) / $previous) * 100, 2);
    }
}