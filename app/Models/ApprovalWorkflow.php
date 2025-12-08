<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ApprovalWorkflow extends Model
{
    protected $fillable = [
        'workflow_type',
        'workflow_id',
        'current_step',
        'current_approver_id',
        'approval_hierarchy',
        'metadata',
        'started_at',
        'completed_at'
    ];

    protected $casts = [
        'approval_hierarchy' => 'array',
        'metadata' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime'
    ];

    /**
     * Get the current approver.
     */
    public function currentApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'current_approver_id');
    }

    /**
     * Get the approval steps for this workflow.
     */
    public function steps(): HasMany
    {
        return $this->hasMany(ApprovalStep::class, 'workflow_id')->orderBy('step_order');
    }

    /**
     * Get the workflowable model (job card, purchase order, etc).
     */
    public function getWorkflowableAttribute()
    {
        return match ($this->workflow_type) {
            'job_card' => JobCard::find($this->workflow_id),
            'purchase_order' => PurchaseOrder::find($this->workflow_id),
            default => null
        };
    }

    /**
     * Start the approval workflow.
     */
    public function start(): void
    {
        $this->update([
            'started_at' => now(),
            'current_step' => 'supervisor_review'
        ]);

        // Create approval steps based on hierarchy
        foreach ($this->approval_hierarchy as $index => $level) {
            ApprovalStep::create([
                'workflow_id' => $this->id,
                'step_order' => $index + 1,
                'step_name' => $level['name'],
                'approver_id' => $level['approver_id'] ?? null,
                'due_date' => now()->addHours($level['hours_limit'] ?? 24)
            ]);
        }

        $this->moveToNextStep();
    }

    /**
     * Move to the next approval step.
     */
    public function moveToNextStep(): void
    {
        $nextStep = $this->steps()->where('status', 'pending')->first();
        
        if ($nextStep) {
            $this->update([
                'current_step' => $nextStep->step_name,
                'current_approver_id' => $nextStep->approver_id
            ]);
        } else {
            $this->complete();
        }
    }

    /**
     * Complete the workflow.
     */
    public function complete(): void
    {
        $this->update([
            'current_step' => 'approved',
            'completed_at' => now(),
            'current_approver_id' => null
        ]);

        // Update the related model
        if ($workflowable = $this->workflowable) {
            $workflowable->update([
                'status' => 'approved',
                'approved_at' => now()
            ]);
        }
    }

    /**
     * Reject the workflow.
     */
    public function reject(string $reason = null): void
    {
        $this->update([
            'current_step' => 'rejected',
            'completed_at' => now(),
            'metadata' => array_merge($this->metadata ?? [], ['rejection_reason' => $reason])
        ]);

        // Update the related model
        if ($workflowable = $this->workflowable) {
            $workflowable->update(['status' => 'rejected']);
        }
    }

    /**
     * Check if workflow is completed.
     */
    public function isCompleted(): bool
    {
        return $this->completed_at !== null;
    }

    /**
     * Check if workflow is pending approval.
     */
    public function isPending(): bool
    {
        return $this->completed_at === null && $this->current_step !== 'rejected';
    }

    /**
     * Get approval progress percentage.
     */
    public function getProgressPercentage(): int
    {
        $totalSteps = $this->steps()->count();
        $completedSteps = $this->steps()->whereIn('status', ['approved', 'skipped'])->count();
        
        if ($totalSteps === 0) return 0;
        
        return round(($completedSteps / $totalSteps) * 100);
    }

    /**
     * Create approval workflow for a job card.
     */
    public static function createForJobCard(JobCard $jobCard, array $hierarchy = null): self
    {
        $defaultHierarchy = [
            [
                'name' => 'supervisor_review',
                'approver_id' => self::findSupervisor($jobCard),
                'hours_limit' => 2
            ]
        ];

        // Add manager approval for high-value jobs
        if ($jobCard->total_amount > 50000) {
            $defaultHierarchy[] = [
                'name' => 'manager_approval',
                'approver_id' => self::findManager(),
                'hours_limit' => 4
            ];
        }

        return self::create([
            'workflow_type' => 'job_card',
            'workflow_id' => $jobCard->id,
            'approval_hierarchy' => $hierarchy ?? $defaultHierarchy,
            'metadata' => [
                'job_number' => $jobCard->job_number,
                'total_amount' => $jobCard->total_amount,
                'customer_id' => $jobCard->customer_id
            ],
            'started_at' => now()
        ]);
    }

    /**
     * Find appropriate supervisor for approval.
     */
    private static function findSupervisor(JobCard $jobCard): ?int
    {
        // Try to find the employee's direct supervisor
        $cashier = $jobCard->cashier;
        if ($cashier && $cashier->employee && $cashier->employee->supervisor_id) {
            return $cashier->employee->supervisor_id;
        }

        // Fallback to any available supervisor
        return User::where('user_type', 'supervisor')
            ->where('status', 'active')
            ->first()?->id;
    }

    /**
     * Find appropriate manager for approval.
     */
    private static function findManager(): ?int
    {
        return User::whereIn('user_type', ['manager', 'admin'])
            ->where('status', 'active')
            ->first()?->id;
    }
}