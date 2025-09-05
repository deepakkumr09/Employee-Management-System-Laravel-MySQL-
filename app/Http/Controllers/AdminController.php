<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function employees()
    {
        $employees = Employee::with(['qualifications', 'experiences'])->get();
        return view('admin.employees', compact('employees'));
    }

    public function viewEmployee($id)
    {
        $employee = Employee::with(['qualifications', 'experiences'])->findOrFail($id);
        return view('admin.employee-detail', compact('employee'));
    }
}