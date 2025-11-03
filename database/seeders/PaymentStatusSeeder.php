<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'pending'],
            ['name' => 'paid'],
            ['name' => 'failed'],
            ['name' => 'expired'],
            ['name' => 'refunded'],
        ];

        DB::table('payment_statuses')->insert($statuses);
        
        $this->command->info('Payment statuses seeded successfully!');
        $this->command->info('Statuses: pending, paid, failed, expired, refunded');
    }
}