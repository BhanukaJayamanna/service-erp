<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\JobCard;
use App\Models\Invoice;

class TestInvoiceGeneration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:invoice-generation';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test automatic invoice generation when job card is completed';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing automatic invoice generation...');
        
        // Find a job card that can be completed
        $jobCard = JobCard::whereIn('status', ['approved', 'in_progress'])->first();
        
        if (!$jobCard) {
            $this->error('No job cards found that can be completed for testing.');
            return 1;
        }
        
        $this->info("Testing with Job Card: {$jobCard->job_number} (ID: {$jobCard->id})");
        $this->info("Customer: {$jobCard->customer->name}");
        if ($jobCard->vehicle) {
            $this->info("Vehicle: {$jobCard->vehicle->make} {$jobCard->vehicle->model}");
        }
        
        $initialInvoiceCount = Invoice::count();
        $this->info("Initial invoice count: {$initialInvoiceCount}");
        
        $this->info("Current status: {$jobCard->status}");
        $this->info("Has invoice before: " . ($jobCard->invoice ? 'Yes' : 'No'));
        
        // Update status to completed - this should trigger the observer
        $this->info("Updating job card status to 'completed'...");
        $jobCard->update(['status' => 'completed']);
        
        // Refresh to get latest data
        $jobCard->refresh();
        
        $finalInvoiceCount = Invoice::count();
        $this->info("Final invoice count: {$finalInvoiceCount}");
        
        $this->info("Status after update: {$jobCard->status}");
        $this->info("Has invoice after: " . ($jobCard->invoice ? 'Yes' : 'No'));
        
        if ($jobCard->invoice) {
            $invoice = $jobCard->invoice;
            $this->info("Generated Invoice Details:");
            $this->info("  Number: {$invoice->invoice_number}");
            $this->info("  Total: LKR " . number_format($invoice->total_amount, 2));
            $this->info("  Status: {$invoice->status}");
            $this->info("  Due Date: {$invoice->due_date->format('Y-m-d')}");
            $this->info("  Created: {$invoice->created_at->format('Y-m-d H:i:s')}");
        }
        
        if ($finalInvoiceCount > $initialInvoiceCount) {
            $this->info("✅ Invoice generation successful!");
        } else {
            $this->error("❌ No new invoice was created!");
        }
        
        return 0;
    }
}
