<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::latest()->paginate(10);

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'position' => 'required|string|max:50',
            'contact_number' => 'nullable|string|max:20',
            'specialty' => 'nullable|string|max:100',
            'rate_per_hour' => 'nullable|numeric|min:0',
            'shift' => 'nullable|string|max:20',
            'salary' => 'nullable|numeric|min:0',
        ]);

        Employee::create($validated);

        return redirect()->route('employees.index')->with('success', 'Employee added successfully.');
    }

    public function show(Employee $employee)
    {
        $employee->load('jobOrders.customer', 'jobOrders.vehicle');

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'position' => 'required|string|max:50',
            'contact_number' => 'nullable|string|max:20',
            'specialty' => 'nullable|string|max:100',
            'rate_per_hour' => 'nullable|numeric|min:0',
            'shift' => 'nullable|string|max:20',
            'salary' => 'nullable|numeric|min:0',
        ]);

        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee removed successfully.');
    }
}
