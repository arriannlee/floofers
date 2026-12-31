<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CrateController extends Controller
{
    // ADD TO CRATE
    public function store(Request $request)
    {
        $validated = $request->validate([
            'variant_id' => ['required', 'integer', Rule::exists('product_variants', 'id')->withoutTrashed()],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $variant = ProductVariant::with(['product', 'colour'])
            ->findOrFail($validated['variant_id']);

        // Prevent archived variants or products being purchased
        if (! $variant->is_active || ! $variant->product?->is_active) {
            return back()->withErrors([
                'variant_id' => 'Sorry, this product is no longer available.',
            ]);
        }

        $crate = session()->get('crate', []);
        $variantId = $variant->id;

        $existingQuantity = (int) ($crate[$variantId] ?? 0);
        $newQuantity = $existingQuantity + $validated['quantity'];

        if ($newQuantity > 99) {
            return back()->withErrors([
                'quantity' => 'You can only add up to 99 of each item.',
            ]);
        }

        if ($newQuantity > $variant->stock_quantity) {
            $optionName = $variant->colour?->colour_name ?? 'Standard';

            return back()->withErrors([
                'quantity' => "Sorry, only {$variant->stock_quantity} of {$variant->product->product_name} ({$optionName}) are available.",
            ]);
        }

        $crate[$variantId] = $newQuantity;

        session()->put('crate', $crate);

        return back()->with('success', 'Added to your crate!');
    }

    // VIEW CRATE
    public function index()
    {
        $crate = session()->get('crate', []);

        // Retrieve only variants that can still be purchased
        $variants = ProductVariant::with(['product', 'colour'])
            ->whereIn('id', array_keys($crate))
            ->where('is_active', true)
            ->whereHas('product', function ($query) {
                $query->where('is_active', true);
            })
            ->get();

        // Remove archived or unavailable variants from the session
        $availableIds = $variants->pluck('id')->map(
            fn($id) => (string) $id
        )->all();

        $crate = array_filter(
            $crate,
            fn($id) => in_array((string) $id, $availableIds, true),
            ARRAY_FILTER_USE_KEY
        );

        session()->put('crate', $crate);

        return view('crate.index', compact('crate', 'variants'));
    }

    // UPDATE CRATE QUANTITY
    public function update(Request $request, ProductVariant $variant)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $crate = session()->get('crate', []);

        if (! array_key_exists($variant->id, $crate)) {
            return redirect()->route('crate.index');
        }

        $variant->load(['product', 'colour']);

        // Block updates to archived products or variants
        if ($variant->trashed() || ! $variant->is_active || ! $variant->product?->is_active) {
            unset($crate[$variant->id]);
            session()->put('crate', $crate);

            return redirect()
                ->route('crate.index')
                ->withErrors([
                    'variant_id' => 'This product is no longer available and has been removed from your crate.',
                ]);
        }

        if ($validated['quantity'] > $variant->stock_quantity) {
            $optionName = $variant->colour?->colour_name ?? 'Standard';

            return redirect()
                ->route('crate.index')
                ->withErrors([
                    'quantity' => "Sorry, only {$variant->stock_quantity} of {$variant->product->product_name} ({$optionName}) are available. Please reduce your quantity.",
                ]);
        }

        $crate[$variant->id] = $validated['quantity'];

        session()->put('crate', $crate);

        return redirect()
            ->route('crate.index')
            ->with('success', 'Crate updated!');
    }

    // REMOVE FROM CRATE
    public function destroy(ProductVariant $variant)
    {
        $crate = session()->get('crate', []);

        unset($crate[$variant->id]);

        session()->put('crate', $crate);

        return redirect()
            ->route('crate.index')
            ->with('success', 'Item removed from your crate!');
    }
}
