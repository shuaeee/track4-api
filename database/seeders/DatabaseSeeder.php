<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin user for testing authentication
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        // Sample categories
        $electronics = Category::create(['name' => 'Electronics']);
        $fashion     = Category::create(['name' => 'Fashion']);

        // Sample products (with image path column from your migration)
        Product::create([
            'name'        => 'Laptop',
            'description' => 'Sample laptop product.',
            'price'       => 50000,
            'category_id' => $electronics->id,
            'image'       => null, // or 'products/sample-laptop.png'
        ]);

        Product::create([
            'name'        => 'T‑Shirt',
            'description' => 'Sample t‑shirt product.',
            'price'       => 500,
            'category_id' => $fashion->id,
            'image'       => null,
        ]);
    }
}

