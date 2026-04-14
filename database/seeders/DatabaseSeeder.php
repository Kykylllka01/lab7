<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\Position;
use App\Models\SalaryGrade;
use App\Models\Employee;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Departments
        $it = Department::create(['dept_name' => 'IT', 'location' => 'Floor 3']);
        $hr = Department::create(['dept_name' => 'HR', 'location' => 'Floor 2']);
        $finance = Department::create(['dept_name' => 'Finance', 'location' => 'Floor 1']);

        // Positions
        $dev = Position::create(['pos_title' => 'Разработчик', 'min_salary' => 50000, 'max_salary' => 100000]);
        $manager = Position::create(['pos_title' => 'Менеджер', 'min_salary' => 70000, 'max_salary' => 120000]);

        // Salary Grades
        $junior = SalaryGrade::create(['grade_name' => 'Junior', 'base_salary' => 50000, 'bonus_percent' => 5]);
        $senior = SalaryGrade::create(['grade_name' => 'Senior', 'base_salary' => 80000, 'bonus_percent' => 10]);

        // Employees
        Employee::create([
            'first_name' => 'Иван',
            'last_name' => 'Иванов',
            'email' => 'ivan@example.com',
            'hire_date' => '2020-01-01',
            'foto' => 'ava1.jpg',
            'salary' => 55000,
            'is_active' => true,
            'dept_id' => $it->dept_id,
            'pos_id' => $dev->pos_id,
            'grade_id' => $junior->grade_id,
        ]);

        Employee::create([
            'first_name' => 'Мария',
            'last_name' => 'Петрова',
            'email' => 'maria@example.com',
            'hire_date' => '2019-05-15',
            'foto' => 'ava2.png',
            'salary' => 85000,
            'is_active' => true,
            'dept_id' => $it->dept_id,
            'pos_id' => $manager->pos_id,
            'grade_id' => $senior->grade_id,
        ]);

        Employee::create([
            'first_name' => 'Алексей',
            'last_name' => 'Сидоров',
            'email' => 'alex@example.com',
            'hire_date' => '2021-03-10',
            'foto' => 'ava3.jpg',
            'salary' => 60000,
            'is_active' => true,
            'dept_id' => $hr->dept_id,
            'pos_id' => $dev->pos_id,
            'grade_id' => $junior->grade_id,
        ]);

        Employee::create([
            'first_name' => 'Елена',
            'last_name' => 'Кузнецова',
            'email' => 'elena@example.com',
            'hire_date' => '2018-07-20',
            'foto' => 'ava4.jpg',
            'salary' => 95000,
            'is_active' => true,
            'dept_id' => $it->dept_id,
            'pos_id' => $manager->pos_id,
            'grade_id' => $senior->grade_id,
        ]);

        Employee::create([
            'first_name' => 'Дмитрий',
            'last_name' => 'Васильев',
            'email' => 'dmitry@example.com',
            'hire_date' => '2022-11-05',
            'foto' => 'ava5.jpg',
            'salary' => 50000,
            'is_active' => true,
            'dept_id' => $finance->dept_id,
            'pos_id' => $dev->pos_id,
            'grade_id' => $junior->grade_id,
        ]);

        Employee::create([
            'first_name' => 'Ольга',
            'last_name' => 'Морозова',
            'email' => 'olga@example.com',
            'hire_date' => '2017-09-12',
            'foto' => 'ava6.jpg',
            'salary' => 105000,
            'is_active' => false,
            'dept_id' => $it->dept_id,
            'pos_id' => $manager->pos_id,
            'grade_id' => $senior->grade_id,
        ]);

        Employee::create([
            'first_name' => 'Сергей',
            'last_name' => 'Новиков',
            'email' => 'sergey@example.com',
            'hire_date' => '2020-04-18',
            'foto' => 'ava7.jpg',
            'salary' => 65000,
            'is_active' => true,
            'dept_id' => $hr->dept_id,
            'pos_id' => $manager->pos_id,
            'grade_id' => $junior->grade_id,
        ]);

        Employee::create([
            'first_name' => 'Анна',
            'last_name' => 'Федорова',
            'email' => 'anna@example.com',
            'hire_date' => '2019-12-01',
            'foto' => 'ava10.jpg',
            'salary' => 75000,
            'is_active' => true,
            'dept_id' => $finance->dept_id,
            'pos_id' => $dev->pos_id,
            'grade_id' => $senior->grade_id,
        ]);
    }
}
