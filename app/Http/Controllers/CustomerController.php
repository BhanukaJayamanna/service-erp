<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerGroup;
use App\Models\Vehicle;
use App\Models\SmsLog;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Customer::with(['vehicles', 'jobCards', 'group']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('id_number', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $customers = $query->orderBy('name')->paginate(20);

        // Ensure relationships are loaded
        $customers->load(['vehicles', 'jobCards', 'group']);

        // Calculate real statistics
        $stats = [
            'total_customers' => Customer::count(),
            'active_job_cards' => DB::table('job_cards')
                ->whereIn('status', ['pending', 'approved', 'in_progress'])
                ->count(),
            'avg_customer_value' => DB::table('job_cards')
                ->where('status', 'completed')
                ->avg('total_amount') ?? 0,
            'satisfaction_rating' => DB::table('job_cards')
                ->whereNotNull('customer_rating')
                ->avg('customer_rating') ?? 0
        ];

        if ($request->expectsJson()) {
            return response()->json($customers);
        }

        return view('customers.index', compact('customers', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $groups = CustomerGroup::active()->get();
        return view('customers.create', compact('groups'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_group_id' => 'nullable|exists:customer_groups,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:customers,email',
            'phone' => 'required|string|unique:customers,phone',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'id_number' => 'nullable|string|unique:customers,id_number',
        ]);

        $customer = Customer::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Customer created successfully',
                'customer' => $customer
            ], 201);
        }

        return redirect()->route('customers.show', $customer)
                        ->with('success', 'Customer created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        $customer->load([
            'vehicles', 
            'jobCards.vehicle', 
            'invoices',
            'group',
            'smsLogs' => function($query) {
                $query->orderBy('created_at', 'desc')->limit(10);
            }
        ]);

        // Get service history
        $serviceHistory = $customer->jobCards()
                                  ->with(['vehicle', 'items.serviceType'])
                                  ->orderBy('created_at', 'desc')
                                  ->paginate(10);

        return view('customers.show', compact('customer', 'serviceHistory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        $groups = CustomerGroup::active()->get();
        return view('customers.edit', compact('customer', 'groups'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'customer_group_id' => 'nullable|exists:customer_groups,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:customers,email,' . $customer->id,
            'phone' => 'required|string|unique:customers,phone,' . $customer->id,
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'id_number' => 'nullable|string|unique:customers,id_number,' . $customer->id,
            'status' => 'required|in:active,inactive',
        ]);

        $customer->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Customer updated successfully',
                'customer' => $customer
            ]);
        }

        return redirect()->route('customers.show', $customer)
                        ->with('success', 'Customer updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        try {
            $customer->delete();
            
            return response()->json([
                'message' => 'Customer deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Cannot delete customer with existing records',
                'error' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Add vehicle to customer.
     */
    public function addVehicle(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'purchase_date' => 'nullable|date',
            'mileage' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $customer->vehicles()->attach($validated['vehicle_id'], [
            'purchase_date' => $validated['purchase_date'],
            'mileage' => $validated['mileage'],
            'notes' => $validated['notes'],
        ]);

        return response()->json([
            'message' => 'Vehicle added to customer successfully'
        ]);
    }

    /**
     * Send birthday SMS to customers.
     */
    public function sendBirthdayMessages()
    {
        $customers = Customer::whereMonth('date_of_birth', now()->month)
                            ->whereDay('date_of_birth', now()->day)
                            ->where('status', 'active')
                            ->whereNotNull('phone')
                            ->get();

        $sent = 0;
        foreach ($customers as $customer) {
            $message = "Happy Birthday {$customer->name}! 🎉 Thank you for being our valued customer. Visit us today for a special birthday discount!";
            
            SmsLog::create([
                'phone_number' => $customer->phone,
                'message' => $message,
                'type' => 'birthday',
                'reference_type' => 'customer',
                'reference_id' => $customer->id,
                'sent_by' => Auth::id(),
            ]);
            
            $sent++;
        }

        return response()->json([
            'message' => "Birthday messages queued for {$sent} customers"
        ]);
    }

    /**
     * Get customers with vehicles due for service.
     */
    public function serviceDue()
    {
        $customers = Customer::whereHas('vehicles', function ($query) {
            $query->whereRaw('next_service_date <= ?', [now()->addDays(7)]);
        })->with(['vehicles' => function ($query) {
            $query->whereRaw('next_service_date <= ?', [now()->addDays(7)]);
        }])->get();

        return response()->json($customers);
    }

    /**
     * Send service reminder SMS.
     */
    public function sendServiceReminders(Request $request)
    {
        $customerIds = $request->input('customer_ids', []);

        if (!empty($customerIds)) {
            // Send reminders to specific customers
            $customers = Customer::whereIn('id', $customerIds)
                ->whereHas('vehicles', function ($query) {
                    $query->whereRaw('next_service_date <= ?', [now()->addDays(7)]);
                })
                ->with(['vehicles' => function ($query) {
                    $query->whereRaw('next_service_date <= ?', [now()->addDays(7)]);
                }])
                ->get();
        } else {
            // Send reminders to all customers due for service
            $customers = Customer::whereHas('vehicles', function ($query) {
                $query->whereRaw('next_service_date <= ?', [now()->addDays(7)]);
            })->with(['vehicles' => function ($query) {
                $query->whereRaw('next_service_date <= ?', [now()->addDays(7)]);
            }])->get();
        }

        $sent = 0;
        foreach ($customers as $customer) {
            foreach ($customer->vehicles as $vehicle) {
                if ($vehicle->pivot->next_service_date && $vehicle->pivot->next_service_date <= now()->addDays(7)) {
                    $message = "Dear {$customer->name}, your {$vehicle->full_description} is due for service on {$vehicle->pivot->next_service_date->format('Y-m-d')}. Please schedule your appointment today!";
                    
                    SmsLog::create([
                        'phone_number' => $customer->phone,
                        'message' => $message,
                        'type' => 'service_reminder',
                        'reference_type' => 'customer',
                        'reference_id' => $customer->id,
                        'sent_by' => Auth::id(),
                    ]);
                    
                    $sent++;
                }
            }
        }

        return response()->json([
            'message' => "Service reminder messages queued for {$sent} customers"
        ]);
    }

    /**
     * Get vehicles for a specific customer (API endpoint)
     */
    public function getVehicles(Customer $customer)
    {
        $vehicles = $customer->vehicles()
            ->select('vehicles.id', 'vehicles.make', 'vehicles.model', 'vehicles.year', 'vehicles.license_plate', 'vehicles.vehicle_type', 'vehicles.color', 'vehicles.fuel_type')
            ->get()
            ->map(function ($vehicle) {
                return [
                    'id' => $vehicle->id,
                    'make' => $vehicle->make,
                    'model' => $vehicle->model,
                    'year' => $vehicle->year,
                    'license_plate' => $vehicle->license_plate,
                    'vehicle_type' => $vehicle->vehicle_type,
                    'color' => $vehicle->color,
                    'fuel_type' => $vehicle->fuel_type,
                    'display_name' => "{$vehicle->year} {$vehicle->make} {$vehicle->model} ({$vehicle->license_plate})"
                ];
            });

        return response()->json([
            'vehicles' => $vehicles
        ]);
    }

    /**
     * Show import form
     */
    public function import()
    {
        return view('customers.import');
    }

    /**
     * Process CSV import
     */
    public function processImport(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:2048'
        ]);

        $file = $request->file('file');
        $handle = fopen($file->getRealPath(), 'r');
        
        // Skip header row
        fgetcsv($handle);
        
        $imported = 0;
        $errors = [];
        
        while (($row = fgetcsv($handle)) !== FALSE) {
            try {
                Customer::create([
                    'name' => $row[0] ?? '',
                    'email' => $row[1] ?? null,
                    'phone' => $row[2] ?? '',
                    'address' => $row[3] ?? null,
                    'date_of_birth' => !empty($row[4]) ? date('Y-m-d', strtotime($row[4])) : null,
                ]);
                $imported++;
            } catch (\Exception $e) {
                $errors[] = "Row " . ($imported + count($errors) + 2) . ": " . $e->getMessage();
            }
        }
        
        fclose($handle);
        
        if (count($errors) > 0) {
            return back()->with('warning', "Imported {$imported} customers with " . count($errors) . " errors.")->with('errors', $errors);
        }
        
        return redirect()->route('customers.index')->with('success', "Successfully imported {$imported} customers.");
    }

    /**
     * Export customers to CSV
     */
    public function export(Request $request)
    {
        $query = Customer::query();
        
        // If specific customer IDs are provided
        if ($request->has('ids')) {
            $ids = explode(',', $request->ids);
            $query->whereIn('id', $ids);
        }
        
        $customers = $query->with('group')->get();
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="customers-' . date('Y-m-d') . '.csv"',
        ];
        
        $callback = function() use ($customers) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, ['Name', 'Email', 'Phone', 'Address', 'Date of Birth', 'Group', 'Status', 'Created Date']);
            
            foreach ($customers as $customer) {
                fputcsv($file, [
                    $customer->name,
                    $customer->email,
                    $customer->phone,
                    $customer->address,
                    $customer->date_of_birth?->format('Y/m/d'),
                    $customer->group?->name,
                    $customer->status,
                    $customer->created_at->format('Y/m/d')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Show SMS compose form
     */
    public function composeSms(Request $request)
    {
        $customerIds = $request->get('customers', '');
        $selectedCustomers = [];
        
        if ($customerIds) {
            $ids = explode(',', $customerIds);
            $selectedCustomers = Customer::whereIn('id', $ids)->get();
        }
        
        return view('customers.sms-compose', compact('selectedCustomers'));
    }

    /**
     * Send bulk SMS
     */
    public function sendBulkSms(Request $request)
    {
        $request->validate([
            'customer_ids' => 'required|array',
            'message' => 'required|string|max:160'
        ]);
        
        $smsService = app(SmsService::class);
        
        if (!$smsService->isConfigured()) {
            return redirect()->back()->with('error', 'SMS service is not configured. Please contact administrator.');
        }
        
        $customers = Customer::whereIn('id', $request->customer_ids)
                            ->whereNotNull('phone')
                            ->get();
        
        $sent = 0;
        $failed = 0;
        
        foreach ($customers as $customer) {
            if ($smsService->sendSms($customer->phone, $request->message, 'bulk')) {
                $sent++;
            } else {
                $failed++;
            }
            
            // Small delay to avoid rate limiting
            usleep(500000); // 500ms delay
        }
        
        $message = "SMS sent to {$sent} customers.";
        if ($failed > 0) {
            $message .= " {$failed} messages failed to send.";
        }
        
        return redirect()->route('customers.index')->with('success', $message);
    }

    /**
     * Test SMS functionality
     */
    public function testSms(Request $request)
    {
        $smsService = app(SmsService::class);
        
        if (!$smsService->isConfigured()) {
            return response()->json([
                'success' => false,
                'message' => 'SMS service is not configured. Please check Twilio credentials.'
            ]);
        }
        
        // Test with a default phone number or use query parameter
        $testPhone = $request->get('phone', '+94771234567'); // Replace with your test number
        $testMessage = $request->get('message', 'Test SMS from ' . config('app.name') . ' - ' . now()->format('Y/m/d H:i'));
        
        $success = $smsService->sendSms($testPhone, $testMessage, 'test');
        
        return response()->json([
            'success' => $success,
            'message' => $success ? 'Test SMS sent successfully!' : 'Failed to send test SMS. Check logs for details.',
            'phone' => $testPhone,
            'test_message' => $testMessage
        ]);
    }
}
