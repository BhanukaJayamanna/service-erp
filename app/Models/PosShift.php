<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PosShift extends Model
{
    use HasFactory;

    protected $fillable = [
        'cashier_id',
        'cash_drawer_id',
        'started_at',
        'ended_at',
        'total_sales',
        'total_cash',
        'total_card',
        'total_other',
        'transaction_count',
        'total_refunds',
        'status'
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'total_sales' => 'decimal:2',
        'total_cash' => 'decimal:2',
        'total_card' => 'decimal:2',
        'total_other' => 'decimal:2',
        'transaction_count' => 'integer',
        'total_refunds' => 'decimal:2'
    ];

    /**
     * Get the cashier for this shift.
     */
    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    /**
     * Get the cash drawer for this shift.
     */
    public function cashDrawer(): BelongsTo
    {
        return $this->belongsTo(PosCashDrawer::class, 'cash_drawer_id');
    }

    /**
     * End the shift and calculate totals.
     */
    public function end(): void
    {
        $sales = PosSale::where('cashier_id', $this->cashier_id)
            ->whereBetween('sale_date', [$this->started_at, now()])
            ->where('status', 'completed')
            ->get();

        $totalSales = $sales->where('is_refund', false)->sum('total_amount');
        $totalRefunds = $sales->where('is_refund', true)->sum('total_amount');
        $totalCash = 0;
        $totalCard = 0;
        $totalOther = 0;

        foreach ($sales->where('is_refund', false) as $sale) {
            switch ($sale->payment_method) {
                case 'cash':
                    $totalCash += $sale->total_amount;
                    break;
                case 'card':
                    $totalCard += $sale->total_amount;
                    break;
                case 'mixed':
                    $paymentDetails = $sale->payment_details ?? [];
                    $totalCash += $paymentDetails['cash'] ?? 0;
                    $totalCard += $paymentDetails['card'] ?? 0;
                    $totalOther += $paymentDetails['other'] ?? 0;
                    break;
                default:
                    $totalOther += $sale->total_amount;
                    break;
            }
        }

        $this->update([
            'ended_at' => now(),
            'total_sales' => $totalSales,
            'total_cash' => $totalCash,
            'total_card' => $totalCard,
            'total_other' => $totalOther,
            'transaction_count' => $sales->where('is_refund', false)->count(),
            'total_refunds' => $totalRefunds,
            'status' => 'ended'
        ]);
    }

    /**
     * Get shift duration in hours.
     */
    public function getDurationAttribute(): ?float
    {
        if (!$this->ended_at) {
            return null;
        }
        
        return $this->started_at->diffInHours($this->ended_at, true);
    }

    /**
     * Get average transaction value.
     */
    public function getAverageTransactionAttribute(): float
    {
        return $this->transaction_count > 0 ? $this->total_sales / $this->transaction_count : 0;
    }
}