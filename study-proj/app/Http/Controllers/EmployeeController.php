<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**Display a listing of the resource.
     */
    public function index()
    {
        //GET
       
        $employees = Employee::all();
        return view('employees.index', compact('employees'));
                                                                                                 
    }    /**Show the form for creating a new resource.
     */
    public function create()
    {
        //GET
        return view('employees.create');
    }    /**Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'email' => 'required|email|max:100|unique:employees,email',
        ]); 

        //POST
        // INsERT INTO employees (name, email, position, created_at, updated_at) VALUES (?, ?, ?, ?, ?)
        $employee = Employee::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
        ]);

        // check if employee was created
        if (!$employee) {
            return back()->with('error', 'Employee not created');
        }

        return redirect()->route('employees.index')->with('success', 'Employee created successfully');
    }/**Display the specified resource.
     */
    public function show(Employee $employee)
    {
        //GET
        return view('employees.show', compact('employee'));
    }    /**Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        //GET
        return view('employees.edit', compact('employee'));
    }    /**Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        //PUT/PATCH
        $employee = tap($employee)->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
        ]);

        // check if employee was updated
        if (!$employee) {
            return back()->with('error', 'Employee not updated');
        }

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully');
    }/**Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        //DELETE
        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully');
    }
}