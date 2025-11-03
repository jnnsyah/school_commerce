<?php

namespace App\Models\Products;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductExtra extends Model
{
    use HasFactory;

    protected $table = 'product_extras';
    protected $primaryKey = 'id';

    protected $fillable = [
        'product_id', 'name', 'price', 'max_qty', 'stock_cache', 'is_active'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'max_qty' => 'integer',
        'stock_cache' => 'integer',
        'is_active' => 'boolean'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }
}