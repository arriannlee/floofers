<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductType;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Retrieve the three product types

        $glitterGel = ProductType::where(
            'type_name',
            'Glitter Gel'
        )->firstOrFail();

        $shampoo = ProductType::where(
            'type_name',
            'Coloured Shampoo'
        )->firstOrFail();

        $gel = ProductType::where(
            'type_name',
            'Colour Stain Gel'
        )->firstOrFail();


        // Glitter Gel

        Product::withTrashed()->updateOrCreate(
            ['product_name' => 'Floofers Glitter Gel'],
            [
                'product_type_id' => $glitterGel->id,
                'product_description' => 'A little sparkle never hurt anybody! Ready to take your pup from fluffy to fabulous? Floofers Glitter Gel adds a dazzling touch of sparkle to your creative grooming adventures. Perfect for pups who love the spotlight, because why blend in when you were born to shine?',
                'product_image' => null,
            ]
        );


        // Colour Shampoo

        Product::withTrashed()->updateOrCreate(
            ['product_name' => 'Floofers Colour Shampoo'],
            [
                'product_type_id' => $shampoo->id,
                'product_description' => 'Lather. Rinse. WOW! Who said bath time had to be boring? Turn up the colour and let your pup’s personality shine! Floofers Colour Shampoo brings a splash of vibrant fun to your grooming routine. Because life’s too short for boring fur!',
                'product_image' => null,
            ]
        );


        // Colour Stain Gel

        Product::withTrashed()->updateOrCreate(
            ['product_name' => 'Floofers Colour Stain Gel'],
            [
                'product_type_id' => $gel->id,
                'product_description' => 'Bold colour. Big personality. Zero boring! For pups who were born to stand out! Floofers Colour Stain Gel is all about making a statement, whether it’s a pop of pink, a flash of blue or a full-on rainbow transformation. Unleash your creativity and let those paws do the talking!',
                'product_image' => null,
            ]
        );
    }
}
