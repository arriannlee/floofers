<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\ProductType;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    // ADMIN DASHBOARD
    public function index(Request $request)
    {
        // Only administrators can access this page
        abort_unless($request->user()?->is_admin, 403);

        // Total number of orders
        $totalOrders = Order::count();

        // Total value of orders
        $totalOrderValue = Order::sum('total_amount');

        // Total number of products
        $totalProducts = Product::count();

        // Variants with fewer than 5 units remaining
        $lowStockVariants = ProductVariant::where(
            'stock_quantity',
            '<',
            5
        )->count();

        // Retrieve the 10 most recent orders
        $recentOrders = Order::with('user')
            ->latest()
            ->take(10)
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
            'items.productVariant.product',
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

            // Return stock if the order is cancelled
            if ($newStatus === 'cancelled') {

                $items = $lockedOrder->items()
                    ->orderBy('product_variant_id')
                    ->get();

                foreach ($items as $item) {

                    $variant = ProductVariant::whereKey(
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

        // Retrieve products and their categories
        $products = Product::with('productType')
            ->orderBy('product_name')
            ->get();

        // Retrieve all product variants and their relationships
        $variants = ProductVariant::with(['product', 'colour'])
            ->orderBy('product_id')
            ->orderBy('colour_id')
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
            'product_description' => ['nullable', 'string'],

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
                    'product_description' =>
                    $validated['product_description'] ?? null,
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
}
