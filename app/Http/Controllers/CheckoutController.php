<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        // Retrieve the customer's crate
        $crate = $request->session()->get('crate', []);

        // Redirect if the crate is empty
        if (empty($crate)) {
            return redirect()->route('crate.index')
                ->withErrors([
                    'crate' => 'Your crate is empty!',
                ]);
        }


        $variants = ProductVariant::with(['product', 'colour'])
            ->whereIn('id', array_keys($crate))
            ->where('is_active', true)
            ->whereHas('product', function ($query) {
                $query->where('is_active', true);
            })
            ->get();

        // Prevent checkout if any crate item has been archived
        if ($variants->count() !== count($crate)) {
            return redirect()
                ->route('crate.index')
                ->withErrors([
                    'crate' => 'One or more items are no longer available. Please review your crate.',
                ]);
        }


        // Calculate the subtotal using database prices
        $subtotal = 0;

        foreach ($variants as $variant) {
            $quantity = $crate[$variant->id] ?? 0;

            $subtotal += $variant->price * $quantity;
        }

        // Retrieve the customer's saved addresses
        $addresses = $request->user()
            ->addresses()
            ->latest()
            ->get();

        return view('checkout.index', compact(
            'crate',
            'variants',
            'subtotal',
            'addresses'
        ));
    }

    public function store(Request $request)
    {
        // 1. Validate delivery details
        $validated = $request->validate([
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'town_city' => ['required', 'string', 'max:255'],
            'county' => ['nullable', 'string', 'max:255'],
            'postcode' => ['required', 'string', 'max:20'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        // 2. Retrieve the crate
        $crate = $request->session()->get('crate', []);

        if (empty($crate)) {
            return redirect()->route('crate.index')
                ->withErrors(['crate' => 'Your crate is empty.']);
        }

        // 3. Create the order in a database transaction
        $order = DB::transaction(function () use ($request, $validated, $crate) {

            $variants = ProductVariant::whereIn('id', array_keys($crate))
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $totalPence = 0;
            $items = [];

            // 4. Validate every item and calculate prices
            if ($variants->count() !== count($crate)) {
                throw ValidationException::withMessages([
                    'crate' => 'One or more products are no longer available.',
                ]);
            }

            foreach ($variants as $variant) {

                // Check that the variant and its parent product are still active
                $variant->loadMissing('product');

                if (! $variant->is_active || ! $variant->product?->is_active) {
                    throw ValidationException::withMessages([
                        'crate' => 'One or more products have been archived and cannot be purchased. Please review your crate.',
                    ]);
                }

                $quantity = $crate[$variant->id] ?? 0;

                if (
                    !filter_var(
                        $quantity,
                        FILTER_VALIDATE_INT,
                        ['options' => ['min_range' => 1, 'max_range' => 99]]
                    )
                ) {
                    throw ValidationException::withMessages([
                        'crate' => 'An item in your crate has an invalid quantity.',
                    ]);
                }

                $quantity = (int) $quantity;


                if ($variant->stock_quantity < $quantity) {
                    $variant->loadMissing(['product', 'colour']);

                    $productName = $variant->product->product_name;
                    $colourName = $variant->colour?->colour_name ?? 'Standard';
                    $available = $variant->stock_quantity;

                    throw ValidationException::withMessages([
                        'crate' => "Sorry, we only have {$available} of {$productName} ({$colourName}) available.",
                    ]);
                }


                $unitPence = (int) round($variant->price * 100);
                $totalPence += $unitPence * $quantity;

                $items[] = [
                    'variant' => $variant,
                    'quantity' => $quantity,
                    'unit_price' => $unitPence / 100,
                ];
            }

            // 5. Save the delivery address for this customer
            $address = $request->user()->addresses()->create([
                ...$validated,
                'country' => 'United Kingdom',
            ]);

            // 6. Create the order
            $order = Order::create([
                'user_id' => $request->user()->id,
                'address_id' => $address->id,
                'order_status' => 'pending',
                'total_amount' => $totalPence / 100,
                'stock_deducted' => true,
            ]);

            // 7. Create order items and reduce stock

            foreach ($items as $item) {
                $variant = $item['variant'];

                $order->items()->create([
                    'product_variant_id' => $variant->id,
                    'product_name' => $variant->product->product_name,
                    'variant_name' => $variant->colour?->colour_name ?? 'Standard',
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                ]);

                // Conditional update so stock can never fall below zero
                $updated = ProductVariant::whereKey($variant->id)
                    ->where('stock_quantity', '>=', $item['quantity'])
                    ->decrement('stock_quantity', $item['quantity']);

                if ($updated !== 1) {
                    throw ValidationException::withMessages([
                        'crate' => 'Stock changed during checkout. Please try again.',
                    ]);
                }
            }

            return $order;
        });

        // 8. Only clear the crate after the transaction succeeds
        $request->session()->forget('crate');

        return redirect()->route('checkout.confirmation', $order);
    }


    public function confirmation(Request $request, Order $order)
    {
        // Only the customer who placed the order can view it
        abort_unless(
            $order->user_id === $request->user()->id,
            403
        );

        // Load the order's purchased products and delivery address
        $order->load([
            'items.productVariant.product' => fn($query) => $query->withTrashed(),
            'items.productVariant.colour',
            'address',
        ]);

        return view('checkout.confirmation', compact('order'));
    }
}
