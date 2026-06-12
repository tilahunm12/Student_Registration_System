<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();
            $table->foreignId('department_id')
                  ->constrained('departments')
                  ->cascadeOnDelete();
            $table->string('code', 20)->unique();           // e.g. CS101, MATH201
            $table->string('title', 150);
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('credit_hours');    // Typically 1-6
            $table->unsignedTinyInteger('lecture_hours')->default(0);
            $table->unsignedTinyInteger('lab_hours')->default(0);
            $table->enum('course_type', [
                'core',
                'elective',
                'common',
            ]);
            $table->unsignedTinyInteger('year_level');      // 1, 2, 3, 4, 5...
            $table->unsignedTinyInteger('semester');         // 1 or 2
            $table->unsignedSmallInteger('max_students')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('course_type');
            $table->index('year_level');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
