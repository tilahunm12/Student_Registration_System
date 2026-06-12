<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();
            $table->foreignId('registration_id')
                  ->constrained('registrations')
                  ->cascadeOnDelete();
            $table->foreignId('course_offering_id')
                  ->constrained('course_offerings')
                  ->cascadeOnDelete();
            $table->date('attendance_date');
            $table->time('check_in_time')->nullable();
            $table->time('check_out_time')->nullable();
            $table->enum('status', [
                'present',
                'absent',
                'late',
                'excused',
            ]);
            $table->enum('attendance_method', [
                'manual',
                'qr_code',
                'biometric',
            ])->default('manual');
            $table->foreignId('recorded_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
            $table->text('remarks')->nullable();
            $table->timestamps();

            // One attendance record per registration per day
            $table->unique(['registration_id', 'attendance_date'], 'uq_attendance_per_day');
            $table->index('attendance_date');
            $table->index('status');
            $table->index('attendance_method');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance');
    }
};
