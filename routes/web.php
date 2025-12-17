<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;

Route::get('/', [EmployeeController::class, 'index']);
Route::post('/store', [EmployeeController::class, 'store'])->name('employee.store');

Route::get('/employee-list', [EmployeeController::class, 'list'])->name('employee.list');
