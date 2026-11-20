<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Colour;
use Illuminate\Http\Request;
use App\Models\ProductType;

class ProductController extends Controller
{
    // PRODUCT DETAIL PAGE
    public function show(Product $product)
    {
        $product->load([
            'productType',

            'variants' => function ($query) {
                $query
                    ->join(
                        'colours',
                        'product_variants.colour_id',
                        '=',
                        'colours.id'
                    )
                    ->orderByRaw("
                        CASE colours.colour_name
                            WHEN 'Ruby Red' THEN 1
                            WHEN 'Tangerine Twist' THEN 2
                            WHEN 'Sunshine Yellow' THEN 3
                            WHEN 'Glow Green' THEN 4
                            WHEN 'Electric Blue' THEN 5
                            WHEN 'Neon Purple' THEN 6
                            WHEN 'Candy Pink' THEN 7
                            WHEN 'Midnight Black' THEN 8
                            ELSE 9
                        END
                    ")
                    ->select('product_variants.*');
            },

            'variants.colour',
        ]);

        return view('products.show', compact('product'));
    }

    // SHOP CATALOGUE
    public function index(Request $request)
    {
        // Retrieve products for the sidebar
        $productTypes = ProductType::whereHas('products', function ($query) {
            $query->has('variants');
        })
            ->orderBy('type_name')
            ->get();
        // Retrieve colours in rainbow order
        $colours = Colour::orderByRaw("
            CASE colour_name
                WHEN 'Ruby Red' THEN 1
                WHEN 'Tangerine Twist' THEN 2
                WHEN 'Sunshine Yellow' THEN 3
                WHEN 'Glow Green' THEN 4
                WHEN 'Electric Blue' THEN 5
                WHEN 'Neon Purple' THEN 6
                WHEN 'Candy Pink' THEN 7
                WHEN 'Midnight Black' THEN 8
                ELSE 9
            END
        ")->get();

        // Retrieve variants with optional filters
        $variants = ProductVariant::with(['product', 'colour'])
            ->when($request->filled('type'), function ($query) use ($request) {
                $query->whereHas('product', function ($productQuery) use ($request) {
                    $productQuery->where(
                        'product_type_id',
                        $request->integer('type')
                    );
                });
            })
            ->when($request->filled('colour'), function ($query) use ($request) {
                $query->where(
                    'colour_id',
                    $request->integer('colour')
                );
            })
            ->orderBy('id')
            ->paginate(12)
            ->withQueryString();

        return view(
            'products.index',
            compact('variants', 'productTypes', 'colours')
        );
    }
}
