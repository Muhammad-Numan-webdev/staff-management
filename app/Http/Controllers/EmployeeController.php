<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     * GET /employees
     */
    public function index(Request $request): View
    {
        // Optional search by name or email (?search=...)
        $search = $request->query('search');

        $employees = Employee::when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%")
                             ->orwhere('department','like',"%{$search}%");
            })
            ->orderBy('id')
            ->paginate(5)
            ->withQueryString();

        return view('employees.index', compact('employees', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     * GET /employees/create
     */
    public function create(): View
    {
        return view('employees.create');
    }

    /**
     * Store a newly created resource in storage.
     * POST /employees
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateEmployee($request);

        Employee::create($validated);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee created successfully.');
    }

    /**
     * Display the specified resource.
     * GET /employees/{employee}
     */
    public function show(Employee $employee): View
    {
        return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     * GET /employees/{employee}/edit
     */
    public function edit(Employee $employee): View
    {
        return view('employees.edit', compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     * PUT/PATCH /employees/{employee}
     */
    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $validated = $this->validateEmployee($request, $employee->id);

        $employee->update($validated);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     * DELETE /employees/{employee}
     */
    public function destroy(Employee $employee): RedirectResponse
    {
        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }

    /**
     * Shared validation rules for store() and update().
     * Using route-model binding's $id lets the unique rule
     * ignore the current record when updating.
     */
    private function validateEmployee(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:employees,email' . ($ignoreId ? ",{$ignoreId}" : ''),
            'position'   => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'salary'     => 'nullable|numeric|min:0|max:99999999.99',
        ]);
    }
}
