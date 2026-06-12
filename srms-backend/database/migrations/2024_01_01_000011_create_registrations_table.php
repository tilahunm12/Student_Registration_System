<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();
            $table->foreignId('student_id')
                  ->constrained('students')
                  ->cascadeOnDelete();
            $table->foreignId('course_offering_id')
                  ->constrained('course_offerings')
                  ->cascadeOnDelete();
            $table->foreignId('semester_id')
                  ->constrained('semesters')
                  ->cascadeOnDelete();
            $table->date('registration_date');
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'dropped',
                'locked',
            ])->default('pending');
            $table->enum('approval_status', [
                'pending',
                'approved',
                'rejected',
            ])->default('pending');
            $table->foreignId('approved_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('dropped_at')->nullable();
            $table->text('lock_reason')->nullable();
            $table->string('final_grade', 5)->nullable();  // e.g. A, B+, C
            $table->timestamps();
            $table->softDeletes();

            // Prevent duplicate registration for same course offering
            $table->unique(['student_id', 'course_offering_id'], 'uq_student_offering');
            $table->index('course_offering_id');
            $table->index('semester_id');
            $table->index('status');
            $table->index('approval_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
