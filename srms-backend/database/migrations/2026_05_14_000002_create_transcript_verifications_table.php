<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transcript_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->string('verification_token')->unique();
            $table->string('pdf_path')->nullable();
            $table->string('qr_code')->nullable();
            $table->enum('status', ['active', 'revoked', 'expired'])->default('active');
            $table->dateTime('verified_at')->nullable();
            $table->integer('scan_count')->default(0);
            $table->dateTime('expires_at');
            $table->timestamps();

            $table->index('verification_token');
            $table->index('student_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transcript_verifications');
    }
};
