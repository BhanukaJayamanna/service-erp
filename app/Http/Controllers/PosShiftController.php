<?php

namespace App\Http\Controllers;

use App\Models\PosCashDrawer;
use App\Models\PosShift;
use App\Services\PosService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PosShiftController extends Controller
{
    protected $posService;

    public function __construct(PosService $posService)
    {
        $this->posService = $posService;
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!in_array(Auth::user()->user_type, ['cashier', 'supervisor', 'manager', 'admin'])) {
                abort(403, 'Unauthorized');
            }
            return $next($request);
        });
    }

    /**
     * Show shift start form.
     */
    public function showStartForm()
    {
        $cashier = Auth::user();
        
        // Check if cashier already has an active shift
        $activeShift = PosShift::where('cashier_id', $cashier->id)
            ->where('status', 'active')
            ->with('cashDrawer')
            ->first();

        if ($activeShift) {
            return redirect()->route('pos.index');
        }

        return view('pos.shift.start');
    }

    /**
     * Start a new shift.
     */
    public function start(Request $request)
    {
        $request->validate([
            'opening_amount' => 'required|numeric|min:0',
            'denomination_count' => 'nullable|array',
            'opening_notes' => 'nullable|string|max:1000'
        ]);

        $cashier = Auth::user();

        // Check if cashier already has an active shift
        $activeShift = PosShift::where('cashier_id', $cashier->id)
            ->where('status', 'active')
            ->first();

        if ($activeShift) {
            return response()->json([
                'success' => false,
                'message' => 'You already have an active shift'
            ], 400);
        }

        try {
            DB::beginTransaction();

            $shift = $this->posService->startShift(
                $cashier->id,
                $request->opening_amount,
                $request->denomination_count ?? [],
                $request->opening_notes
            );

            DB::commit();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'shift' => $shift,
                    'message' => 'Shift started successfully'
                ]);
            }

            return redirect()->route('pos.index')
                ->with('success', 'Shift started successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Show shift end form.
     */
    public function showEndForm()
    {
        $cashier = Auth::user();
        
        $activeShift = PosShift::where('cashier_id', $cashier->id)
            ->where('status', 'active')
            ->with('cashDrawer')
            ->first();

        if (!$activeShift) {
            return redirect()->route('pos.shift.start');
        }

        $shiftSummary = $this->posService->getShiftSummary($activeShift->id);

        return view('pos.shift.end', compact('activeShift', 'shiftSummary'));
    }

    /**
     * End the current shift.
     */
    public function end(Request $request)
    {
        $request->validate([
            'closing_amount' => 'required|numeric|min:0',
            'denomination_count' => 'nullable|array',
            'closing_notes' => 'nullable|string|max:1000'
        ]);

        $cashier = Auth::user();
        
        $activeShift = PosShift::where('cashier_id', $cashier->id)
            ->where('status', 'active')
            ->with('cashDrawer')
            ->first();

        if (!$activeShift) {
            return response()->json([
                'success' => false,
                'message' => 'No active shift found'
            ], 404);
        }

        try {
            DB::beginTransaction();

            $this->posService->endShift(
                $activeShift->id,
                $request->closing_amount,
                $request->denomination_count ?? [],
                $request->closing_notes
            );

            DB::commit();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Shift ended successfully'
                ]);
            }

            return redirect()->route('pos.shift.report', $activeShift->id)
                ->with('success', 'Shift ended successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Show shift report.
     */
    public function report(PosShift $shift)
    {
        $cashier = Auth::user();
        
        // Only allow viewing own shifts unless manager/admin
        if ($shift->cashier_id !== $cashier->id && !in_array($cashier->user_type, ['manager', 'admin'])) {
            abort(403);
        }

        $shiftReport = $this->posService->generateShiftReport($shift->id);

        return view('pos.shift.report', compact('shift', 'shiftReport'));
    }

    /**
     * Get shift summary data.
     */
    public function getSummary(PosShift $shift = null)
    {
        $cashier = Auth::user();
        
        if (!$shift) {
            $shift = PosShift::where('cashier_id', $cashier->id)
                ->where('status', 'active')
                ->first();
        }

        if (!$shift) {
            return response()->json([
                'success' => false,
                'message' => 'No shift found'
            ], 404);
        }

        // Check permissions
        if ($shift->cashier_id !== $cashier->id && !in_array($cashier->user_type, ['manager', 'admin'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $summary = $this->posService->getShiftSummary($shift->id);

        return response()->json($summary);
    }

    /**
     * Get active shift status.
     */
    public function getStatus()
    {
        $cashier = Auth::user();
        
        $activeShift = PosShift::where('cashier_id', $cashier->id)
            ->where('status', 'active')
            ->with('cashDrawer')
            ->first();

        return response()->json([
            'has_active_shift' => $activeShift !== null,
            'shift' => $activeShift
        ]);
    }

    /**
     * Get shift history.
     */
    public function history(Request $request)
    {
        $cashier = Auth::user();
        $limit = $request->get('limit', 10);

        $shifts = PosShift::where('cashier_id', $cashier->id)
            ->with('cashDrawer')
            ->orderBy('started_at', 'desc')
            ->paginate($limit);

        if ($request->expectsJson()) {
            return response()->json($shifts);
        }

        return view('pos.shift.history', compact('shifts'));
    }

    /**
     * Download shift report as PDF.
     */
    public function downloadReport(PosShift $shift)
    {
        $cashier = Auth::user();
        
        // Check permissions
        if ($shift->cashier_id !== $cashier->id && !in_array($cashier->user_type, ['manager', 'admin'])) {
            abort(403);
        }

        $shiftReport = $this->posService->generateShiftReport($shift->id);

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('pos.shift.report-pdf', compact('shift', 'shiftReport'));

        $filename = "shift-report-{$shift->started_at->format('Y-m-d-H-i-s')}.pdf";

        return $pdf->download($filename);
    }
}