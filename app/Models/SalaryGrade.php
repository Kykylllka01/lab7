<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryGrade extends Model
{
    use HasFactory;

    protected $primaryKey = 'grade_id';

    protected $fillable = ['grade_name', 'base_salary', 'bonus_percent'];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'grade_id');
    }
}
