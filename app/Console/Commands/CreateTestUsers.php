<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\SellerProfile;
use Illuminate\Support\Facades\Hash;

class CreateTestUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:create-test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create test users for different roles';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creating test users...');

        // Create Admin
        $admin = $this->createUserIfNotExists([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@craftycorner.co.tz',
            'password' => Hash::make('Password'),
            'phone_number' => '+255123456789',
            'role' => 'admin',
            'status' => 'active',
            'is_approved' => true,
        ], 'Admin');

        // Create Seller
        $seller = $this->createUserIfNotExists([
            'first_name' => 'Test',
            'last_name' => 'Seller',
            'email' => 'seller@craftycorner.co.tz',
            'password' => Hash::make('Password'),
            'phone_number' => '+255123456788',
            'role' => 'seller',
            'status' => 'active',
            'is_approved' => true,
        ], 'Seller');

        // Create seller profile if seller was created
        if ($seller && !$seller->sellerProfile) {
            SellerProfile::create([
                'user_id' => $seller->id,
                'shop_name' => 'Test Craft Shop',
                'shop_slug' => 'test-craft-shop-' . $seller->id,
                'business_description' => 'A test seller account for demonstrating the marketplace functionality.',
                'location' => 'Dar es Salaam, Tanzania',
                'approval_status' => 'approved',
                'approved_at' => now(),
                'approved_by' => $admin->id ?? null,
            ]);
        }

        // Create Buyer
        $this->createUserIfNotExists([
            'first_name' => 'Test',
            'last_name' => 'Buyer',
            'email' => 'buyer@craftycorner.co.tz',
            'password' => Hash::make('Password'),
            'phone_number' => '+255123456787',
            'role' => 'buyer',
            'status' => 'active',
            'is_approved' => true,
        ], 'Buyer');

        $this->info('');
        $this->info('Test accounts created/verified:');
        $this->info('');
        $this->info('🔴 ADMIN ACCOUNT:');
        $this->info('Email: admin@craftycorner.co.tz');
        $this->info('Password: Password');
        $this->info('Access: Full system administration');
        $this->info('');
        $this->info('🟢 SELLER ACCOUNT:');
        $this->info('Email: seller@craftycorner.co.tz');
        $this->info('Password: Password');
        $this->info('Access: Product management, orders, seller dashboard');
        $this->info('');
        $this->info('🔵 BUYER ACCOUNT:');
        $this->info('Email: buyer@craftycorner.co.tz');
        $this->info('Password: Password');
        $this->info('Access: Shopping, orders, buyer dashboard');
        $this->info('');
        $this->info('All accounts are pre-approved and ready to use!');
    }

    private function createUserIfNotExists($data, $role)
    {
        $existing = User::where('email', $data['email'])->first();
        
        if ($existing) {
            $this->info("✓ {$role} user already exists: {$data['email']}");
            return $existing;
        }

        $user = User::create($data);
        $this->info("✓ Created {$role} user: {$data['email']}");
        return $user;
    }
}
