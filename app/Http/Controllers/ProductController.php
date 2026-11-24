<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Colour;
use App\Models\ProductType;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // PRODUCT DETAIL PAGE
    public function show(Product $product)
    {
        // Prevent archived products from being viewed
        abort_unless($product->is_active, 404);

        $product->load([
            'productType',

            'variants' => function ($query) {
                $query
                    // Only retrieve active variants
                    ->where('product_variants.is_active', true)

                    // LEFT JOIN supports Standard variants without a colour
                    ->leftJoin(
                        'colours',
                        'product_variants.colour_id',
                        '=',
                        'colours.id'
                    )

                    // Maintain existing rainbow colour order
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

        // Hide products with no active variants
        abort_if($product->variants->isEmpty(), 404);

        // Retrieve complementary products for colour-matched recommendations
        $relatedVariants = ProductVariant::with(['product', 'colour'])
            ->where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->where('product_id', '!=', $product->id)
            ->whereHas('product', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('id')
            ->get();

        return view(
            'products.show',
            compact('product', 'relatedVariants')
        );
    }

    // SHOP CATALOGUE
    public function index(Request $request)
    {
        // Retrieve categories containing active products and variants
        $productTypes = ProductType::whereHas('products', function ($query) {
            $query
                ->where('is_active', true)
                ->whereHas('variants', function ($variantQuery) {
                    $variantQuery->where('is_active', true);
                });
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

        // Retrieve only active variants belonging to active products
        $variants = ProductVariant::with(['product', 'colour'])
            ->where('is_active', true)
            ->whereHas('product', function ($query) {
                $query->where('is_active', true);
            })

            // Filter by product type
            ->when($request->filled('type'), function ($query) use ($request) {
                $query->whereHas('product', function ($productQuery) use ($request) {
                    $productQuery->where(
                        'product_type_id',
                        $request->integer('type')
                    );
                });
            })

            // Filter by colour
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
