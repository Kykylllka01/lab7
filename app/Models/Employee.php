<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $primaryKey = 'emp_id';

    protected $fillable = ['first_name', 'last_name', 'email', 'hire_date', 'foto', 'salary', 'is_active', 'dept_id', 'pos_id', 'grade_id'];

    protected $casts = [
        'hire_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class, 'dept_id');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'pos_id');
    }

    public function salaryGrade()
    {
        return $this->belongsTo(SalaryGrade::class, 'grade_id');
    }
}
