<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_offerings', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();
            $table->foreignId('semester_id')
                  ->constrained('semesters')
                  ->cascadeOnDelete();
            $table->foreignId('course_id')
                  ->constrained('courses')
                  ->cascadeOnDelete();
            $table->foreignId('instructor_id')
                  ->nullable()
                  ->constrained('instructors')
                  ->nullOnDelete();
            $table->string('section', 20)->nullable();      // e.g. A, B, Section 1
            $table->string('room', 50)->nullable();
            $table->unsignedSmallInteger('max_students')->default(50);
            $table->unsignedSmallInteger('enrolled_students')->default(0);
            $table->string('class_days', 50)->nullable();   // e.g. Mon,Wed,Fri
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->enum('delivery_mode', [
                'in_person',
                'online',
                'hybrid',
            ])->default('in_person');
            $table->enum('status', [
                'open',
                'closed',
                'cancelled',
            ])->default('open');
            $table->boolean('registration_open')->default(true);
            $table->timestamps();
            $table->softDeletes();

            // Same course can't have duplicate sections in one semester
            $table->unique(['semester_id', 'course_id', 'section'], 'uq_course_semester_section');
            $table->index('instructor_id');
            $table->index('status');
            $table->index('delivery_mode');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_offerings');
    }
};
