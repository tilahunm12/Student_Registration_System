<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();
            $table->foreignId('registration_id')
                  ->unique()                               // 1-to-1: one grade per registration
                  ->constrained('registrations')
                  ->cascadeOnDelete();
            $table->foreignId('instructor_id')
                  ->nullable()
                  ->constrained('instructors')
                  ->nullOnDelete();

            // Grade components
            $table->decimal('continuous_assessment', 5, 2)->nullable(); // e.g. 30.00
            $table->decimal('mid_exam', 5, 2)->nullable();              // e.g. 25.00
            $table->decimal('final_exam', 5, 2)->nullable();            // e.g. 50.00
            $table->decimal('total_marks', 5, 2)->nullable();           // e.g. 85.50
            $table->string('grade_letter', 5)->nullable();              // e.g. A, B+, F
            $table->decimal('grade_point', 3, 2)->nullable();           // e.g. 4.00, 3.50
            $table->text('remarks')->nullable();

            // Approval workflow
            $table->enum('status', [
                'draft',
                'submitted',
                'department_approved',
                'registrar_approved',
                'published',
                'locked',
            ])->default('draft');

            // Submission tracking
            $table->timestamp('submitted_at')->nullable();

            // Department approval tracking
            $table->foreignId('approved_by_department')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
            $table->timestamp('department_approved_at')->nullable();

            // Registrar approval tracking
            $table->foreignId('approved_by_registrar')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
            $table->timestamp('registrar_approved_at')->nullable();

            // Publication & lock tracking
            $table->timestamp('published_at')->nullable();
            $table->timestamp('locked_at')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('grade_letter');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
