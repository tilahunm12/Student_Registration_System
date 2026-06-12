<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Append-only audit trail — NO updated_at, NO soft deletes
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();
            $table->foreignId('user_id')
                  ->nullable()                             // NULL for system-triggered actions
                  ->constrained('users')
                  ->nullOnDelete();
            $table->string('action', 100);                 // e.g. approved_registration, updated_grade
            $table->string('module', 100);                 // e.g. grades, registration, auth
            $table->text('description')->nullable();       // Human-readable summary
            $table->json('old_values')->nullable();        // State before change
            $table->json('new_values')->nullable();        // State after change
            $table->string('ip_address', 45)->nullable();  // IPv4/IPv6
            $table->text('user_agent')->nullable();
            $table->string('request_method', 10)->nullable(); // HTTP verb: GET, POST, PUT, etc.
            $table->string('url', 500)->nullable();        // Request URL
            $table->enum('status', [
                'success',
                'failed',
                'warning',
            ])->default('success');
            $table->timestamp('created_at')->useCurrent(); // Append-only: no updated_at

            $table->index('user_id');
            $table->index('action');
            $table->index('module');
            $table->index('status');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
