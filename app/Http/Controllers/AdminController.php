<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Colour;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\ProductType;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;


class AdminController extends Controller
{
    // ADMIN DASHBOARD
    public function index(Request $request)
    {
        // Only administrators can access this page
        abort_unless($request->user()?->is_admin, 403);

        // Total number of orders
        $totalOrders = Order::count();

        // Total value of non-cancelled orders
        $totalOrderValue = Order::where('order_status', '!=', 'cancelled')
            ->sum('total_amount');

        // Total active products
        $totalProducts = Product::where('is_active', true)->count();

        // Active variants with fewer than 5 units remaining
        $lowStockVariants = ProductVariant::where('is_active', true)
            ->whereHas('product', function ($query) {
                $query->where('is_active', true);
            })
            ->where('stock_quantity', '<', 5)
            ->count();

        // Retrieve the 10 most recent orders
        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.index', compact(
            'totalOrders',
            'totalOrderValue',
            'totalProducts',
            'lowStockVariants',
            'recentOrders'
        ));
    }

    // INDIVIDUAL ORDER DETAILS
    public function showOrder(Request $request, Order $order)
    {
        // Only administrators can access this page
        abort_unless($request->user()?->is_admin, 403);

        // Retrieve customer, address and purchased products
        $order->load([
            'user',
            'address',
            'items.productVariant.product' => fn($query) => $query->withTrashed(),
            'items.productVariant.colour',
        ]);

        return view('admin.orders.show', compact('order'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        abort_unless($request->user()?->is_admin, 403);

        $validated = $request->validate([
            'order_status' => ['required', 'in:dispatched,cancelled'],
        ]);

        DB::transaction(function () use ($order, $validated) {

            // Lock the order to prevent simultaneous status changes
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Only pending orders can change status
            if ($lockedOrder->order_status !== 'pending') {
                throw ValidationException::withMessages([
                    'order_status' => 'Only pending orders can be updated.',
                ]);
            }

            $newStatus = $validated['order_status'];

            // Return stock only if this order actually took it
            if ($newStatus === 'cancelled' && $lockedOrder->stock_deducted) {

                $items = $lockedOrder->items()
                    ->orderBy('product_variant_id')
                    ->get();

                foreach ($items as $item) {

                    $variant = ProductVariant::withTrashed()->whereKey(
                        $item->product_variant_id
                    )->lockForUpdate()->firstOrFail();

                    $variant->increment(
                        'stock_quantity',
                        $item->quantity
                    );
                }
            }

            // Save the new order status
            $lockedOrder->order_status = $newStatus;
            $lockedOrder->save();
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Order status updated successfully!');
    }


    public function inventory(Request $request)
    {
        // Only administrators can access inventory
        abort_unless($request->user()?->is_admin, 403);

        // Retrieve products, categories and variants for the stock total
        $products = Product::with(['productType', 'variants'])
            ->orderBy('product_name')
            ->get();

        // Retrieve variants in a random order
        $variants = ProductVariant::with(['product', 'colour'])
            ->whereHas('product')
            ->inRandomOrder()
            ->get();

        return view('admin.inventory', compact('variants', 'products'));
    }

    // DISPLAY ADD PRODUCT FORM
    public function createProduct(Request $request)
    {
        // Only administrators can add products
        abort_unless($request->user()?->is_admin, 403);

        // Retrieve existing product categories
        $productTypes = ProductType::orderBy('type_name')->get();

        // Display the Add Product form
        return view('admin.products.create', compact('productTypes'));
    }

    public function updateStock(Request $request, ProductVariant $variant)
    {
        abort_unless($request->user()?->is_admin, 403);
        abort_if($variant->product === null, 404);

        $validated = $request->validate([
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:99999'],
        ]);

        $variant->stock_quantity = $validated['stock_quantity'];
        $variant->save();


        return redirect()
            ->route('admin.inventory')
            ->with('success', 'Stock updated successfully!');
    }

    public function storeProduct(Request $request)
    {
        // Restrict product creation to administrators
        abort_unless($request->user()?->is_admin, 403);

        $creatingCategory = $request->input('product_type_id') === 'new';

        // Validate product details
        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:255'],
            'product_description' => ['required', 'string'],

            'product_type_id' => $creatingCategory
                ? ['required', Rule::in(['new'])]
                : ['required', 'integer', 'exists:product_types,id'],

            'new_category' => [
                Rule::requiredIf($creatingCategory),
                'nullable',
                'string',
                'max:255',
                'unique:product_types,type_name',
            ],

            'amount' => [
                Rule::requiredIf($creatingCategory),
                'nullable',
                'integer',
                'min:1',
            ],

            'unit' => [
                Rule::requiredIf($creatingCategory),
                'nullable',
                'string',
                'max:20',
            ],

            'product_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        // Store the image if one was uploaded
        $imagePath = null;

        if ($request->hasFile('product_image')) {
            $imagePath = $request->file('product_image')
                ->store('products', 'public');
        }

        try {
            DB::transaction(function () use (
                $validated,
                $creatingCategory,
                $imagePath
            ) {
                // Create a new category or use an existing one
                if ($creatingCategory) {
                    $productType = ProductType::create([
                        'type_name' => $validated['new_category'],
                        'amount' => $validated['amount'],
                        'unit' => $validated['unit'],
                    ]);

                    $productTypeId = $productType->id;
                } else {
                    $productTypeId = (int) $validated['product_type_id'];
                }

                // Create the product
                Product::create([
                    'product_type_id' => $productTypeId,
                    'product_name' => $validated['product_name'],
                    'product_description' => $validated['product_description'],
                    'product_image' => $imagePath,
                ]);
            });
        } catch (\Throwable $exception) {
            // Remove the uploaded file if the database save fails
            if ($imagePath) {
                \Illuminate\Support\Facades\Storage::disk('public')
                    ->delete($imagePath);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.inventory')
            ->with('success', 'Product created successfully!');
    }

    // DISPLAY EDIT PRODUCT FORM
    public function editProduct(Request $request, Product $product)
    {
        // Only administrators can edit products
        abort_unless($request->user()?->is_admin, 403);

        // Retrieve existing product categories
        $productTypes = ProductType::orderBy('type_name')->get();

        // Load the product's current category
        $product->load([
            'productType',
            'variants.colour',
        ]);
        return view('admin.products.edit', compact(
            'product',
            'productTypes'
        ));
    }

    // DISPLAY INDIVIDUAL PRODUCT MANAGEMENT
    public function manageProduct(Request $request, Product $product)
    {
        abort_unless($request->user()?->is_admin, 403);

        // Retrieve product details and colour variants
        $product->load([
            'productType',
            'variants' => fn($query) => $query
                ->with('colour')
                ->inRandomOrder(),
        ]);

        return view('admin.products.show', compact('product'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        // Only administrators can update products
        abort_unless($request->user()?->is_admin, 403);

        // Validate submitted product details
        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:255'],
            'product_type_id' => [
                'required',
                'integer',
                'exists:product_types,id',
            ],
            'product_description' => ['required', 'string'],
            'product_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        // Update the product details
        $product->product_name = $validated['product_name'];
        $product->product_type_id = $validated['product_type_id'];
        $product->product_description = $validated['product_description'];

        // Replace the image only when a new one is uploaded
        if ($request->hasFile('product_image')) {
            $product->product_image = $request->file('product_image')
                ->store('products', 'public');
        }

        $product->save();

        return redirect()
            ->route('admin.products.show', $product)
            ->with('success', 'Product updated successfully!');
    }


    public function editVariant(Request $request, ProductVariant $variant)
    {
        abort_unless($request->user()?->is_admin, 403);
        abort_if($variant->product === null, 404);

        $variant->load(['product', 'colour']);

        $colours = Colour::orderBy('colour_name')->get();

        return view('admin.variants.edit', compact('variant', 'colours'));
    }



    public function updateVariant(Request $request, ProductVariant $variant)
    {
        abort_unless($request->user()?->is_admin, 403);
        abort_if($variant->product === null, 404);

        $validated = $request->validate([
            'colour_mode' => [
                'required',
                Rule::in(['existing', 'new', 'standard']),
            ],
            'colour_id' => [
                'required_if:colour_mode,existing',
                'nullable',
                'integer',
                'exists:colours,id',
            ],
            'colour_name' => [
                'required_if:colour_mode,new',
                'nullable',
                'string',
                'max:255',
                Rule::unique('colours', 'colour_name'),
            ],
            'colour_hex' => [
                'required_if:colour_mode,new',
                'nullable',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],
            'sku' => [
                'required',
                'string',
                'max:255',
                Rule::unique('product_variants', 'sku')
                    ->ignore($variant->id),
            ],
            'price' => [
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
            ],
            'stock_quantity' => [
                'required',
                'integer',
                'min:0',
                'max:99999',
            ],
            'variant_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $newImage = null;
        $oldImage = $variant->variant_image;

        try {
            if ($request->hasFile('variant_image')) {
                $newImage = $request->file('variant_image')
                    ->store('variants', 'public');
            }

            DB::transaction(function () use ($validated, $variant, $newImage) {
                $colourId = null;

                if ($validated['colour_mode'] === 'existing') {
                    $colourId = $validated['colour_id'];
                }

                if ($validated['colour_mode'] === 'new') {
                    $colour = Colour::create([
                        'colour_name' => $validated['colour_name'],
                        'colour' => $validated['colour_hex'],
                    ]);

                    $colourId = $colour->id;
                }

                // Prevent duplicate colours or Standard variants
                $duplicate = ProductVariant::withTrashed()
                    ->where('product_id', $variant->product_id)
                    ->where('colour_id', $colourId)
                    ->whereKeyNot($variant->id)
                    ->exists();

                if ($duplicate) {
                    throw ValidationException::withMessages([
                        'colour_id' => 'This product already has a variant with that colour.',
                    ]);
                }

                $variant->colour_id = $colourId;
                $variant->sku = $validated['sku'];
                $variant->price = $validated['price'];
                $variant->stock_quantity = $validated['stock_quantity'];

                if ($newImage) {
                    $variant->variant_image = $newImage;
                }

                $variant->save();
            });
        } catch (\Throwable $e) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $e;
        }

        if (
            $newImage &&
            $oldImage &&
            str_starts_with($oldImage, 'variants/')
        ) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.products.show', $variant->product_id)
            ->with('success', 'Variant updated successfully!');
    }

    public function createVariant(Request $request, Product $product)
    {
        abort_unless($request->user()?->is_admin, 403);

        $usedColourIds = $product->variants()
            ->withTrashed()
            ->whereNotNull('colour_id')
            ->pluck('colour_id');

        $colours = Colour::whereNotIn('id', $usedColourIds)
            ->orderBy('colour_name')
            ->get();

        return view('admin.variants.create', compact('product', 'colours'));
    }


    public function storeVariant(Request $request, Product $product)
    {
        abort_unless($request->user()?->is_admin, 403);

        $validated = $request->validate([
            'colour_mode' => ['required', Rule::in(['existing', 'new', 'standard'])],

            'colour_id' => [
                'required_if:colour_mode,existing',
                'nullable',
                'integer',
                'exists:colours,id',
                Rule::unique('product_variants', 'colour_id')
                    ->where('product_id', $product->id),
            ],

            'colour_name' => [
                'required_if:colour_mode,new',
                'nullable',
                'string',
                'max:255',
                Rule::unique('colours', 'colour_name'),
            ],

            'colour_hex' => [
                'required_if:colour_mode,new',
                'nullable',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],

            'sku' => [
                'required',
                'string',
                'max:255',
                Rule::unique('product_variants', 'sku'),
            ],

            'price' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:99999'],

            'variant_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        // Only one standard variant per product for now.
        if (
            $validated['colour_mode'] === 'standard' &&
            $product->variants()->withTrashed()->whereNull('colour_id')->exists()
        ) {
            throw ValidationException::withMessages([
                'colour_mode' => 'This product already has a no colour variant.',
            ]);
        }

        $imagePath = null;

        try {
            // Store the image, if provided.
            if ($request->hasFile('variant_image')) {
                $imagePath = $request->file('variant_image')
                    ->store('variants', 'public');
            }

            DB::transaction(function () use ($validated, $product, $imagePath) {

                $colourId = null;

                if ($validated['colour_mode'] === 'existing') {
                    $colourId = $validated['colour_id'];
                }

                if ($validated['colour_mode'] === 'new') {
                    $colour = Colour::create([
                        'colour_name' => $validated['colour_name'],
                        'colour' => $validated['colour_hex'],
                    ]);

                    $colourId = $colour->id;
                }

                $product->variants()->create([
                    'colour_id' => $colourId,
                    'sku' => $validated['sku'],
                    'price' => $validated['price'],
                    'stock_quantity' => $validated['stock_quantity'],
                    'variant_image' => $imagePath,
                ]);
            });
        } catch (\Throwable $e) {
            // Remove an uploaded file if the database operation fails.
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.products.show', $product)
            ->with('success', 'Variant added successfully.');
    }

    public function toggleVariantStatus(Request $request, ProductVariant $variant)
    {
        abort_unless($request->user()?->is_admin, 403);
        abort_if($variant->product === null, 404);

        $variant->is_active = ! $variant->is_active;
        $variant->save();

        return redirect()
            ->route('admin.products.show', $variant->product_id)
            ->with(
                'success',
                $variant->is_active
                    ? 'Variant restored successfully.'
                    : 'Variant archived successfully.'
            );
    }

    public function toggleProductStatus(Request $request, Product $product)
    {
        abort_unless($request->user()?->is_admin, 403);

        $product->is_active = ! $product->is_active;
        $product->save();

        return redirect()
            ->route('admin.products.show', $product)
            ->with(
                'success',
                $product->is_active
                    ? 'Product restored successfully.'
                    : 'Product archived successfully.'
            );
    }

    public function destroyProduct(Request $request, Product $product)
    {
        abort_unless($request->user()?->is_admin, 403);

        // Single conditional update, so only a still-archived product is deleted.
        // Variants are deliberately left untouched.
        $deleted = Product::whereKey($product->id)
            ->where('is_active', false)
            ->delete();

        abort_if($deleted === 0, 409, 'Only archived products can be deleted.');

        return redirect()
            ->route('admin.inventory')
            ->with('success', 'Product deleted successfully.');
    }

    public function destroyVariant(Request $request, ProductVariant $variant)
    {
        abort_unless($request->user()?->is_admin, 403);
        abort_if($variant->product === null, 404);

        $deleted = ProductVariant::whereKey($variant->id)
            ->where('is_active', false)
            ->delete();

        abort_if($deleted === 0, 409, 'Only archived variants can be deleted.');

        return redirect()
            ->route('admin.products.show', $variant->product_id)
            ->with('success', 'Variant deleted successfully.');
    }

    public function orders(Request $request)
    {
        abort_unless($request->user()?->is_admin, 403);

        // Get the selected status from the URL
        $status = $request->query('status', '');

        // Only allow recognised order statuses
        $allowedStatuses = [
            'pending',
            'dispatched',
            'cancelled',
        ];

        // Retrieve orders, applying the selected filter
        $orders = Order::with('user')
            ->when(
                in_array($status, $allowedStatuses, true),
                function ($query) use ($status) {
                    $query->where('order_status', $status);
                }
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact(
            'orders',
            'status'
        ));
    }
}
