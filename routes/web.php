<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\EvaluationController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('departments', DepartmentController::class);
Route::resource('employees', EmployeeController::class);
Route::resource('projects', ProjectController::class);
Route::resource('assignments', AssignmentController::class);
Route::resource('evaluations', EvaluationController::class);
