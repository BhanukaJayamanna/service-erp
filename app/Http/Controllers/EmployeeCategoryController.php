<?php

namespace App\Http\Controllers;

use App\Models\EmployeeCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class EmployeeCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $categories = EmployeeCategory::withCount('employees')->get();
        return view('employee-categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('employee-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:employee_categories',
            'description' => 'nullable|string|max:1000',
            'color' => 'nullable|string|regex:/^#[0-9A-F]{6}$/i',
            'is_active' => 'boolean'
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['color'] = $validated['color'] ?? '#3B82F6';

        EmployeeCategory::create($validated);

        return redirect()->route('employee-categories.index')
            ->with('success', 'Employee category created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(EmployeeCategory $employeeCategory): View
    {
        $employeeCategory->load('employees');
        return view('employee-categories.show', compact('employeeCategory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EmployeeCategory $employeeCategory): View
    {
        return view('employee-categories.edit', compact('employeeCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EmployeeCategory $employeeCategory): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:employee_categories,name,' . $employeeCategory->id,
            'description' => 'nullable|string|max:1000',
            'color' => 'nullable|string|regex:/^#[0-9A-F]{6}$/i',
            'is_active' => 'boolean'
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['color'] = $validated['color'] ?? $employeeCategory->color ?? '#3B82F6';

        $employeeCategory->update($validated);

        return redirect()->route('employee-categories.index')
            ->with('success', 'Employee category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmployeeCategory $employeeCategory): RedirectResponse
    {
        // Check if category has employees
        if ($employeeCategory->employees()->exists()) {
            return redirect()->route('employee-categories.index')
                ->with('error', 'Cannot delete category that has employees assigned to it.');
        }

        $employeeCategory->delete();

        return redirect()->route('employee-categories.index')
            ->with('success', 'Employee category deleted successfully.');
    }
}