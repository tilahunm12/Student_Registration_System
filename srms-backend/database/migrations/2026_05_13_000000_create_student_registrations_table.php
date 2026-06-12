<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_registrations', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email', 150)->unique();
            $table->string('phone', 20)->unique();
            $table->enum('gender', ['male', 'female']);
            $table->date('date_of_birth');
            $table->foreignId('department_id')
                  ->constrained('departments')
                  ->cascadeOnDelete();
            $table->foreignId('program_id')
                  ->constrained('programs')
                  ->cascadeOnDelete();
            $table->string('profile_photo', 255);
            $table->string('password', 255);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('student_id', 20)->nullable()->unique();
            $table->foreignId('approved_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('department_id');
            $table->index('program_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_registrations');
    }
};
