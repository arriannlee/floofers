<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Colour extends Model
{
public function variants()
{
    return $this->hasMany(ProductVariant::class);
}
}
