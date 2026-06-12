<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instructors', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();
            $table->foreignId('user_id')
                  ->unique()                               // 1-to-1 with users
                  ->constrained('users')
                  ->cascadeOnDelete();
            $table->foreignId('department_id')
                  ->constrained('departments')
                  ->cascadeOnDelete();
            $table->string('employee_id', 20)->unique();   // e.g. EMP-2024-0042
            $table->string('specialization', 150)->nullable();
            $table->string('qualification', 150)->nullable();
            $table->date('hire_date')->nullable();
            $table->string('office_location', 255)->nullable();
            $table->string('office_phone', 20)->nullable();
            $table->enum('academic_rank', [
                'graduate_assistant',
                'assistant_lecturer',
                'lecturer',
                'assistant_professor',
                'associate_professor',
                'professor',
            ]);
            $table->enum('employment_type', [
                'full_time',
                'part_time',
                'contract',
            ]);
            $table->enum('status', [
                'active',
                'inactive',
                'on_leave',
            ])->default('active');
            $table->text('bio')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('academic_rank');
            $table->index('employment_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instructors');
    }
};
