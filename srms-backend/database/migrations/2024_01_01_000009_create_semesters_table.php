<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semesters', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();
            $table->string('name', 100);                    // e.g. 1st Semester AY 2024-2025
            $table->string('academic_year', 20);            // e.g. 2024-2025
            $table->unsignedTinyInteger('semester_number'); // 1, 2, 3 (summer)
            $table->date('start_date');
            $table->date('end_date');
            $table->date('registration_start');             // When students can start registering
            $table->date('registration_end');               // Registration deadline
            $table->date('add_drop_deadline')->nullable();  // Add/drop continues after registration closes
            $table->enum('status', [
                'upcoming',
                'active',
                'completed',
                'archived',
            ])->default('upcoming');
            $table->boolean('is_current')->default(false);  // Only ONE semester should be current
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Composite unique: one semester number per academic year
            $table->unique(['academic_year', 'semester_number'], 'uq_semester_year');
            $table->index('status');
            $table->index('is_current');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('semesters');
    }
};
