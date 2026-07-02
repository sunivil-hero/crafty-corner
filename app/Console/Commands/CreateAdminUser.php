<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create an admin user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creating admin user...');

        // Check if admin already exists
        $existingAdmin = User::where('email', 'admin@craftycorner.co.tz')->first();
        
        if ($existingAdmin) {
            $this->info('Admin user already exists:');
            $this->info('Email: admin@craftycorner.co.tz');
            $this->info('Password: Password');
            return;
        }

        // Create admin user
        $admin = User::create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@craftycorner.co.tz',
            'password' => Hash::make('Password'),
            'phone_number' => '+255123456789',
            'role' => 'admin',
            'status' => 'active',
            'is_approved' => true,
            'email_verified_at' => now(),
        ]);

        $this->info('Admin user created successfully!');
        $this->info('Email: admin@craftycorner.co.tz');
        $this->info('Password: Password');
        $this->info('');
        $this->info('You can now log in to the admin dashboard.');
    }
}
