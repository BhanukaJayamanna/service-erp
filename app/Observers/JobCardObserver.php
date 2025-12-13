<?php

namespace App\Observers;

use App\Models\JobCard;
use App\Models\Invoice;

class JobCardObserver
{
    /**
     * Handle the JobCard "updated" event.
     */
    public function updated(JobCard $jobCard): void
    {
        // Check if the job card status was changed to 'completed'
        if ($jobCard->isDirty('status') && $jobCard->status === 'completed') {
            // Check if an invoice doesn't already exist for this job card
            if (!Invoice::where('job_card_id', $jobCard->id)->exists()) {
                $this->createInvoiceForJobCard($jobCard);
            }
        }
    }

    /**
     * Create an invoice for the completed job card.
     */
    private function createInvoiceForJobCard(JobCard $jobCard): void
    {
        // Always recalculate totals to ensure materials are included
        $jobCard->calculateTotals();
        $jobCard->saveQuietly(); // Save without triggering observers

        // Create the invoice
        $invoice = Invoice::create([
            'invoice_number' => Invoice::generateInvoiceNumber(),
            'job_card_id' => $jobCard->id,
            'customer_id' => $jobCard->customer_id,
            'invoice_date' => now(),
            'due_date' => now()->addDays(30), // 30 days payment terms
            'subtotal' => $jobCard->subtotal,
            'tax_amount' => $jobCard->tax_amount,
            'discount_amount' => $jobCard->discount_amount,
            'total_amount' => $jobCard->total_amount,
            'paid_amount' => 0,
            'balance' => $jobCard->total_amount,
            'status' => 'pending', // or 'draft'
            'payment_method' => null,
            'notes' => "Auto-generated invoice for job card: {$jobCard->job_number}",
        ]);

        // Log the invoice creation for debugging
        \Log::info("Invoice {$invoice->invoice_number} automatically created for job card {$jobCard->job_number}");
    }
}