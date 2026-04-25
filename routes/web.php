<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('employees', EmployeeController::class);

Route::get('leave/apply', [LeaveController::class, 'create']);
Route::post('leave/store', [LeaveController::class, 'store']);

Route::get('admin/leaves', [AdminController::class, 'index']);
Route::get('admin/leaves/{id}/{status}', [AdminController::class, 'updateStatus']);
