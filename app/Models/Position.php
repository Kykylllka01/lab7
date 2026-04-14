<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    use HasFactory;

    protected $primaryKey = 'pos_id';

    protected $fillable = ['pos_title', 'min_salary', 'max_salary'];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'pos_id');
    }
}
