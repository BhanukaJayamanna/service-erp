<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApprovalStep extends Model
{
    protected $fillable = [
        'workflow_id',
        'step_order',
        'step_name',
        'approver_id',
        'status',
        'comments',
        'approval_data',
        'approved_at',
        'due_date'
    ];

    protected $casts = [
        'approval_data' => 'array',
        'approved_at' => 'datetime',
        'due_date' => 'datetime'
    ];

    /**
     * Get the workflow this step belongs to.
     */
    public function workflow(): BelongsTo
    {
        return $this->belongsTo(ApprovalWorkflow::class, 'workflow_id');
    }

    /**
     * Get the approver for this step.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }

    /**
     * Approve this step.
     */
    public function approve(User $approver, string $comments = null, array $approvalData = []): void
    {
        $this->update([
            'status' => 'approved',
            'comments' => $comments,
            'approval_data' => $approvalData,
            'approved_at' => now(),
            'approver_id' => $approver->id
        ]);

        $this->workflow->moveToNextStep();
    }

    /**
     * Reject this step.
     */
    public function reject(User $approver, string $reason): void
    {
        $this->update([
            'status' => 'rejected',
            'comments' => $reason,
            'approved_at' => now(),
            'approver_id' => $approver->id
        ]);

        $this->workflow->reject($reason);
    }

    /**
     * Skip this step.
     */
    public function skip(string $reason = null): void
    {
        $this->update([
            'status' => 'skipped',
            'comments' => $reason,
            'approved_at' => now()
        ]);

        $this->workflow->moveToNextStep();
    }

    /**
     * Check if step is overdue.
     */
    public function isOverdue(): bool
    {
        return $this->due_date && $this->due_date->isPast() && $this->status === 'pending';
    }

    /**
     * Get step status badge color.
     */
    public function getStatusColor(): string
    {
        return match ($this->status) {
            'pending' => $this->isOverdue() ? 'red' : 'yellow',
            'approved' => 'green',
            'rejected' => 'red',
            'skipped' => 'gray',
            default => 'gray'
        };
    }

    /**
     * Get formatted step name.
     */
    public function getFormattedName(): string
    {
        return match ($this->step_name) {
            'supervisor_review' => 'Supervisor Review',
            'manager_approval' => 'Manager Approval',
            'admin_approval' => 'Admin Approval',
            default => ucwords(str_replace('_', ' ', $this->step_name))
        };
    }
}