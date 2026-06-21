<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // create a super admin
        User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'superadmin@spiceitup.com',
            'password' => bcrypt('superadmin123'),
            'role' => 'super_admin',
        ]);
        // Create an Admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@spiceitup.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        // Create a default customer
        User::factory()->create([
            'name' => 'Test Customer',
            'email' => 'customer@spiceitup.com',
            'password' => bcrypt('customer123'),
            'role' => 'customer',
        ]);

        // Create 10 categories
        $categories = Category::factory(10)->create();

        // Create 100 products
        Product::factory(100)->create([
            'category_id' => $categories->random()->id,
        ]);
    }
}
