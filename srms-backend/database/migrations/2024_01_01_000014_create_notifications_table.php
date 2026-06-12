<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();
            $table->string('title', 255);
            $table->text('message');
            $table->enum('type', [
                'info',
                'success',
                'warning',
                'error',
                'grade',
                'attendance',
                'registration',
                'announcement',
            ])->default('info');
            $table->json('data')->nullable();               // Flexible metadata e.g. {"course_id": 5, "gpa": 3.75}
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->string('action_url', 500)->nullable();  // Deep-link to relevant page
            $table->timestamp('expires_at')->nullable();    // Auto-expire notifications
            $table->timestamps();
            $table->softDeletes();

            $table->index('type');
            $table->index('is_read');
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
