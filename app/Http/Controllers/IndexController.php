<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use Carbon\Carbon;

class IndexController extends Controller
{
    // Функция Index() – главная страница со списком сотрудников
    public function Index()
    {
        $header = "Сотрудники компании"; // название проекта

        // Получить всех сотрудников из базы
        $dbEmployees = Employee::with('position')->get();

        // Преобразовать в формат для вида
        $employees = $dbEmployees->map(function ($emp) {
            return [
                'id' => $emp->emp_id,
                'fullname' => $emp->first_name . ' ' . $emp->last_name,
                'phone' => $emp->email, // Используем email как телефон
                'profession' => $emp->position->pos_title ?? 'Не указана',
                'experience' => Carbon::parse($emp->hire_date)->diffInYears(now()),
                'active' => $emp->is_active ? 'Активен' : 'Неактивен',
                'email' => $emp->email,
                'hire_date' => $emp->hire_date->format('Y-m-d')
            ];
        })->toArray();

        return view('page', compact('header', 'employees'));
    }

    private function getPhotoMap(): array
    {
        return [
            1 => 'ava1.jpg',
            2 => 'ava2.png',
            3 => 'ava3.jpg',
            4 => 'ava4.jpg',
            5 => 'ava5.jpg',
            6 => 'ava6.jpg',
            7 => 'ava7.jpg',
            8 => 'ava10.jpg',
        ];
    }

    // Функция Show() – детальная страница одного сотрудника
    public function Show($id = null)
    {
        $employee = Employee::with('department', 'position', 'salaryGrade')->find($id);

        if (!$employee) {
            abort(404);
        }

        $data = [
            'fullname' => $employee->first_name . ' ' . $employee->last_name,
            'phone' => $employee->email,
            'profession' => $employee->position->pos_title ?? 'Не указана',
            'experience' => Carbon::parse($employee->hire_date)->diffInYears(now()),
            'photo' => $employee->foto ?: ($this->getPhotoMap()[$employee->emp_id] ?? 'ava1.jpg'),
            'email' => $employee->email,
            'hire_date' => $employee->hire_date->format('d.m.Y'),
            'department' => $employee->department->dept_name ?? 'Не указан',
            'salary' => $employee->salary,
            'grade' => $employee->salaryGrade->grade_name ?? 'Не указан'
        ];

        return view('details', compact('data'));
    }
}