<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Makanan'],
            ['name' => 'Minuman'],
            ['name' => 'Kerajinan Tangan'],
            ['name' => 'Aksesoris'],
            ['name' => 'Pakaian'],
            ['name' => 'Kebutuhan Sekolah'],
            ['name' => 'Tanaman'],
            ['name' => 'Lainnya'],
        ];

        DB::table('product_categories')->insert($categories);
        
        $this->command->info('Product categories seeded successfully!');
        $this->command->info('Categories: Makanan, Minuman, Kerajinan Tangan, Aksesoris, Pakaian, Kebutuhan Sekolah, Tanaman, Lainnya');
    }
}