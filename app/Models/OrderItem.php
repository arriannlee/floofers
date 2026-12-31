<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_variant_id',
        'product_name',
        'variant_name',
        'quantity',
        'unit_price',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function productVariant()
    {
        // Order history must still resolve variants that were later deleted
        return $this->belongsTo(ProductVariant::class)->withTrashed();
    }

    public function showOrder(Request $request, Order $order)
    {
        abort_unless($request->user()?->is_admin, 403);

        $order->load([
            'user',
            'address',
            'items.productVariant.product',
            'items.productVariant.colour',
        ]);

        return view('admin.orders.show', compact('order'));
    }
}
