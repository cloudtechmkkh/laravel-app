<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Stock;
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
        // User::factory(10)->create();

        $this->call([
            OwnerSeeder::class,
            AdminSeeder::class,
            ShopSeeder::class,
            ImageSeeder::class,
            CategorySeeder::class,
            // StockSeeder::class,
            UserSeeder::class,
        ]);

        Product::factory(100)->create();
        Stock::factory(100)->create();
    }
}
