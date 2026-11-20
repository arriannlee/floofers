<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductType;

class ProductTypeSeeder extends Seeder
{
    public function run(): void
    {
        // Colour Stain Gel - 500ml
        ProductType::updateOrCreate(
            ['type_name' => 'Colour Stain Gel'],
            [
                'amount' => 500,
                'unit' => 'ml',
            ]
        );

        // Coloured Shampoo - 800ml
        ProductType::updateOrCreate(
            ['type_name' => 'Coloured Shampoo'],
            [
                'amount' => 800,
                'unit' => 'ml',
            ]
        );

        // Glitter Gel - 250ml
        ProductType::updateOrCreate(
            ['type_name' => 'Glitter Gel'],
            [
                'amount' => 250,
                'unit' => 'ml',
            ]
        );
    }
}
