<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_prerequisites', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();
            $table->foreignId('course_id')
                  ->constrained('courses')
                  ->cascadeOnDelete();
            $table->foreignId('prerequisite_course_id')
                  ->constrained('courses')
                  ->cascadeOnDelete();
            $table->string('minimum_grade', 5)->nullable(); // e.g. C, D, B+
            $table->timestamps();

            // Prevent duplicate prerequisite pairs
            $table->unique(['course_id', 'prerequisite_course_id'], 'uq_course_prerequisite');

            $table->index('course_id');
            $table->index('prerequisite_course_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_prerequisites');
    }
};
