<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AdminController;



Route::get('/', function () {
    return view('welcome'); 
})->name('welcome');

// Default fallback login for Employee
Route::get('/default-login', function () {
    return redirect()->route('employee.login');
})->name('login');

// Default fallback login for Admin
Route::get('/default-admin-login', function () {
    return redirect()->route('admin.login');
})->name('admin.login.default');


// Employee Routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('employee.register');
Route::post('/register', [AuthController::class, 'register'])->name('employee.register.post');
Route::get('/login', [AuthController::class, 'showEmployeeLogin'])->name('employee.login');
Route::post('/login', [AuthController::class, 'employeeLogin'])->name('employee.login.post');

// Employee Protected Routes
Route::middleware('auth:web')->group(function () {
    Route::get('/profile', [EmployeeController::class, 'profile'])->name('employee.profile');
    Route::post('/profile/update', [EmployeeController::class, 'updateProfile'])->name('employee.profile.update');
    Route::post('/logout', [AuthController::class, 'employeeLogout'])->name('employee.logout');
});

// Admin Routes
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');

// Admin Protected Routes
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/employees', [AdminController::class, 'employees'])->name('admin.employees');
    Route::get('/admin/employee/{id}', [AdminController::class, 'viewEmployee'])->name('admin.employee.view');
    Route::post('/admin/logout', [AuthController::class, 'adminLogout'])->name('admin.logout');
});