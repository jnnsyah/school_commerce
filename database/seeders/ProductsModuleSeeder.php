<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductsModuleSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ProductStatusSeeder::class,
            ProductCategorySeeder::class,
            ProductSeeder::class,
        ]);

        $this->command->info('🎉 Products module completely seeded!');
        $this->command->info('📊 Product Statuses: pending, approved, rejected, archived');
        $this->command->info('📁 Product Categories: 8 categories');
        $this->command->info('📦 Sample Products: 5 products with variants and extras');
    }
}