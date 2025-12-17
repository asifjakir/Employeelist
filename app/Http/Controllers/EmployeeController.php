<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::latest()->get();
        return view('employees.index', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'position' => 'required',
            'office' => 'required',
            'age' => 'required|integer',
            'start_date' => 'required|date',
            'salary' => 'required|integer',
        ]);

        Employee::create($request->all());

        return redirect()->back()->with('success', 'Employee added successfully!');
    }
    public function list() {
    $employees = Employee::all(); 
    return view('employees.employeelist', compact('employees'));
}


}

