<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\JobCard;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class InvoiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of invoices.
     */
    public function index(Request $request): View
    {
        $query = Invoice::with(['customer', 'jobCard.vehicle'])
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by customer
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('invoice_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('invoice_date', '<=', $request->date_to);
        }

        // Search by invoice number
        if ($request->filled('search')) {
            $query->where('invoice_number', 'like', '%' . $request->search . '%');
        }

        $invoices = $query->paginate(15);

        // Get filter options
        $customers = Customer::orderBy('name')->get();
        $statuses = ['pending', 'paid', 'partial', 'overdue', 'cancelled'];

        // Calculate status counts for dashboard
        $statusCounts = Invoice::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Calculate summary stats
        $stats = [
            'total_invoices' => Invoice::count(),
            'total_amount' => Invoice::sum('total_amount'),
            'paid_amount' => Invoice::sum('paid_amount'),
            'pending_amount' => Invoice::whereIn('status', ['pending', 'partial'])->sum('balance'),
            'overdue_count' => Invoice::where('status', 'overdue')->count(),
        ];

        return view('invoices.index', compact('invoices', 'customers', 'statuses', 'statusCounts', 'stats'));
    }

    /**
     * Show the form for creating a new invoice.
     */
    public function create(Request $request): View
    {
        $customers = Customer::orderBy('name')->get();

        // Get completed job cards that don't have invoices yet
        $completedJobCards = JobCard::where('status', 'completed')
            ->whereDoesntHave('invoice')
            ->with(['customer', 'vehicle'])
            ->orderBy('created_at', 'desc')
            ->get();

        // If job_card_id is provided, pre-fill the form
        $jobCard = null;
        if ($request->filled('job_card_id')) {
            $jobCard = JobCard::with(['customer', 'items.serviceType', 'materials.product'])
                ->findOrFail($request->job_card_id);
        }

        return view('invoices.create', compact('customers', 'completedJobCards', 'jobCard'));
    }

    /**
     * Store a newly created invoice.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'job_card_id' => 'nullable|exists:job_cards,id',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:invoice_date',
            'subtotal' => 'required|numeric|min:0',
            'tax_amount' => 'required|numeric|min:0',
            'discount_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Additional validation for job_card_id
        if ($request->filled('job_card_id')) {
            $jobCard = JobCard::find($request->job_card_id);
            if (!$jobCard || $jobCard->status !== 'completed') {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['job_card_id' => 'Only completed job cards can be invoiced.']);
            }
            if ($jobCard->invoice) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['job_card_id' => 'This job card has already been invoiced.']);
            }
        }

        DB::beginTransaction();
        try {
            $totalAmount = $request->subtotal + $request->tax_amount - $request->discount_amount;

            $invoice = Invoice::create([
                'invoice_number' => Invoice::generateInvoiceNumber(),
                'customer_id' => $request->customer_id,
                'job_card_id' => $request->job_card_id,
                'invoice_date' => $request->invoice_date,
                'due_date' => $request->due_date ?: Carbon::parse($request->invoice_date)->addDays(30),
                'subtotal' => $request->subtotal,
                'tax_amount' => $request->tax_amount,
                'discount_amount' => $request->discount_amount,
                'total_amount' => $totalAmount,
                'balance' => $totalAmount,
                'notes' => $request->notes,
            ]);

            // Update job card status to invoiced if a job card was selected
            if ($request->job_card_id) {
                $jobCard = JobCard::find($request->job_card_id);
                if ($jobCard && $jobCard->status === 'completed') {
                    $jobCard->update(['status' => 'invoiced']);
                }
            }

            DB::commit();

            return redirect()->route('invoices.show', $invoice)
                ->with('success', 'Invoice created successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()
                ->with('error', 'Failed to create invoice. Please try again.');
        }
    }

    /**
     * Display the specified invoice.
     */
    public function show(Invoice $invoice): View
    {
        $invoice->load(['customer', 'jobCard.vehicle', 'jobCard.items.serviceType', 'jobCard.materials.product']);

        return view('invoices.show', compact('invoice'));
    }

    /**
     * Show the form for editing the specified invoice.
     */
    public function edit(Invoice $invoice): View
    {
        // Only allow editing if invoice is not paid
        if ($invoice->status === 'paid') {
            return redirect()->route('invoices.show', $invoice)
                ->with('error', 'Cannot edit a paid invoice.');
        }

        $customers = Customer::orderBy('name')->get();

        return view('invoices.edit', compact('invoice', 'customers'));
    }

    /**
     * Update the specified invoice.
     */
    public function update(Request $request, Invoice $invoice): RedirectResponse
    {
        // Only allow updating if invoice is not paid
        if ($invoice->status === 'paid') {
            return redirect()->route('invoices.show', $invoice)
                ->with('error', 'Cannot update a paid invoice.');
        }

        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:invoice_date',
            'subtotal' => 'required|numeric|min:0',
            'tax_amount' => 'required|numeric|min:0',
            'discount_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();
        try {
            $totalAmount = $request->subtotal + $request->tax_amount - $request->discount_amount;
            $balance = $totalAmount - $invoice->paid_amount;

            $invoice->update([
                'customer_id' => $request->customer_id,
                'invoice_date' => $request->invoice_date,
                'due_date' => $request->due_date ?: Carbon::parse($request->invoice_date)->addDays(30),
                'subtotal' => $request->subtotal,
                'tax_amount' => $request->tax_amount,
                'discount_amount' => $request->discount_amount,
                'total_amount' => $totalAmount,
                'balance' => $balance,
                'notes' => $request->notes,
            ]);

            DB::commit();

            return redirect()->route('invoices.show', $invoice)
                ->with('success', 'Invoice updated successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()
                ->with('error', 'Failed to update invoice. Please try again.');
        }
    }

    /**
     * Remove the specified invoice.
     */
    public function destroy(Invoice $invoice): RedirectResponse
    {
        // Only allow deletion if invoice is not paid
        if ($invoice->status === 'paid') {
            return redirect()->route('invoices.show', $invoice)
                ->with('error', 'Cannot delete a paid invoice.');
        }

        $invoice->delete();

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice deleted successfully.');
    }

    /**
     * Show the form for recording a payment.
     */
    public function showRecordPaymentForm(Invoice $invoice): View
    {
        return view('invoices.record-payment', compact('invoice'));
    }

    /**
     * Record a payment for the invoice.
     */
    public function recordPayment(Request $request, Invoice $invoice): RedirectResponse
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01|max:' . $invoice->balance,
            'payment_method' => 'required|in:cash,card,bank_transfer,mobile_money',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $newPaidAmount = $invoice->paid_amount + $request->amount;
            $newBalance = $invoice->total_amount - $newPaidAmount;

            $status = 'pending';
            if ($newBalance <= 0) {
                $status = 'paid';
            } elseif ($newPaidAmount > 0) {
                $status = 'partial';
            }

            $invoice->update([
                'paid_amount' => $newPaidAmount,
                'balance' => $newBalance,
                'status' => $status,
                'payment_method' => $request->payment_method,
            ]);

            // Log the payment (you might want to create a separate payments table)
            // For now, we'll append to notes
            $paymentNote = "Payment of $" . number_format($request->amount, 2) . " received on " . $request->payment_date . " via " . ucfirst(str_replace('_', ' ', $request->payment_method));
            if ($request->notes) {
                $paymentNote .= " - " . $request->notes;
            }

            $existingNotes = $invoice->notes ? $invoice->notes . "\n\n" : "";
            $invoice->update([
                'notes' => $existingNotes . $paymentNote,
            ]);

            DB::commit();

            return redirect()->route('invoices.show', $invoice)
                ->with('success', 'Payment recorded successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()
                ->with('error', 'Failed to record payment. Please try again.');
        }
    }

    /**
     * Generate PDF for the invoice.
     */
    public function downloadPdf(Invoice $invoice)
    {
        $invoice->load([
            'customer', 
            'jobCard.vehicle', 
            'jobCard.items.serviceType', 
            'jobCard.materials.product'
        ]);

        // Set PDF options for A5 size
        $pdf = Pdf::loadView('invoices.pdf', compact('invoice'))
            ->setPaper('a5', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'arial'
            ]);

        return $pdf->download('invoice-' . $invoice->invoice_number . '.pdf');
    }

    /**
     * View invoice PDF inline (for preview).
     */
    public function viewPdf(Invoice $invoice)
    {
        $invoice->load([
            'customer', 
            'jobCard.vehicle', 
            'jobCard.items.serviceType', 
            'jobCard.materials.product'
        ]);

        // Set PDF options for A5 size
        $pdf = Pdf::loadView('invoices.pdf', compact('invoice'))
            ->setPaper('a5', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'arial'
            ]);

        return $pdf->stream('invoice-' . $invoice->invoice_number . '.pdf');
    }

    /**
     * Get job card details for invoice creation.
     */
    public function getJobCardDetails(Request $request): JsonResponse
    {
        $jobCard = JobCard::with(['customer', 'items.serviceType', 'materials.product'])
            ->findOrFail($request->job_card_id);

        $subtotal = $jobCard->items->sum('price') + $jobCard->materials->sum('total_price');
        $taxAmount = $subtotal * 0.1; // 10% tax
        $totalAmount = $subtotal + $taxAmount;

        return response()->json([
            'customer_id' => $jobCard->customer_id,
            'subtotal' => number_format($subtotal, 2),
            'tax_amount' => number_format($taxAmount, 2),
            'total_amount' => number_format($totalAmount, 2),
            'items' => $jobCard->items->map(function ($item) {
                return [
                    'description' => $item->serviceType->name,
                    'price' => number_format($item->price, 2),
                ];
            }),
            'materials' => $jobCard->materials->map(function ($material) {
                return [
                    'description' => $material->product->name,
                    'quantity' => $material->quantity,
                    'price' => number_format($material->total_price, 2),
                ];
            }),
        ]);
    }

    /**
     * Mark invoice as sent/emailed.
     */
    public function markAsSent(Invoice $invoice): RedirectResponse
    {
        $invoice->update(['status' => 'sent']);

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Invoice marked as sent.');
    }
}