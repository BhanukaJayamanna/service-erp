<?php

namespace App\Services;

use App\Models\PosSale;
use App\Models\PosSaleItem;
use App\Models\PosShift;
use App\Models\Product;
use App\Models\Customer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PosReportService
{
    /**
     * Get daily statistics.
     */
    public function getDailyStats(string $date, ?int $cashierId = null): array
    {
        $query = PosSale::whereDate('sale_date', $date)
            ->where('status', 'completed');

        if ($cashierId) {
            $query->where('cashier_id', $cashierId);
        }

        $sales = $query->get();
        $completedSales = $sales->where('is_refund', false);
        $refunds = $sales->where('is_refund', true);

        return [
            'date' => $date,
            'total_sales' => $completedSales->sum('total_amount'),
            'total_refunds' => $refunds->sum('total_amount'),
            'net_sales' => $completedSales->sum('total_amount') - $refunds->sum('total_amount'),
            'transaction_count' => $completedSales->count(),
            'refund_count' => $refunds->count(),
            'average_transaction' => $completedSales->count() > 0 ? $completedSales->avg('total_amount') : 0,
            'items_sold' => $completedSales->sum(function ($sale) {
                return $sale->items->sum('quantity');
            }),
            'payment_breakdown' => $this->getPaymentBreakdown($completedSales),
            'hourly_breakdown' => $this->getHourlyBreakdown($completedSales)
        ];
    }

    /**
     * Get weekly statistics.
     */
    public function getWeeklyStats(Carbon $startDate, Carbon $endDate, ?int $cashierId = null): array
    {
        $query = PosSale::whereBetween('sale_date', [$startDate, $endDate])
            ->where('status', 'completed');

        if ($cashierId) {
            $query->where('cashier_id', $cashierId);
        }

        $sales = $query->get();
        $completedSales = $sales->where('is_refund', false);
        $refunds = $sales->where('is_refund', true);

        return [
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'total_sales' => $completedSales->sum('total_amount'),
            'total_refunds' => $refunds->sum('total_amount'),
            'net_sales' => $completedSales->sum('total_amount') - $refunds->sum('total_amount'),
            'transaction_count' => $completedSales->count(),
            'refund_count' => $refunds->count(),
            'average_transaction' => $completedSales->count() > 0 ? $completedSales->avg('total_amount') : 0,
            'items_sold' => $completedSales->sum(function ($sale) {
                return $sale->items->sum('quantity');
            }),
            'daily_breakdown' => $this->getDailyBreakdown($completedSales),
            'top_products' => $this->getTopProducts(10, 'custom', $startDate, $endDate)
        ];
    }

    /**
     * Get monthly statistics.
     */
    public function getMonthlyStats(int $year, int $month, ?int $cashierId = null): array
    {
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $query = PosSale::whereBetween('sale_date', [$startDate, $endDate])
            ->where('status', 'completed');

        if ($cashierId) {
            $query->where('cashier_id', $cashierId);
        }

        $sales = $query->get();
        $completedSales = $sales->where('is_refund', false);
        $refunds = $sales->where('is_refund', true);

        return [
            'year' => $year,
            'month' => $month,
            'month_name' => $startDate->format('F Y'),
            'total_sales' => $completedSales->sum('total_amount'),
            'total_refunds' => $refunds->sum('total_amount'),
            'net_sales' => $completedSales->sum('total_amount') - $refunds->sum('total_amount'),
            'transaction_count' => $completedSales->count(),
            'refund_count' => $refunds->count(),
            'average_transaction' => $completedSales->count() > 0 ? $completedSales->avg('total_amount') : 0,
            'items_sold' => $completedSales->sum(function ($sale) {
                return $sale->items->sum('quantity');
            }),
            'weekly_breakdown' => $this->getWeeklyBreakdown($completedSales),
            'top_customers' => $this->getTopCustomers(10, $startDate, $endDate)
        ];
    }

    /**
     * Get daily sales report.
     */
    public function getDailySalesReport(string $date, ?int $cashierId = null): array
    {
        $stats = $this->getDailyStats($date, $cashierId);
        
        $query = PosSale::with(['items.product', 'customer', 'cashier'])
            ->whereDate('sale_date', $date)
            ->where('status', 'completed');

        if ($cashierId) {
            $query->where('cashier_id', $cashierId);
        }

        $sales = $query->orderBy('sale_date', 'desc')->get();

        return [
            'stats' => $stats,
            'sales' => $sales,
            'cashier' => $cashierId ? User::find($cashierId) : null
        ];
    }

    /**
     * Get sales summary report.
     */
    public function getSalesSummaryReport(Carbon $startDate, Carbon $endDate, string $groupBy = 'day', ?int $cashierId = null): array
    {
        $query = PosSale::whereBetween('sale_date', [$startDate, $endDate])
            ->where('status', 'completed')
            ->where('is_refund', false);

        if ($cashierId) {
            $query->where('cashier_id', $cashierId);
        }

        $groupByField = match ($groupBy) {
            'week' => "YEARWEEK(sale_date)",
            'month' => "DATE_FORMAT(sale_date, '%Y-%m')",
            default => "DATE(sale_date)"
        };

        $summary = $query->selectRaw("
            {$groupByField} as period,
            COUNT(*) as transaction_count,
            SUM(total_amount) as total_sales,
            SUM(items.quantity) as items_sold,
            AVG(total_amount) as average_transaction
        ")
        ->join('pos_sale_items as items', 'pos_sales.id', '=', 'items.pos_sale_id')
        ->groupBy('period')
        ->orderBy('period')
        ->get();

        return [
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'group_by' => $groupBy,
            'summary' => $summary,
            'totals' => [
                'total_sales' => $summary->sum('total_sales'),
                'transaction_count' => $summary->sum('transaction_count'),
                'items_sold' => $summary->sum('items_sold'),
                'average_transaction' => $summary->avg('average_transaction')
            ]
        ];
    }

    /**
     * Get product sales report.
     */
    public function getProductSalesReport(Carbon $startDate, Carbon $endDate, ?int $productId = null, ?string $category = null, ?int $limit = 20): array
    {
        $query = PosSaleItem::with(['product', 'sale'])
            ->whereHas('sale', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('sale_date', [$startDate, $endDate])
                  ->where('status', 'completed')
                  ->where('is_refund', false);
            });

        if ($productId) {
            $query->where('product_id', $productId);
        }

        if ($category) {
            $query->whereHas('product', function ($q) use ($category) {
                $q->where('category', $category);
            });
        }

        $productSales = $query->selectRaw('
            product_id,
            product_name,
            SUM(quantity) as total_quantity,
            SUM(total_price) as total_revenue,
            AVG(unit_price) as average_price,
            COUNT(DISTINCT pos_sale_id) as transaction_count
        ')
        ->groupBy('product_id', 'product_name')
        ->orderBy('total_revenue', 'desc');

        if ($limit) {
            $productSales->limit($limit);
        }

        return [
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'product_id' => $productId,
            'category' => $category,
            'products' => $productSales->get()
        ];
    }

    /**
     * Get payment methods report.
     */
    public function getPaymentMethodsReport(Carbon $startDate, Carbon $endDate, ?int $cashierId = null): array
    {
        $query = PosSale::whereBetween('sale_date', [$startDate, $endDate])
            ->where('status', 'completed')
            ->where('is_refund', false);

        if ($cashierId) {
            $query->where('cashier_id', $cashierId);
        }

        $paymentMethods = $query->selectRaw('
            payment_method,
            COUNT(*) as transaction_count,
            SUM(total_amount) as total_amount,
            AVG(total_amount) as average_transaction
        ')
        ->groupBy('payment_method')
        ->orderBy('total_amount', 'desc')
        ->get();

        return [
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'payment_methods' => $paymentMethods,
            'total_transactions' => $paymentMethods->sum('transaction_count'),
            'total_amount' => $paymentMethods->sum('total_amount')
        ];
    }

    /**
     * Get hourly sales report.
     */
    public function getHourlySalesReport(string $date, ?int $cashierId = null): array
    {
        $query = PosSale::whereDate('sale_date', $date)
            ->where('status', 'completed')
            ->where('is_refund', false);

        if ($cashierId) {
            $query->where('cashier_id', $cashierId);
        }

        $hourlySales = $query->selectRaw('
            HOUR(sale_date) as hour,
            COUNT(*) as transaction_count,
            SUM(total_amount) as total_sales,
            AVG(total_amount) as average_transaction
        ')
        ->groupBy('hour')
        ->orderBy('hour')
        ->get();

        // Fill in missing hours with zero values
        $allHours = collect(range(0, 23))->map(function ($hour) use ($hourlySales) {
            $existing = $hourlySales->firstWhere('hour', $hour);
            return [
                'hour' => $hour,
                'hour_formatted' => sprintf('%02d:00', $hour),
                'transaction_count' => $existing ? $existing->transaction_count : 0,
                'total_sales' => $existing ? $existing->total_sales : 0,
                'average_transaction' => $existing ? $existing->average_transaction : 0
            ];
        });

        return [
            'date' => $date,
            'hourly_sales' => $allHours,
            'peak_hour' => $allHours->sortByDesc('total_sales')->first(),
            'busiest_hour' => $allHours->sortByDesc('transaction_count')->first()
        ];
    }

    /**
     * Get customer analysis report.
     */
    public function getCustomerAnalysisReport(Carbon $startDate, Carbon $endDate, int $limit = 20): array
    {
        $customers = PosSale::with('customer')
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->where('status', 'completed')
            ->where('is_refund', false)
            ->whereNotNull('customer_id')
            ->selectRaw('
                customer_id,
                COUNT(*) as visit_count,
                SUM(total_amount) as total_spent,
                AVG(total_amount) as average_order,
                MAX(sale_date) as last_visit
            ')
            ->groupBy('customer_id')
            ->orderBy('total_spent', 'desc')
            ->limit($limit)
            ->get();

        return [
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'customers' => $customers,
            'total_customers' => $customers->count(),
            'total_revenue' => $customers->sum('total_spent')
        ];
    }

    /**
     * Get shift performance report.
     */
    public function getShiftPerformanceReport(Carbon $startDate, Carbon $endDate, ?int $cashierId = null): array
    {
        $query = PosShift::with(['cashier', 'cashDrawer'])
            ->whereBetween('started_at', [$startDate, $endDate])
            ->where('status', 'ended');

        if ($cashierId) {
            $query->where('cashier_id', $cashierId);
        }

        $shifts = $query->get()->map(function ($shift) {
            return [
                'id' => $shift->id,
                'cashier' => $shift->cashier->name,
                'started_at' => $shift->started_at,
                'ended_at' => $shift->ended_at,
                'duration' => $shift->duration,
                'total_sales' => $shift->total_sales,
                'transaction_count' => $shift->transaction_count,
                'average_transaction' => $shift->average_transaction,
                'cash_variance' => $shift->cashDrawer->difference_amount ?? 0,
                'variance_status' => $shift->cashDrawer->getVarianceStatus() ?? 'unknown'
            ];
        });

        return [
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'shifts' => $shifts,
            'summary' => [
                'total_shifts' => $shifts->count(),
                'total_sales' => $shifts->sum('total_sales'),
                'total_transactions' => $shifts->sum('transaction_count'),
                'average_shift_duration' => $shifts->avg('duration'),
                'cash_variances' => $shifts->where('cash_variance', '!=', 0)->count()
            ]
        ];
    }

    /**
     * Get profit analysis report.
     */
    public function getProfitAnalysisReport(Carbon $startDate, Carbon $endDate, string $groupBy = 'product'): array
    {
        $saleItems = PosSaleItem::with(['product', 'sale'])
            ->whereHas('sale', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('sale_date', [$startDate, $endDate])
                  ->where('status', 'completed')
                  ->where('is_refund', false);
            })
            ->get();

        $profitData = $saleItems->groupBy(function ($item) use ($groupBy) {
            switch ($groupBy) {
                case 'category':
                    return $item->product->category ?? 'Uncategorized';
                case 'day':
                    return $item->sale->sale_date->toDateString();
                default: // product
                    return $item->product->name;
            }
        })->map(function ($items, $key) {
            $totalRevenue = $items->sum('total_price');
            $totalCost = $items->sum(function ($item) {
                return $item->product->cost_price * $item->quantity;
            });
            $totalProfit = $totalRevenue - $totalCost;
            $profitMargin = $totalRevenue > 0 ? ($totalProfit / $totalRevenue) * 100 : 0;

            return [
                'name' => $key,
                'revenue' => $totalRevenue,
                'cost' => $totalCost,
                'profit' => $totalProfit,
                'profit_margin' => $profitMargin,
                'quantity_sold' => $items->sum('quantity')
            ];
        })->sortByDesc('profit')->values();

        return [
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'group_by' => $groupBy,
            'profit_data' => $profitData,
            'summary' => [
                'total_revenue' => $profitData->sum('revenue'),
                'total_cost' => $profitData->sum('cost'),
                'total_profit' => $profitData->sum('profit'),
                'overall_margin' => $profitData->sum('revenue') > 0 ? 
                    ($profitData->sum('profit') / $profitData->sum('revenue')) * 100 : 0
            ]
        ];
    }

    /**
     * Get payment breakdown.
     */
    protected function getPaymentBreakdown($sales): array
    {
        return [
            'cash' => $sales->where('payment_method', 'cash')->sum('total_amount'),
            'card' => $sales->where('payment_method', 'card')->sum('total_amount'),
            'mobile_money' => $sales->where('payment_method', 'mobile_money')->sum('total_amount'),
            'bank_transfer' => $sales->where('payment_method', 'bank_transfer')->sum('total_amount'),
            'mixed' => $sales->where('payment_method', 'mixed')->sum('total_amount')
        ];
    }

    /**
     * Get hourly breakdown.
     */
    protected function getHourlyBreakdown($sales): array
    {
        return $sales->groupBy(function ($sale) {
            return $sale->sale_date->format('H');
        })->map(function ($hourlySales) {
            return [
                'count' => $hourlySales->count(),
                'total' => $hourlySales->sum('total_amount')
            ];
        })->toArray();
    }

    /**
     * Get daily breakdown.
     */
    protected function getDailyBreakdown($sales): array
    {
        return $sales->groupBy(function ($sale) {
            return $sale->sale_date->toDateString();
        })->map(function ($dailySales) {
            return [
                'count' => $dailySales->count(),
                'total' => $dailySales->sum('total_amount')
            ];
        })->toArray();
    }

    /**
     * Get weekly breakdown.
     */
    protected function getWeeklyBreakdown($sales): array
    {
        return $sales->groupBy(function ($sale) {
            return $sale->sale_date->format('W');
        })->map(function ($weeklySales) {
            return [
                'count' => $weeklySales->count(),
                'total' => $weeklySales->sum('total_amount')
            ];
        })->toArray();
    }

    /**
     * Get top products.
     */
    public function getTopProducts(int $limit, string $period = 'week', ?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        if (!$startDate || !$endDate) {
            switch ($period) {
                case 'day':
                    $startDate = now()->startOfDay();
                    $endDate = now()->endOfDay();
                    break;
                case 'month':
                    $startDate = now()->startOfMonth();
                    $endDate = now()->endOfMonth();
                    break;
                default: // week
                    $startDate = now()->startOfWeek();
                    $endDate = now()->endOfWeek();
                    break;
            }
        }

        return PosSaleItem::with('product')
            ->whereHas('sale', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('sale_date', [$startDate, $endDate])
                  ->where('status', 'completed')
                  ->where('is_refund', false);
            })
            ->selectRaw('
                product_id,
                product_name,
                SUM(quantity) as total_sold,
                SUM(total_price) as total_revenue
            ')
            ->groupBy('product_id', 'product_name')
            ->orderBy('total_sold', 'desc')
            ->limit($limit)
            ->get()
            ->toArray();
    }

    /**
     * Get top customers.
     */
    protected function getTopCustomers(int $limit, Carbon $startDate, Carbon $endDate): array
    {
        return PosSale::with('customer')
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->where('status', 'completed')
            ->where('is_refund', false)
            ->whereNotNull('customer_id')
            ->selectRaw('
                customer_id,
                SUM(total_amount) as total_spent,
                COUNT(*) as visit_count
            ')
            ->groupBy('customer_id')
            ->orderBy('total_spent', 'desc')
            ->limit($limit)
            ->get()
            ->toArray();
    }

    /**
     * Get sales chart data.
     */
    public function getSalesChartData(string $type = 'hourly', ?int $cashierId = null): array
    {
        switch ($type) {
            case 'daily':
                return $this->getDailyChartData($cashierId);
            case 'weekly':
                return $this->getWeeklyChartData($cashierId);
            default: // hourly
                return $this->getHourlyChartData($cashierId);
        }
    }

    /**
     * Get hourly chart data for today.
     */
    protected function getHourlyChartData(?int $cashierId = null): array
    {
        $data = $this->getHourlySalesReport(now()->toDateString(), $cashierId);
        
        return [
            'labels' => $data['hourly_sales']->pluck('hour_formatted'),
            'datasets' => [
                [
                    'label' => 'Sales',
                    'data' => $data['hourly_sales']->pluck('total_sales'),
                    'backgroundColor' => 'rgba(54, 162, 235, 0.2)',
                    'borderColor' => 'rgba(54, 162, 235, 1)'
                ]
            ]
        ];
    }

    /**
     * Get daily chart data for this week.
     */
    protected function getDailyChartData(?int $cashierId = null): array
    {
        $startDate = now()->startOfWeek();
        $endDate = now()->endOfWeek();
        
        $query = PosSale::whereBetween('sale_date', [$startDate, $endDate])
            ->where('status', 'completed')
            ->where('is_refund', false);

        if ($cashierId) {
            $query->where('cashier_id', $cashierId);
        }

        $dailySales = $query->selectRaw('
            DATE(sale_date) as date,
            SUM(total_amount) as total_sales
        ')
        ->groupBy('date')
        ->get()
        ->keyBy('date');

        $labels = [];
        $data = [];
        
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $labels[] = $date->format('M d');
            $data[] = $dailySales[$date->toDateString()]->total_sales ?? 0;
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Daily Sales',
                    'data' => $data,
                    'backgroundColor' => 'rgba(255, 99, 132, 0.2)',
                    'borderColor' => 'rgba(255, 99, 132, 1)'
                ]
            ]
        ];
    }

    /**
     * Get weekly chart data for this month.
     */
    protected function getWeeklyChartData(?int $cashierId = null): array
    {
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();
        
        $query = PosSale::whereBetween('sale_date', [$startDate, $endDate])
            ->where('status', 'completed')
            ->where('is_refund', false);

        if ($cashierId) {
            $query->where('cashier_id', $cashierId);
        }

        $weeklySales = $query->selectRaw('
            YEARWEEK(sale_date) as week,
            SUM(total_amount) as total_sales
        ')
        ->groupBy('week')
        ->get();

        return [
            'labels' => $weeklySales->pluck('week'),
            'datasets' => [
                [
                    'label' => 'Weekly Sales',
                    'data' => $weeklySales->pluck('total_sales'),
                    'backgroundColor' => 'rgba(75, 192, 192, 0.2)',
                    'borderColor' => 'rgba(75, 192, 192, 1)'
                ]
            ]
        ];
    }
}