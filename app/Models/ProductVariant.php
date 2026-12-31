<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariant extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'product_id',
        'colour_id',
        'sku',
        'price',
        'stock_quantity',
        'variant_image',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function colour()
    {
        return $this->belongsTo(Colour::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
