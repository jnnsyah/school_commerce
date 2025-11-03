<?php

namespace Database\Seeders;

use App\Models\Products\Product;
use App\Models\Products\ProductVariant;
use App\Models\Products\ProductVariantValue;
use App\Models\Products\ProductImage;
use App\Models\Products\ProductExtra;
use App\Models\Classes\ClassModel;
use App\Models\Users\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // ==================== RESET AUTO-INCREMENT ====================
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        DB::table('product_extras')->truncate();
        DB::table('product_variant_values')->truncate();
        DB::table('product_variants')->truncate();
        DB::table('product_images')->truncate();
        DB::table('products')->truncate();
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ==================== CREATE SAMPLE USERS JIKA TIDAK ADA ====================
        $this->createSampleUsers();

        // ==================== CREATE SAMPLE CLASSES JIKA TIDAK ADA ====================
        $this->createSampleClasses();

        // Get IDs
        $pendingStatusId = DB::table('product_statuses')->where('name', 'pending')->value('id');
        $approvedStatusId = DB::table('product_statuses')->where('name', 'approved')->value('id');
        
        $foodCategoryId = DB::table('product_categories')->where('name', 'Makanan')->value('id');
        $drinkCategoryId = DB::table('product_categories')->where('name', 'Minuman')->value('id');
        $craftCategoryId = DB::table('product_categories')->where('name', 'Kerajinan Tangan')->value('id');
        $clothingCategoryId = DB::table('product_categories')->where('name', 'Pakaian')->value('id');

        // Get users and classes
        $waliKelasUser = User::whereHas('roles', function($q) {
            $q->where('name', 'wali_kelas');
        })->first();

        $studentUsers = User::whereHas('roles', function($q) {
            $q->where('name', 'student');
        })->get();

        $guruPkwuUser = User::whereHas('roles', function($q) {
            $q->where('name', 'guru_pkwu');
        })->first();

        $classes = ClassModel::all();

        // ==================== PRODUCT 1: Keripik Pisang ====================
        $product1 = Product::create([
            'class_id' => $classes->first()->class_id,
            'name' => 'Keripik Pisang Coklat',
            'sku' => 'KP-' . time() . '-1',
            'description' => 'Keripik pisang renyah dengan lapisan coklat yang lezat, dibuat dari pisang pilihan dan coklat premium.',
            'price' => 15000,
            'category_id' => $foodCategoryId,
            'status_id' => $approvedStatusId,
            'created_by' => $studentUsers->first()->id,
            'approved_by' => $guruPkwuUser->id,
            'approved_at' => now(),
        ]);

        // Variants untuk Keripik Pisang
        $variant1a = ProductVariant::create([
            'product_id' => $product1->product_id,
            'sku' => $product1->sku . '-S',
            'name' => 'Small Pack',
            'price' => 12000,
            'status_id' => $approvedStatusId,
            'stock_at' => 50,
        ]);

        $variant1b = ProductVariant::create([
            'product_id' => $product1->product_id,
            'sku' => $product1->sku . '-L',
            'name' => 'Large Pack',
            'price' => 20000,
            'status_id' => $approvedStatusId,
            'stock_at' => 30,
        ]);

        // Variant Values
        ProductVariantValue::create([
            'variant_id' => $variant1a->id,
            'option_name' => 'Size',
            'option_value' => 'Small'
        ]);

        ProductVariantValue::create([
            'variant_id' => $variant1b->id,
            'option_name' => 'Size',
            'option_value' => 'Large'
        ]);

        // ==================== PRODUCT 2: Es Dawet ====================
        $product2 = Product::create([
            'class_id' => $classes->first()->class_id,
            'name' => 'Es Dawet Ayu',
            'sku' => 'ED-' . time() . '-2',
            'description' => 'Minuman tradisional es dawet dengan santan segar dan gula aren asli, menyegarkan di siang hari.',
            'price' => 8000,
            'category_id' => $drinkCategoryId,
            'status_id' => $approvedStatusId,
            'created_by' => $studentUsers->first()->id,
            'approved_by' => $guruPkwuUser->id,
            'approved_at' => now(),
        ]);

        // Extras untuk Es Dawet
        ProductExtra::create([
            'product_id' => $product2->product_id,
            'name' => 'Extra Susu',
            'price' => 3000,
            'max_qty' => 2,
            'stock_cache' => 20,
            'is_active' => true,
        ]);

        ProductExtra::create([
            'product_id' => $product2->product_id,
            'name' => 'Extra Gula Aren',
            'price' => 2000,
            'max_qty' => 3,
            'stock_cache' => 30,
            'is_active' => true,
        ]);

        // ==================== PRODUCT 3: Kaos Kelas ====================
        $product3 = Product::create([
            'class_id' => $classes->first()->class_id,
            'name' => 'Kaos Sablon Kelas XII TKJ',
            'sku' => 'KS-' . time() . '-3',
            'description' => 'Kaos cotton combed dengan sablon logo kelas dan nama anggota, bahan nyaman dan berkualitas.',
            'price' => 45000,
            'category_id' => $clothingCategoryId,
            'status_id' => $approvedStatusId,
            'created_by' => $studentUsers->first()->id,
            'approved_by' => $guruPkwuUser->id,
            'approved_at' => now(),
        ]);

        // Variants untuk Kaos
        $sizes = ['S', 'M', 'L', 'XL'];
        foreach ($sizes as $size) {
            $variant = ProductVariant::create([
                'product_id' => $product3->product_id,
                'sku' => $product3->sku . '-' . $size,
                'name' => 'Size ' . $size,
                'price' => 45000,
                'status_id' => $approvedStatusId,
                'stock_at' => rand(10, 25),
            ]);

            ProductVariantValue::create([
                'variant_id' => $variant->id,
                'option_name' => 'Size',
                'option_value' => $size
            ]);
        }

        // ==================== PRODUCT 4: Gantungan Kunci ====================
        $product4 = Product::create([
            'class_id' => $classes->first()->class_id,
            'name' => 'Gantungan Kunci Rajut Karakter',
            'sku' => 'GK-' . time() . '-4',
            'description' => 'Gantungan kunci handmade dengan teknik rajut, berbagai karakter lucu tersedia.',
            'price' => 12000,
            'category_id' => $craftCategoryId,
            'status_id' => $pendingStatusId, // Masih pending approval
            'created_by' => $studentUsers->first()->id,
        ]);

        // Variants untuk Gantungan Kunci
        $characters = ['Boneka Beruang', 'Kelinci', 'Anime', 'Game Character'];
        foreach ($characters as $character) {
            $variant = ProductVariant::create([
                'product_id' => $product4->product_id,
                'sku' => $product4->sku . '-' . Str::slug($character),
                'name' => $character,
                'price' => 12000,
                'status_id' => $pendingStatusId,
                'stock_at' => rand(5, 15),
            ]);

            ProductVariantValue::create([
                'variant_id' => $variant->id,
                'option_name' => 'Character',
                'option_value' => $character
            ]);
        }

        // ==================== PRODUCT 5: Tanaman Sukulen ====================
        $product5 = Product::create([
            'class_id' => $classes->first()->class_id,
            'name' => 'Tanaman Hias Sukulen Mini',
            'sku' => 'TH-' . time() . '-5',
            'description' => 'Tanaman hias sukulen dalam pot keramik mini, cocok untuk penghias meja belajar.',
            'price' => 25000,
            'category_id' => DB::table('product_categories')->where('name', 'Tanaman')->value('id'),
            'status_id' => $approvedStatusId,
            'created_by' => $studentUsers->first()->id,
            'approved_by' => $guruPkwuUser->id,
            'approved_at' => now(),
        ]);

        // Extras untuk Tanaman
        ProductExtra::create([
            'product_id' => $product5->product_id,
            'name' => 'Pot Dekorasi',
            'price' => 10000,
            'max_qty' => 1,
            'stock_cache' => 15,
            'is_active' => true,
        ]);

        ProductExtra::create([
            'product_id' => $product5->product_id,
            'name' => 'Paket Perawatan',
            'price' => 15000,
            'max_qty' => 1,
            'stock_cache' => 10,
            'is_active' => true,
        ]);

        // ==================== PRODUCT IMAGES (Sample) ====================
        $products = Product::all();
        foreach ($products as $product) {
            ProductImage::create([
                'product_id' => $product->product_id,
                'file_path' => 'products/sample-product.jpg',
                'is_primary' => true,
            ]);
        }

        $this->command->info('✅ Products module seeded successfully!');
        $this->command->info('📦 Created 5 products with variants, extras, and images');
    }

    private function createSampleUsers()
    {
        // Create Guru PKWU jika tidak ada
        if (!User::whereHas('roles', function($q) {
            $q->where('name', 'guru_pkwu');
        })->exists()) {
            
            $guruPkwu = User::create([
                'username' => 'gurupkwu',
                'password' => Hash::make('password'),
                'name' => 'Bu Sari Guru PKWU',
                'no_hp' => '081234567801',
                'gender' => 'P',
                'birth_date' => '1985-05-15',
            ]);
            $guruPkwu->assignRole('guru_pkwu');

            // Create teacher profile
            DB::table('user_teachers')->insert([
                'user_id' => $guruPkwu->id,
                'nip' => '198505152023001',
                'is_pkwu' => true,
                'is_wali_kelas' => false,
            ]);
        }

        // Create Wali Kelas jika tidak ada
        if (!User::whereHas('roles', function($q) {
            $q->where('name', 'wali_kelas');
        })->exists()) {
            
            $waliKelas = User::create([
                'username' => 'walikelas',
                'password' => Hash::make('password'),
                'name' => 'Pak Budi Wali Kelas',
                'no_hp' => '081234567802',
                'gender' => 'L',
                'birth_date' => '1980-08-20',
            ]);
            $waliKelas->assignRole('wali_kelas');

            DB::table('user_teachers')->insert([
                'user_id' => $waliKelas->id,
                'nip' => '198008202023002',
                'is_pkwu' => false,
                'is_wali_kelas' => true,
            ]);
        }

        // Create Student jika tidak ada
        if (!User::whereHas('roles', function($q) {
            $q->where('name', 'student');
        })->exists()) {
            
            $student = User::create([
                'username' => 'student1',
                'password' => Hash::make('password'),
                'name' => 'Andi Siswa',
                'no_hp' => '081234567803',
                'gender' => 'L',
                'birth_date' => '2006-03-10',
            ]);
            $student->assignRole('student');

            // Get class ID
            $classId = DB::table('classes')->value('class_id');
            
            DB::table('user_students')->insert([
                'user_id' => $student->id,
                'nisn' => '20060310001',
                'class_id' => $classId,
                'is_admin_class' => true,
            ]);
        }
    }

    private function createSampleClasses()
    {
        if (ClassModel::count() === 0) {
            // Get master data IDs
            $gradeId = DB::table('class_grades')->value('id');
            $majorId = DB::table('class_majors')->value('id');
            $sectionId = DB::table('class_sections')->value('id');
            $waliKelasId = User::whereHas('roles', function($q) {
                $q->where('name', 'wali_kelas');
            })->value('id');

            ClassModel::create([
                'grade_id' => $gradeId,
                'major_id' => $majorId,
                'section_id' => $sectionId,
                'teacher_id' => $waliKelasId,
            ]);
        }
    }
}