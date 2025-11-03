<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            ['name' => 'Cash', 'provider' => 'cash', 'is_active' => true],
            ['name' => 'QRIS', 'provider' => 'midtrans', 'is_active' => true],
            ['name' => 'Transfer Bank', 'provider' => 'bank_transfer', 'is_active' => true],
        ];

        DB::table('payment_methods')->insert($methods);
        
        $this->command->info('Payment methods seeded successfully!');
        $this->command->info('Methods: Cash, QRIS, Transfer Bank');
    }
}