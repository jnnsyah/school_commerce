<?php

namespace App\Models\Products;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use HasFactory;

    protected $table = 'product_variants';
    protected $primaryKey = 'id';

    protected $fillable = [
        'product_id', 'sku', 'name', 'price', 'status_id', 'stock_at'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock_at' => 'integer'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }

    public function status()
    {
        return $this->belongsTo(ProductStatus::class, 'status_id');
    }

    public function variantValues()
    {
        return $this->hasMany(ProductVariantValue::class, 'variant_id');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class, 'variant_id');
    }
}