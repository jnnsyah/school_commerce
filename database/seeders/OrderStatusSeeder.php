<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'pending'],
            ['name' => 'confirmed'],
            ['name' => 'processing'],
            ['name' => 'completed'],
            ['name' => 'cancelled'],
        ];

        DB::table('order_statuses')->insert($statuses);
        
        $this->command->info('Order statuses seeded successfully!');
        $this->command->info('Statuses: pending, confirmed, processing, completed, cancelled');
    }
}