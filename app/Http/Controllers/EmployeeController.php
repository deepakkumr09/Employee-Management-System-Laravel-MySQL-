<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Qualification;
use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function profile()
    {
        $employee = Auth::user();
        return view('employee.profile', compact('employee'));
    }

    public function updateProfile(Request $request)
    {
        $employee = Auth::user();
        
        $request->validate([
            'full_name' => 'required|string|max:255',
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

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old picture
            if ($employee->profile_picture) {
                Storage::disk('public')->delete($employee->profile_picture);
            }
            $profilePicture = $request->file('profile_picture')->store('profile_pictures', 'public');
            $employee->profile_picture = $profilePicture;
        }

        // Update employee data
        $employee->update([
            'full_name' => $request->full_name,
            'date_of_birth' => $request->date_of_birth,
            'permanent_address_line1' => $request->permanent_address_line1,
            'permanent_address_line2' => $request->permanent_address_line2,
            'permanent_city' => $request->permanent_city,
            'permanent_state' => $request->permanent_state,
            'current_address_line1' => $request->current_address_line1,
            'current_address_line2' => $request->current_address_line2,
            'current_city' => $request->current_city,
            'current_state' => $request->current_state,
        ]);

        // Update qualifications
        $employee->qualifications()->delete();
        foreach ($request->qualifications as $qualification) {
            Qualification::create([
                'employee_id' => $employee->id,
                'qualification' => $qualification,
            ]);
        }

        // Update experiences
        $employee->experiences()->delete();
        foreach ($request->experiences as $experience) {
            Experience::create([
                'employee_id' => $employee->id,
                'experience' => $experience,
            ]);
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Profile updated successfully!']);
        }

        return back()->with('success', 'Profile updated successfully!');
    }
}