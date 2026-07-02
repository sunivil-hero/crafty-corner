<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\SellerProfile;
use Illuminate\Support\Facades\Hash;

class TestSellerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create test seller user
        if (!User::where('email', 'testseller@example.com')->exists()) {
            $seller = User::create([
                'first_name' => 'Test',
                'last_name' => 'Seller',
                'email' => 'testseller@example.com',
                'phone_number' => '+255700000001',
                'password' => Hash::make('password'),
                'role' => 'seller',
                'status' => 'pending',
            ]);

            SellerProfile::create([
                'user_id' => $seller->id,
                'shop_name' => 'Test Crafts Shop',
                'shop_slug' => 'test-crafts-shop',
                'business_description' => 'Test shop for authentication testing',
                'approval_status' => 'pending',
                'wallet_balance_tsh' => 0,
                'lifetime_sales_tsh' => 0,
                'total_products' => 0,
            ]);

            $this->command->info('Test seller created successfully!');
            $this->command->info('Email: testseller@example.com');
            $this->command->info('Password: password');
        } else {
            $this->command->info('Test seller already exists.');
        }

        // Create test buyer user
        if (!User::where('email', 'testbuyer@example.com')->exists()) {
            User::create([
                'first_name' => 'Test',
                'last_name' => 'Buyer',
                'email' => 'testbuyer@example.com',
                'phone_number' => '+255700000002',
                'password' => Hash::make('password'),
                'role' => 'buyer',
                'status' => 'active',
            ]);

            $this->command->info('Test buyer created successfully!');
            $this->command->info('Email: testbuyer@example.com');
            $this->command->info('Password: password');
        } else {
            $this->command->info('Test buyer already exists.');
        }
    }
}
