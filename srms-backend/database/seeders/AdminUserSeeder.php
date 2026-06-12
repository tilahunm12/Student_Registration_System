<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // Find the admin role
        $adminRole = DB::table('roles')->where('name', 'admin')->first();

        if (!$adminRole) {
            $this->command->error('Admin role not found! Run RoleSeeder first.');
            return;
        }

        DB::table('users')->updateOrInsert(
            ['email' => 'admin@srms.com'],                 // Match by unique email
            [
                'role_id'           => $adminRole->id,
                'first_name'        => 'System',
                'last_name'         => 'Administrator',
                'phone'             => '0911000000',
                'password'          => Hash::make('admin123'),
                'is_active'         => true,
                'email_verified_at' => $now,
                'created_at'        => $now,
                'updated_at'        => $now,
            ]
        );

        $this->command->info('✅ Default admin account created: admin@srms.com');
    }
}
