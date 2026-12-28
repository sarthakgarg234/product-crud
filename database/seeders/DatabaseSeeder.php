<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first(); // sabse pehla registered user

        if (! $user) {
            $this->command->warn('Pehle koi user register karein, phir seeder chalayein.');
            return;
        }

        Product::factory(25)->create(['user_id' => $user->id]);
    }
}