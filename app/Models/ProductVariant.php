<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $table = 'product_variants';

    protected $fillable = [
        'product_id',
        'name',
        'additional_price'
    ];

    protected $casts = [
        'additional_price' => 'float',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
