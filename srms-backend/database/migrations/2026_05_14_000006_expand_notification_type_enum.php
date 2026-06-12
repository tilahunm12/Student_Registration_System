<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE notifications MODIFY type ENUM('info','success','warning','error','grade','attendance','registration','announcement','transcript','gpa_warning','deadline') DEFAULT 'info'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE notifications MODIFY type ENUM('info','success','warning','error','grade','attendance','registration','announcement') DEFAULT 'info'");
    }
};
