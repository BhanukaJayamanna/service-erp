<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JobCard extends Model
{
    use HasFactory;
    protected $fillable = [
        'job_number',
        'customer_id',
        'vehicle_id',
        'current_mileage',
        'customer_complaints',
        'inspection_notes',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'total_amount',
        'status',
        'started_at',
        'completed_at',
        'approved_at',
        'cashier_id',
        'supervisor_id',
        'supervisor_comments',
        'approval_signature',
        'approval_metadata',
        'supervisor_reviewed_at',
        'customer_rating',
        'customer_feedback'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'customer_rating' => 'decimal:1',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'approved_at' => 'datetime',
        'supervisor_reviewed_at' => 'datetime',
        'approval_metadata' => 'array',
    ];

    /**
     * Get the customer that owns the job card.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the vehicle associated with the job card.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Get the cashier who created the job card.
     */
    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    /**
     * Get the supervisor who approved the job card.
     */
    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    /**
     * Get the job card items.
     */
    public function items(): HasMany
    {
        return $this->hasMany(JobCardItem::class);
    }

    /**
     * Get the job card materials.
     */
    public function materials(): HasMany
    {
        return $this->hasMany(JobCardMaterial::class);
    }

    /**
     * Get the invoice for this job card.
     */
    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    /**
     * Calculate totals based on items and materials.
     */
    public function calculateTotals(): void
    {
        $serviceTotal = $this->items()->sum('total_price');
        $materialTotal = $this->materials()->sum('total_cost');
        
        $this->subtotal = $serviceTotal + $materialTotal;
        $this->tax_amount = $this->subtotal * 0.0; // Default 0% tax
        $this->total_amount = $this->subtotal + $this->tax_amount - $this->discount_amount;
        // Don't save here to prevent observer loops
    }

    /**
     * Generate unique job number.
     */
    public static function generateJobNumber(): string
    {
        $date = now()->format('Ymd');
        $lastJob = self::whereDate('created_at', today())->latest('id')->first();
        $sequence = $lastJob ? (int) substr($lastJob->job_number, -4) + 1 : 1;
        
        return 'JOB' . $date . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get the approval workflow for this job card.
     */
    public function approvalWorkflow(): HasOne
    {
        return $this->hasOne(ApprovalWorkflow::class, 'workflow_id')
                    ->where('workflow_type', 'job_card');
    }

    /**
     * Check if job card can be approved.
     */
    public function canBeApproved(): bool
    {
        return in_array($this->status, ['created', 'in_progress', 'waiting_approval']) && 
               $this->items()->count() > 0;
    }

    /**
     * Submit job card for approval.
     */
    public function submitForApproval(): ApprovalWorkflow
    {
        $this->update(['status' => 'waiting_approval']);
        
        $workflow = ApprovalWorkflow::createForJobCard($this);
        $workflow->start();
        
        return $workflow;
    }

    /**
     * Approve job card with supervisor sign-off.
     */
    public function approveWithSignOff(User $supervisor, string $comments = null, string $signature = null): void
    {
        $this->update([
            'status' => 'approved',
            'approved_at' => now(),
            'supervisor_id' => $supervisor->id,
            'supervisor_comments' => $comments,
            'approval_signature' => $signature,
            'supervisor_reviewed_at' => now(),
            'approval_metadata' => [
                'approved_by' => $supervisor->name,
                'approval_method' => 'supervisor_signoff',
                'approval_timestamp' => now()->toISOString()
            ]
        ]);
    }

    /**
     * Get approval status details.
     */
    public function getApprovalStatus(): array
    {
        $workflow = $this->approvalWorkflow;
        
        if (!$workflow) {
            return [
                'status' => $this->status,
                'progress' => 0,
                'current_step' => null,
                'next_approver' => null
            ];
        }

        return [
            'status' => $workflow->current_step,
            'progress' => $workflow->getProgressPercentage(),
            'current_step' => $workflow->current_step,
            'next_approver' => $workflow->currentApprover,
            'workflow' => $workflow
        ];
    }

    /**
     * Check if this job card has an invoice.
     */
    public function hasInvoice(): bool
    {
        // Force a fresh database check instead of relying on loaded relationships
        return Invoice::where('job_card_id', $this->id)->exists();
    }

    /**
     * Get the invoice URL for this job card.
     */
    public function getInvoiceUrl(): ?string
    {
        $invoice = Invoice::where('job_card_id', $this->id)->first();
        if ($invoice) {
            return route('invoices.show', $invoice);
        }
        return null;
    }
}
