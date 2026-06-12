<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendance', function (Blueprint $table) {
            $table->foreignId('attendance_qr_session_id')
                ->nullable()
                ->after('attendance_method')
                ->constrained('attendance_qr_sessions')
                ->nullOnDelete();
            $table->string('ip_address', 45)->nullable()->after('remarks');
            $table->text('device_info')->nullable()->after('ip_address');
            $table->index(['course_offering_id', 'attendance_date', 'status'], 'attendance_course_date_status_idx');
        });
    }

    public function down(): void
    {
        Schema::table('attendance', function (Blueprint $table) {
            $table->dropIndex('attendance_course_date_status_idx');
            $table->dropConstrainedForeignId('attendance_qr_session_id');
            $table->dropColumn(['ip_address', 'device_info']);
        });
    }
};
