<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('title');
            $table->text('message');
            $table->enum('target', ['all', 'students', 'instructors', 'department'])->default('all');
            $table->enum('priority', ['normal', 'important', 'urgent'])->default('normal');
            $table->timestamp('publish_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('notifications_sent_at')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['target', 'is_published', 'publish_at', 'expires_at']);
            $table->index('notifications_sent_at');
            $table->index(['priority', 'created_at']);
            $table->index('department_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
