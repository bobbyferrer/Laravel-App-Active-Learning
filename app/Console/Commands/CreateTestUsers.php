<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CreateTestUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:test-users';


    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create test users for authorization testing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creating test users for authorization testing...');

        // Create test visitors
        $visitor1 = User::firstOrCreate(
            ['email' => 'testvisitor@example.com'],
            [
                'name' => 'Test Visitor',
                'password' => Hash::make('password123'),
                'is_manager' => false,
                'is_visitor' => true,
            ]
        );

        $visitor2 = User::firstOrCreate(
            ['email' => 'visitor2@example.com'],
            [
                'name' => 'Visitor Two',
                'password' => Hash::make('password123'),
                'is_manager' => false,
                'is_visitor' => true,
            ]
        );

        // Create test manager
        $manager = User::firstOrCreate(
            ['email' => 'testmanager@example.com'],
            [
                'name' => 'Test Manager',
                'password' => Hash::make('password123'),
                'is_manager' => true,
                'is_visitor' => true,
            ]
        );

        $this->info('Test users created successfully:');
        $this->line('- testvisitor@example.com (Visitor)');
        $this->line('- visitor2@example.com (Visitor)');
        $this->line('- testmanager@example.com (Manager)');
        $this->line('Password for all accounts: password123');
    }
}
