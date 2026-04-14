<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    public function activeITEmployees()
    {
        $employees = Employee::where('is_active', true)
            ->whereHas('department', function ($query) {
                $query->where('dept_name', 'IT');
            })
            ->with('department', 'position')
            ->get();

        return view('employees.active_it', compact('employees'));
    }

    public function averageSalaryByDepartment()
    {
        $averages = Employee::select('dept_id', DB::raw('AVG(salary) as avg_salary'))
            ->with('department')
            ->groupBy('dept_id')
            ->get();

        return view('employees.avg_salary_dept', compact('averages'));
    }

    public function showSalaryIncreaseForm()
    {
        $employees = Employee::where('is_active', true)
            ->with('position', 'department')
            ->get();

        return view('employees.increase_salary_form', compact('employees'));
    }

    public function applySalaryIncrease(Request $request)
    {
        $selectedIds = $request->input('employee_ids', []);
        $updated = 0;

        if (!empty($selectedIds)) {
            $updated = Employee::whereIn('emp_id', $selectedIds)
                ->update(['salary' => DB::raw('salary * 1.05')]);
        }

        return view('employees.salary_increased', compact('updated'));
    }

    public function totalSalaryFund()
    {
        $total = Employee::where('is_active', true)->sum('salary');

        return view('employees.total_fund', compact('total'));
    }

    public function employeesAboveAverageSalary()
    {
        $avgSalary = Employee::avg('salary');
        $employees = Employee::where('salary', '>', $avgSalary)->get();

        return view('employees.above_avg', compact('employees', 'avgSalary'));
    }

    public function employeesHiredInRange(Request $request)
    {
        $start = $request->get('start', '2020-01-01');
        $end = $request->get('end', now()->format('Y-m-d'));
        $employees = Employee::whereBetween('hire_date', [$start, $end])->get();

        return view('employees.hired_range', compact('employees', 'start', 'end'));
    }

    public function totalSalaryByDepartment()
    {
        $totals = Employee::select('dept_id', DB::raw('SUM(salary) as total_salary'))
            ->with('department')
            ->groupBy('dept_id')
            ->get();

        return view('employees.total_salary_dept', compact('totals'));
    }
}
