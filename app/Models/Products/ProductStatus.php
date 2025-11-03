<?php

namespace App\Models\Products;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductStatus extends Model
{
    use HasFactory;

    protected $table = 'product_statuses';
    protected $primaryKey = 'id';

    protected $fillable = ['name'];

    public function products()
    {
        return $this->hasMany(Product::class, 'status_id');
    }
}