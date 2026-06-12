<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $roles = [
            [
                'name'         => 'admin',
                'display_name' => 'Administrator',
                'description'  => 'Full system access. Manages users, settings, and all academic operations.',
            ],
            [
                'name'         => 'registrar',
                'display_name' => 'Registrar',
                'description'  => 'Manages student registrations, approvals, transcripts, and semester operations.',
            ],
            [
                'name'         => 'department_head',
                'display_name' => 'Department Head',
                'description'  => 'Oversees department courses, instructors, and approves grades.',
            ],
            [
                'name'         => 'instructor',
                'display_name' => 'Instructor',
                'description'  => 'Manages course offerings, attendance, and grade submissions.',
            ],
            [
                'name'         => 'student',
                'display_name' => 'Student',
                'description'  => 'Registers for courses, views grades, attendance, and notifications.',
            ],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['name' => $role['name']],                 // Match by unique name
                [
                    'display_name' => $role['display_name'],
                    'description'  => $role['description'],
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ]
            );
        }
    }
}
