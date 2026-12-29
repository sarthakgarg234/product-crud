<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user (login ke baad password badal lein)
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => 'password']
        );
        $admin->forceFill(['is_admin' => true, 'email_verified_at' => now()])->save();

        // Categories
        $categories = collect(['Electronics', 'Clothing', 'Home', 'Books'])->map(fn ($name) =>
            Category::unguarded(fn () => Category::firstOrCreate([
                'user_id' => $admin->id,
                'name'    => $name,
            ]))
        );

        // Sample products (sirf tab jab abhi koi product nahi hai)
        $hasProducts = Product::withoutGlobalScope('owner')->where('user_id', $admin->id)->exists();

        if (! $hasProducts) {
            foreach (range(1, 12) as $i) {
                Product::factory()->create([
                    'user_id'     => $admin->id,
                    'category_id' => $categories->random()->id,
                ]);
            }
        }
    }
}