<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ResetDemoData extends Command
{
    protected $signature = 'demo:reset {--seed : Seed demo data after reset}';
    protected $description = 'Reset demo data to initial state for presentations and testing';

    public function handle(): int
    {
        if (!$this->confirm('Are you sure you want to reset all demo data? This action cannot be undone.')) {
            return self::FAILURE;
        }

        try {
            $this->info('Resetting demo data...');

            // Clear demo user data
            $demoEmails = [
                'admin@demo.edu',
                'instructor@demo.edu',
                'student@demo.edu',
            ];

            DB::table('users')->whereIn('email', $demoEmails)->delete();

            // Clear related tables if needed
            DB::table('model_has_roles')->whereIn('model_id', function ($query) {
                $query->select('id')->from('users')->whereIn('email', $demoEmails);
            })->delete();

            $this->info('Demo data reset successfully!');

            // Optionally seed new demo data
            if ($this->option('seed')) {
                $this->info('Seeding new demo data...');
                $this->call('db:seed', ['--class' => 'Database\\Seeders\\DemoDataSeeder']);
            }

            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Error resetting demo data: ' . $e->getMessage());
            return self::FAILURE;
        }
    }
}
