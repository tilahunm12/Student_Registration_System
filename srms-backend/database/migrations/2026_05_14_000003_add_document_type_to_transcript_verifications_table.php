<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transcript_verifications', function (Blueprint $table) {
            if (! Schema::hasColumn('transcript_verifications', 'document_type')) {
                $table->string('document_type', 30)->default('transcript')->after('verification_token');
                $table->index(['student_id', 'document_type', 'status']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('transcript_verifications', function (Blueprint $table) {
            if (Schema::hasColumn('transcript_verifications', 'document_type')) {
                $table->dropIndex(['student_id', 'document_type', 'status']);
                $table->dropColumn('document_type');
            }
        });
    }
};
