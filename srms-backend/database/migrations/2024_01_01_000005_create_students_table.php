<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();
            $table->foreignId('user_id')
                  ->unique()                               // 1-to-1 with users
                  ->constrained('users')
                  ->cascadeOnDelete();
            $table->foreignId('program_id')
                  ->constrained('programs')
                  ->cascadeOnDelete();
            $table->string('student_id', 20)->unique();    // e.g. UOG/2025/001
            $table->year('enrollment_year');
            $table->unsignedTinyInteger('current_year')->default(1);
            $table->unsignedTinyInteger('semester_number')->default(1);
            $table->enum('gender', ['male', 'female']);
            $table->date('date_of_birth')->nullable();
            $table->text('address')->nullable();
            $table->string('emergency_contact', 100)->nullable();
            $table->string('guardian_name', 100)->nullable();
            $table->string('guardian_phone', 20)->nullable();
            $table->enum('admission_type', [
                'regular',
                'extension',
                'distance',
            ]);
            $table->enum('status', [
                'pending',
                'active',
                'suspended',
                'graduated',
                'withdrawn',
            ])->default('pending');
            $table->boolean('profile_completed')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('admission_type');
            $table->index('enrollment_year');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
