<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Admin User
        User::create([
            'name' => 'Jenny Admin',
            'email' => 'admin@jenny.com',
            'password' => Hash::make('password'),
            'address' => '123 Main Street, Karachi',
            'cell_phone' => '0300-1234567',
            'work_phone' => '021-1234567',
            'date_of_birth' => '1985-01-01',
            'category' => 'vip',
            'remarks' => 'Store owner'
        ]);

        // Test Customer
        User::create([
            'name' => 'Test Customer',
            'email' => 'customer@test.com',
            'password' => Hash::make('password'),
            'address' => '456 Customer Road, Lahore',
            'cell_phone' => '0300-7654321',
            'date_of_birth' => '1990-05-15',
            'category' => 'regular',
            'remarks' => 'Test customer'
        ]);

        // Categories
        $cosmetics = Category::create(['name' => 'Cosmetics', 'description' => 'Makeup products']);
        $jewelry = Category::create(['name' => 'Jewelry', 'description' => 'Imitation jewelry']);
        $skincare = Category::create(['name' => 'Skincare', 'description' => 'Skin care products']);

        // Products
        Product::create([
            'name' => 'Red Matte Lipstick',
            'description' => 'Long lasting matte lipstick',
            'price' => 1200,
            'stock' => 50,
            'category_id' => $cosmetics->id
        ]);

        Product::create([
            'name' => 'Pearl Necklace',
            'description' => 'Beautiful pearl necklace',
            'price' => 2500,
            'stock' => 20,
            'category_id' => $jewelry->id
        ]);

        Product::create([
            'name' => 'Face Cream',
            'description' => 'Moisturizing face cream',
            'price' => 800,
            'stock' => 30,
            'category_id' => $skincare->id
        ]);

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('👤 Admin Login: admin@jenny.com / password');
        $this->command->info('👤 Customer Login: customer@test.com / password');
    }
}