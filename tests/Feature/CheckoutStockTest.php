<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class CheckoutStockTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private ProductVariant $first;

    private ProductVariant $second;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->admin = User::factory()->create();
        $this->admin->forceFill(['is_admin' => true])->save();

        $type = ProductType::create(['type_name' => 'Shampoo', 'amount' => 800, 'unit' => 'ml']);
        $product = Product::create([
            'product_type_id' => $type->id,
            'product_name' => 'Test Shampoo',
            'product_description' => 'Suds.',
        ]);

        $this->first = $product->variants()->create(['sku' => 'ONE', 'price' => 5, 'stock_quantity' => 5]);
        $this->second = $product->variants()->create(['sku' => 'TWO', 'price' => 5, 'stock_quantity' => 2]);
    }

    public function test_an_order_can_take_stock_to_exactly_zero_but_no_further(): void
    {
        $this->checkout([$this->first->id => 5])->assertSessionHasNoErrors();
        $this->assertStock(0, 2);

        $this->checkout([$this->first->id => 1])->assertSessionHasErrors('crate');

        $this->assertStock(0, 2);
        $this->assertSame(1, Order::count());
    }

    public function test_insufficient_stock_on_any_item_prevents_the_whole_order(): void
    {
        $this->checkout([$this->first->id => 1, $this->second->id => 3])->assertSessionHasErrors('crate');

        $this->assertNothingWasCreated();
        $this->assertStock(5, 2);
    }

    public function test_a_failure_after_stock_was_reduced_rolls_it_back(): void
    {
        OrderItem::creating(function (OrderItem $item): void {
            if ($item->product_variant_id === $this->second->id) {
                // The first item's stock has already been reduced at this point.
                $this->assertSame(4, $this->first->fresh()->stock_quantity);

                throw new \RuntimeException('Simulated failure');
            }
        });

        $this->checkout([$this->first->id => 1, $this->second->id => 1])->assertStatus(500);

        $this->assertNothingWasCreated();
        $this->assertStock(5, 2);
    }

    public function test_stock_sold_out_midway_through_checkout_is_refused_and_rolled_back(): void
    {
        OrderItem::creating(function (OrderItem $item): void {
            if ($item->product_variant_id === $this->second->id) {
                DB::table('product_variants')->where('id', $this->second->id)->update(['stock_quantity' => 0]);
            }
        });

        $this->checkout([$this->first->id => 1, $this->second->id => 1])->assertSessionHasErrors('crate');

        $this->assertNothingWasCreated();
        // The simulated sale happened inside the same transaction, so it is undone too.
        $this->assertStock(5, 2);
    }

    public function test_cancelling_twice_restores_stock_only_once(): void
    {
        $this->checkout([$this->first->id => 3, $this->second->id => 2])->assertSessionHasNoErrors();
        $this->assertStock(2, 0);

        $status = route('admin.orders.status', Order::firstOrFail());

        $this->actingAs($this->admin)->patch($status, ['order_status' => 'cancelled'])->assertSessionHasNoErrors();
        $this->assertStock(5, 2);

        $this->actingAs($this->admin)->patch($status, ['order_status' => 'cancelled'])
            ->assertSessionHasErrors('order_status');
        $this->assertStock(5, 2);
    }

    public function test_cancelling_an_order_that_never_deducted_stock_adds_none(): void
    {
        $this->checkout([$this->first->id => 3])->assertSessionHasNoErrors();
        $order = Order::firstOrFail();
        $this->assertTrue($order->stock_deducted);

        // Orders that existed before the column was added take the default.
        DB::table('orders')->where('id', $order->id)->update(['stock_deducted' => false]);

        $this->actingAs($this->admin)->get(route('admin.orders.show', $order))
            ->assertSee('stock will be returned, because none was');

        $this->patch(route('admin.orders.status', $order), ['order_status' => 'cancelled'])
            ->assertSessionHasNoErrors();

        $this->assertSame('cancelled', $order->fresh()->order_status);
        $this->assertStock(2, 2);
    }

    /** @param array<int, int> $crate */
    private function checkout(array $crate): TestResponse
    {
        return $this->actingAs($this->admin)
            ->withSession(['crate' => $crate])
            ->post(route('checkout.store'), [
                'address_line_1' => '1 Test Street',
                'town_city' => 'London',
                'postcode' => 'AB1 2CD',
            ]);
    }

    private function assertStock(int $first, int $second): void
    {
        $this->assertSame($first, $this->first->fresh()->stock_quantity);
        $this->assertSame($second, $this->second->fresh()->stock_quantity);
    }

    private function assertNothingWasCreated(): void
    {
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertDatabaseCount('addresses', 0);
    }
}
