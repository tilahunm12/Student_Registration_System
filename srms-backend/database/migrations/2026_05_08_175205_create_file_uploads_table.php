<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('file_uploads', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();
            $table->foreignId('uploader_id')
                  ->constrained('users')
                  ->cascadeOnDelete();
            $table->foreignId('course_offering_id')
                  ->nullable()
                  ->constrained('course_offerings')
                  ->nullOnDelete();
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->string('original_name', 255);          // Original uploaded filename
            $table->string('file_name', 255);              // Stored filename (hashed)
            $table->string('file_path', 500);              // Storage path
            $table->unsignedBigInteger('file_size')->nullable(); // Bytes
            $table->string('mime_type', 100)->nullable();  // e.g. application/pdf
            $table->enum('category', [
                'lecture_note',
                'assignment',
                'lab_manual',
                'syllabus',
                'exam',
                'other',
            ])->default('other');
            $table->enum('visibility', [
                'public',
                'students_only',
                'instructors_only',
            ])->default('students_only');
            $table->unsignedInteger('download_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamp('uploaded_at')->useCurrent();
            $table->timestamps();
            $table->softDeletes();

            $table->index('category');
            $table->index('visibility');
            $table->index('is_active');
            $table->index('download_count');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('file_uploads');
    }
};
