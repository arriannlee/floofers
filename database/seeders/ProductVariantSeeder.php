<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Colour;
use App\Models\ProductVariant;

class ProductVariantSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Floofers Colour Shampoo',
                'code' => 'SHA',
                'price' => 19.95,
            ],
            [
                'name' => 'Floofers Colour Stain Gel',
                'code' => 'GEL',
                'price' => 12.95,
            ],
            [
                'name' => 'Floofers Glitter Gel',
                'code' => 'GLI',
                'price' => 9.95,
            ],
        ];

        $colourCodes = [
            'Electric Blue' => 'BLU',
            'Midnight Black' => 'BLK',
            'Glow Green' => 'GRN',
            'Tangerine Twist' => 'ORG',
            'Candy Pink' => 'PNK',
            'Neon Purple' => 'PUR',
            'Ruby Red' => 'RED',
            'Sunshine Yellow' => 'YLW',
        ];

        foreach ($products as $productData) {

            $product = Product::withTrashed()->where(
                'product_name',
                $productData['name']
            )->firstOrFail();

            foreach ($colourCodes as $colourName => $colourCode) {

                $colour = Colour::where(
                    'colour_name',
                    $colourName
                )->firstOrFail();

                $sku = 'FLO-' . $productData['code'] . '-' . $colourCode;

                ProductVariant::withTrashed()->updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'colour_id' => $colour->id,
                    ],
                    [
                        'sku' => $sku,
                        'price' => $productData['price'],
                        'stock_quantity' => 0,
                    ]
                );
            }
        }
    }
}
