<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'pending'],
            ['name' => 'approved'], 
            ['name' => 'rejected'],
            ['name' => 'archived'],
        ];

        DB::table('product_statuses')->insert($statuses);
        
        $this->command->info('Product statuses seeded successfully!');
        $this->command->info('Statuses: pending, approved, rejected, archived');
    }
}