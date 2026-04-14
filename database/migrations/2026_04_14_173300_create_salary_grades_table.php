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
    Schema::create('salary_grades', function (Blueprint $table) {
      $table->id('grade_id');
      $table->string('grade_name');
      $table->decimal('base_salary', 10, 2);
      $table->decimal('bonus_percent', 5, 2);
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('salary_grades');
  }
};