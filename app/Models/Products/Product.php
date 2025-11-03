<?php

namespace App\Models\Products;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Classes\ClassModel;
use App\Models\Users\User;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';
    protected $primaryKey = 'product_id';

    protected $fillable = [
        'class_id', 'name', 'sku', 'description', 'price',
        'category_id', 'status_id', 'created_by', 'approved_by', 'approved_at'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'approved_at' => 'datetime'
    ];

        public function getRouteKeyName()
    {
        return 'product_id';
    }

    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id', 'class_id')
                    ->withDefault([
                        'full_name' => 'Kelas Tidak Ditemukan'
                    ]);
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function status()
    {
        return $this->belongsTo(ProductStatus::class, 'status_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class, 'product_id');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id');
    }

    public function extras()
    {
        return $this->hasMany(ProductExtra::class, 'product_id');
    }
}