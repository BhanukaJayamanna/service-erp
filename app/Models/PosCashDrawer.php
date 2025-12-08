<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PosCashDrawer extends Model
{
    use HasFactory;

    protected $fillable = [
        'cashier_id',
        'opening_amount',
        'closing_amount',
        'expected_amount',
        'difference_amount',
        'opened_at',
        'closed_at',
        'status',
        'opening_notes',
        'closing_notes',
        'denomination_count'
    ];

    protected $casts = [
        'opening_amount' => 'decimal:2',
        'closing_amount' => 'decimal:2',
        'expected_amount' => 'decimal:2',
        'difference_amount' => 'decimal:2',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
        'denomination_count' => 'array'
    ];

    /**
     * Get the cashier that owns this drawer.
     */
    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    /**
     * Get the shift for this cash drawer.
     */
    public function shift(): HasOne
    {
        return $this->hasOne(PosShift::class, 'cash_drawer_id');
    }

    /**
     * Close the cash drawer.
     */
    public function close(float $closingAmount, array $denominationCount = [], string $notes = null): void
    {
        $expectedAmount = $this->calculateExpectedAmount();
        $difference = $closingAmount - $expectedAmount;

        $this->update([
            'closing_amount' => $closingAmount,
            'expected_amount' => $expectedAmount,
            'difference_amount' => $difference,
            'closed_at' => now(),
            'status' => 'closed',
            'closing_notes' => $notes,
            'denomination_count' => $denominationCount
        ]);

        // Close the associated shift
        if ($this->shift) {
            $this->shift->end();
        }
    }

    /**
     * Calculate expected amount based on opening amount and sales.
     */
    public function calculateExpectedAmount(): float
    {
        $cashSales = PosSale::where('cashier_id', $this->cashier_id)
            ->whereBetween('sale_date', [$this->opened_at, now()])
            ->whereIn('payment_method', ['cash', 'mixed'])
            ->get();

        $totalCash = $this->opening_amount;
        
        foreach ($cashSales as $sale) {
            if ($sale->payment_method === 'cash') {
                $totalCash += $sale->total_amount;
            } elseif ($sale->payment_method === 'mixed' && $sale->payment_details) {
                $totalCash += $sale->payment_details['cash'] ?? 0;
            }
        }

        return $totalCash;
    }

    /**
     * Check if drawer has variance.
     */
    public function hasVariance(): bool
    {
        return $this->difference_amount !== null && abs($this->difference_amount) > 0.01;
    }

    /**
     * Get variance status.
     */
    public function getVarianceStatus(): string
    {
        if (!$this->hasVariance()) {
            return 'balanced';
        }
        
        return $this->difference_amount > 0 ? 'over' : 'short';
    }
}