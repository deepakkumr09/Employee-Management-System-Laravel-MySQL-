<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Admin;
use App\Models\Qualification;
use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
   
    public function showRegister()
    {
        return view('auth.register');
    }

    // Handle registration
    public function register(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'password' => 'required|min:6|confirmed',
            'date_of_birth' => 'required|date',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'qualifications' => 'required|array|min:1',
            'qualifications.*' => 'required|string',
            'experiences' => 'required|array|min:1',
            'experiences.*' => 'required|string',
            'permanent_address_line1' => 'required|string',
            'permanent_city' => 'required|string',
            'permanent_state' => 'required|string',
            'current_address_line1' => 'required|string',
            'current_city' => 'required|string',
            'current_state' => 'required|string',
        ]);

        // profile picture upload
        $profilePicture = null;
        if ($request->hasFile('profile_picture')) {
            $profilePicture = $request->file('profile_picture')->store('profile_pictures', 'public');
        }

        // Create employee
        $employee = Employee::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'date_of_birth' => $request->date_of_birth,
            'profile_picture' => $profilePicture,
            'permanent_address_line1' => $request->permanent_address_line1,
            'permanent_address_line2' => $request->permanent_address_line2,
            'permanent_city' => $request->permanent_city,
            'permanent_state' => $request->permanent_state,
            'current_address_line1' => $request->current_address_line1,
            'current_address_line2' => $request->current_address_line2,
            'current_city' => $request->current_city,
            'current_state' => $request->current_state,
        ]);

        // Save qualifications
        foreach ($request->qualifications as $qualification) {
            Qualification::create([
                'employee_id' => $employee->id,
                'qualification' => $qualification,
            ]);
        }

        // Save experiences
        foreach ($request->experiences as $experience) {
            Experience::create([
                'employee_id' => $employee->id,
                'experience' => $experience,
            ]);
        }

        return redirect()->route('employee.login')->with('success', 'Registration successful! Please login.');
    }

    // Show employee login
    public function showEmployeeLogin()
{
    if (Auth::guard('web')->check()) {
        return redirect()->route('employee.profile');
    }
    return view('auth.employee-login');
}

    // Handle employee login
    public function employeeLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('web')->attempt($credentials)) {
            return redirect()->route('employee.profile');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    // Show admin login
   public function showAdminLogin()
{
    if (Auth::guard('admin')->check()) {
        return redirect()->route('admin.employees');
    }
    return view('auth.admin-login');
}

    // Handle admin login
    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            return redirect()->route('admin.employees');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    // Employee logout
    public function employeeLogout()
    {
        Auth::guard('web')->logout();
        return redirect()->route('employee.login');
    }

    // Admin logout
    public function adminLogout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }
}