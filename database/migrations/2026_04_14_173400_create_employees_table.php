<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('employees', function (Blueprint $table) {
      $table->id('emp_id');
      $table->string('first_name');
      $table->string('last_name');
      $table->string('email')->unique();
      $table->date('hire_date');
      $table->string('foto')->nullable();
      $table->decimal('salary', 10, 2);
      $table->boolean('is_active')->default(true);
      $table->foreignId('dept_id')->constrained('departments', 'dept_id');
      $table->foreignId('pos_id')->constrained('positions', 'pos_id');
      $table->foreignId('grade_id')->constrained('salary_grades', 'grade_id');
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('employees');
  }
};