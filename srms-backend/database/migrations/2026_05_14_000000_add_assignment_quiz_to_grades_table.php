<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('grades', function (Blueprint $table) {
            if (! Schema::hasColumn('grades', 'assignment')) {
                $table->decimal('assignment', 5, 2)->nullable()->after('instructor_id');
            }

            if (! Schema::hasColumn('grades', 'quiz')) {
                $table->decimal('quiz', 5, 2)->nullable()->after('assignment');
            }
        });
    }

    public function down(): void
    {
        Schema::table('grades', function (Blueprint $table) {
            if (Schema::hasColumn('grades', 'quiz')) {
                $table->dropColumn('quiz');
            }

            if (Schema::hasColumn('grades', 'assignment')) {
                $table->dropColumn('assignment');
            }
        });
    }
};
