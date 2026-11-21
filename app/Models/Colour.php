<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Colour extends Model
{
    protected $fillable = [
        'colour_name',
        'colour',
    ];

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }
}
