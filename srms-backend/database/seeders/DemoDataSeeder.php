<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Student;
use App\Models\Department;
use App\Models\Program;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles if not exist
        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['guard_name' => 'web']);
        $instructorRole = Role::firstOrCreate(['name' => 'instructor'], ['guard_name' => 'web']);
        $studentRole = Role::firstOrCreate(['name' => 'student'], ['guard_name' => 'web']);
        $registrarRole = Role::firstOrCreate(['name' => 'registrar'], ['guard_name' => 'web']);

        // Create demo department
        $department = Department::firstOrCreate(
            ['code' => 'CSE'],
            ['name' => 'Computer Science & Engineering']
        );

        // Create demo program
        $program = Program::firstOrCreate(
            ['code' => 'BSCSE'],
            [
                'name' => 'Bachelor of Science in Computer Science & Engineering',
                'duration_years' => 4,
                'department_id' => $department->id,
            ]
        );

        // Create demo admin user
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@demo.edu'],
            [
                'name' => 'System Administrator',
                'password' => bcrypt('Admin@1234'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
        $adminUser->assignRole($adminRole);

        // Create demo instructor user
        $instructorUser = User::firstOrCreate(
            ['email' => 'instructor@demo.edu'],
            [
                'name' => 'Dr. John Doe',
                'password' => bcrypt('Instructor@1234'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
        $instructorUser->assignRole($instructorRole);

        // Create demo student user
        $studentUser = User::firstOrCreate(
            ['email' => 'student@demo.edu'],
            [
                'name' => 'Jane Smith',
                'password' => bcrypt('Student@1234'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
        $studentUser->assignRole($studentRole);

        // Create student profile
        Student::firstOrCreate(
            ['user_id' => $studentUser->id],
            [
                'program_id' => $program->id,
                'enrollment_date' => now()->subYears(2),
                'status' => 'active',
            ]
        );

        $this->command->info('Demo data seeded successfully!');
        $this->command->line('Demo Admin: admin@demo.edu / Admin@1234');
        $this->command->line('Demo Instructor: instructor@demo.edu / Instructor@1234');
        $this->command->line('Demo Student: student@demo.edu / Student@1234');
    }
}
