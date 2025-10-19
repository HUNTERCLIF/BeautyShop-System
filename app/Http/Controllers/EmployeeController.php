<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function __construct()
    { 
        $this->middleware('permission:employees.manage');
    }

    public function index()
    {
        $employees = Employee::all();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees',
            'phone' => 'required|string',
            'national_id' => 'required|string|unique:employees',
            'role' => 'required|string',
            'address' => 'nullable|string',
            'date_of_birth' => 'required|date',
            'employment_date' => 'required|date',
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'id_front_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'id_back_image' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Handle file uploads
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('employees/photos', 'public');
            $validated['photo'] = basename($photoPath);
        }

        if ($request->hasFile('id_front_image')) {
            $idFrontPath = $request->file('id_front_image')->store('employees/id_front', 'public');
            $validated['id_front_image'] = basename($idFrontPath);
        }

        if ($request->hasFile('id_back_image')) {
            $idBackPath = $request->file('id_back_image')->store('employees/id_back', 'public');
            $validated['id_back_image'] = basename($idBackPath);
        }

        Employee::create($validated);

        return redirect()->route('employees.index')->with('success', 'Employee created successfully!');
    }

    public function show(Employee $employee)
    {
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'phone' => 'required|string',
            'national_id' => 'required|string|unique:employees,national_id,' . $employee->id,
            'role' => 'required|string',
            'address' => 'nullable|string',
            'date_of_birth' => 'required|date',
            'employment_date' => 'required|date',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'id_front_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'id_back_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Handle file uploads
        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($employee->photo) {
                Storage::disk('public')->delete('employees/photos/' . $employee->photo);
            }
            $photoPath = $request->file('photo')->store('employees/photos', 'public');
            $validated['photo'] = basename($photoPath);
        }

        if ($request->hasFile('id_front_image')) {
            // Delete old front ID image
            if ($employee->id_front_image) {
                Storage::disk('public')->delete('employees/id_front/' . $employee->id_front_image);
            }
            $idFrontPath = $request->file('id_front_image')->store('employees/id_front', 'public');
            $validated['id_front_image'] = basename($idFrontPath);
        }

        if ($request->hasFile('id_back_image')) {
            // Delete old back ID image
            if ($employee->id_back_image) {
                Storage::disk('public')->delete('employees/id_back/' . $employee->id_back_image);
            }
            $idBackPath = $request->file('id_back_image')->store('employees/id_back', 'public');
            $validated['id_back_image'] = basename($idBackPath);
        }

        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully!');
    }

    public function destroy(Employee $employee)
    {
        // Delete associated files
        if ($employee->photo) {
            Storage::disk('public')->delete('employees/photos/' . $employee->photo);
        }
        if ($employee->id_front_image) {
            Storage::disk('public')->delete('employees/id_front/' . $employee->id_front_image);
        }
        if ($employee->id_back_image) {
            Storage::disk('public')->delete('employees/id_back/' . $employee->id_back_image);
        }

        $employee->update(['is_active' => false]);
        return redirect()->route('employees.index')->with('success', 'Employee deactivated successfully!');
    }
}