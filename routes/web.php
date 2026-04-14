<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\EmployeeController;

Route::get('/', [IndexController::class, 'Index'])->name('index');
Route::get('/show/{id}', [IndexController::class, 'Show'])->name('show');

Route::get('/employees/active-it', [EmployeeController::class, 'activeITEmployees'])->name('employees.active_it');
Route::get('/employees/avg-salary-dept', [EmployeeController::class, 'averageSalaryByDepartment'])->name('employees.avg_salary_dept');
Route::get('/employees/increase-salary', [EmployeeController::class, 'showSalaryIncreaseForm'])->name('employees.increase_salary');
Route::post('/employees/increase-salary', [EmployeeController::class, 'applySalaryIncrease'])->name('employees.apply_increase');
Route::get('/employees/total-fund', [EmployeeController::class, 'totalSalaryFund'])->name('employees.total_fund');
Route::get('/employees/above-avg', [EmployeeController::class, 'employeesAboveAverageSalary'])->name('employees.above_avg');
Route::get('/employees/hired-range', [EmployeeController::class, 'employeesHiredInRange'])->name('employees.hired_range');
Route::get('/employees/total-salary-dept', [EmployeeController::class, 'totalSalaryByDepartment'])->name('employees.total_salary_dept');