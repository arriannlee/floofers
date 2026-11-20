<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
use Illuminate\Http\Request;

class CrateController extends Controller
{
    public function store(Request $request)
    {
        // Validate the submitted information
        $validated = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        // Retrieve the selected product variant
        $variant = ProductVariant::findOrFail($validated['variant_id']);

        // Retrieve the existing crate
        $crate = session()->get('crate', []);

        // Use the variant ID as the crate key
        $variantId = $variant->id;

        // Check how many are already in the crate
        $existingQuantity = $crate[$variantId] ?? 0;

        // Add the requested quantity
        $newQuantity = $existingQuantity + $validated['quantity'];

        // Limit quantities to 99 for now
        if ($newQuantity > 99) {
            return back()->withErrors([
                'quantity' => 'You can only add up to 99 of each item.',
            ]);
        }

        if ($newQuantity > $variant->stock_quantity) {
            return back()->withErrors([
                'quantity' => "Sorry, only {$variant->stock_quantity} of {$variant->product->product_name} ({$variant->colour->colour_name}) are available.",
            ]);
        }

        // Save the updated quantity
        $crate[$variantId] = $newQuantity;

        // Save the crate in the session
        session()->put('crate', $crate);

        // Return to the product page
        return back()->with('success', 'Added to your crate!');
    }
    public function index()
    {
        $crate = session()->get('crate', []);

        $variants = ProductVariant::with(['product', 'colour'])
            ->whereIn('id', array_keys($crate))
            ->get();

        return view('crate.index', compact('crate', 'variants'));
    }
    public function update(Request $request, ProductVariant $variant)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $crate = session()->get('crate', []);

        if (!array_key_exists($variant->id, $crate)) {
            return redirect()->route('crate.index');
        }


        if ($validated['quantity'] > $variant->stock_quantity) {
            return redirect()
                ->route('crate.index')
                ->withErrors([
                    'quantity' => "Sorry, only {$variant->stock_quantity} of {$variant->product->product_name} ({$variant->colour->colour_name}) are available. Please reduce your quantity.",
                ]);
        }


        $crate[$variant->id] = $validated['quantity'];

        session()->put('crate', $crate);

        return redirect()->route('crate.index')
            ->with('success', 'Crate updated!');
    }
    public function destroy(ProductVariant $variant)
    {
        // Retrieve the current crate
        $crate = session()->get('crate', []);

        // Remove the selected variant
        unset($crate[$variant->id]);

        // Save the updated crate
        session()->put('crate', $crate);

        // Return to the crate page
        return redirect()->route('crate.index')
            ->with('success', 'Item removed from your crate!');
    }
}
