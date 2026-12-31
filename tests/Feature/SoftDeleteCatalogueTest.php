<?php

namespace Tests\Feature;

use App\Models\Colour;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class SoftDeleteCatalogueTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Product $product;

    private ProductVariant $variant;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->admin = User::factory()->create();
        $this->admin->forceFill(['is_admin' => true])->save();

        $type = ProductType::create(['type_name' => 'Shampoo', 'amount' => 800, 'unit' => 'ml']);

        $this->product = Product::create([
            'product_type_id' => $type->id,
            'product_name' => 'Test Shampoo',
            'product_description' => 'Suds.',
        ]);

        $this->variant = $this->makeVariant('SKU-RED', 'Ruby Red');
    }

    public function test_active_records_cannot_be_deleted(): void
    {
        $this->actingAs($this->admin)->delete(route('admin.products.destroy', $this->product))->assertStatus(409);
        $this->actingAs($this->admin)->delete(route('admin.variants.destroy', $this->variant))->assertStatus(409);

        $this->assertNotSoftDeleted($this->product);
        $this->assertNotSoftDeleted($this->variant);
    }

    public function test_only_administrators_can_delete(): void
    {
        $this->archive($this->product, $this->variant);
        $customer = User::factory()->create();

        $this->actingAs($customer)->delete(route('admin.products.destroy', $this->product))->assertForbidden();
        $this->actingAs($customer)->delete(route('admin.variants.destroy', $this->variant))->assertForbidden();

        $this->assertNotSoftDeleted($this->product);
        $this->assertNotSoftDeleted($this->variant);
    }

    public function test_delete_controls_appear_only_for_archived_records(): void
    {
        $page = route('admin.products.show', $this->product);

        $this->actingAs($this->admin)->get($page)
            ->assertDontSee('action="'.route('admin.products.destroy', $this->product).'"', false)
            ->assertDontSee('action="'.route('admin.variants.destroy', $this->variant).'"', false);

        $this->archive($this->product, $this->variant);

        $this->actingAs($this->admin)->get($page)
            ->assertSee('action="'.route('admin.products.destroy', $this->product).'"', false)
            ->assertSee('action="'.route('admin.variants.destroy', $this->variant).'"', false);
    }

    public function test_deleting_a_variant_hides_it_but_keeps_the_row_and_stock(): void
    {
        $this->archive($this->variant);

        $this->actingAs($this->admin)->delete(route('admin.variants.destroy', $this->variant))
            ->assertRedirect(route('admin.products.show', $this->product));

        $this->assertSoftDeleted($this->variant);
        $this->assertDatabaseHas('product_variants', ['id' => $this->variant->id, 'sku' => 'SKU-RED', 'stock_quantity' => 10]);
        $this->get(route('admin.products.show', $this->product))->assertDontSee('SKU-RED');
        $this->get(route('admin.variants.edit', $this->variant))->assertNotFound();
    }

    public function test_deleting_a_product_leaves_its_variants_alone_and_hides_it_everywhere(): void
    {
        $archived = $this->makeVariant('SKU-BLUE', 'Electric Blue');
        $this->archive($archived, $this->product);

        $this->actingAs($this->admin)->delete(route('admin.products.destroy', $this->product))
            ->assertRedirect(route('admin.inventory'));

        $this->assertSoftDeleted($this->product);
        $this->assertNotSoftDeleted($this->variant);
        $this->assertTrue($this->variant->fresh()->is_active);
        $this->assertFalse($archived->fresh()->is_active);

        $this->get(route('admin.inventory'))->assertOk()->assertSee('Product deleted successfully.')->assertDontSee('Test Shampoo');
        $this->get(route('products.index'))->assertOk()->assertDontSee('Test Shampoo');
        $this->get(route('products.show', $this->product))->assertNotFound();
        $this->get(route('admin.variants.edit', $this->variant))->assertNotFound();
        $this->patch(route('admin.variants.toggle-status', $this->variant))->assertNotFound();
    }

    public function test_order_history_and_cancellation_still_work_after_deletion(): void
    {
        $order = $this->placeOrder(3);
        $this->archive($this->product, $this->variant);
        $this->variant->delete();
        $this->product->delete();

        // Older orders have no name snapshot and rely on the relationship.
        $order->items()->update(['product_name' => null, 'variant_name' => null]);

        $this->actingAs($this->admin)->get(route('admin.orders.show', $order))
            ->assertOk()->assertSee('Test Shampoo')->assertSee('Ruby Red');
        $this->get(route('checkout.confirmation', $order))->assertOk()->assertSee('Test Shampoo');

        $this->patch(route('admin.orders.status', $order), ['order_status' => 'cancelled'])->assertSessionHasNoErrors();

        $this->assertSame(10, ProductVariant::withTrashed()->find($this->variant->id)->stock_quantity);
        $this->assertSame($this->variant->id, $order->items()->first()->product_variant_id);
    }

    public function test_a_deleted_variant_cannot_be_bought_and_can_be_removed_from_the_crate(): void
    {
        $this->archive($this->variant);
        $this->variant->delete();

        $this->post(route('crate.store'), ['variant_id' => $this->variant->id, 'quantity' => 1])
            ->assertSessionHasErrors('variant_id');

        $this->withSession(['crate' => [$this->variant->id => 1]])
            ->patch(route('crate.update', $this->variant), ['quantity' => 2])
            ->assertRedirect(route('crate.index'))
            ->assertSessionHas('crate', []);

        $this->withSession(['crate' => [$this->variant->id => 1]])
            ->delete(route('crate.destroy', $this->variant))
            ->assertSessionHas('crate', []);

        $this->actingAs($this->admin)->withSession(['crate' => [$this->variant->id => 1]])
            ->get(route('checkout.index'))->assertRedirect(route('crate.index'));
    }

    public function test_deleted_records_keep_their_identifiers_reserved(): void
    {
        $standard = $this->makeVariant('SKU-STD', null);
        $this->archive($standard, $this->variant, $this->product);
        $standard->delete();

        $this->actingAs($this->admin)->post(route('admin.variants.store', $this->product), [
            'colour_mode' => 'standard', 'sku' => 'SKU-NEW', 'price' => 5, 'stock_quantity' => 1,
        ])->assertSessionHasErrors('colour_mode');

        $this->variant->delete();
        $this->get(route('admin.variants.create', $this->product))->assertOk()->assertDontSee('Ruby Red');

        $this->product->delete();
        $replacement = Product::create([
            'product_type_id' => $this->product->product_type_id,
            'product_name' => 'Test Shampoo',
            'product_description' => 'Again.',
        ]);

        $this->assertSame('test-shampoo-2', $replacement->slug);
    }

    public function test_restore_returns_deleted_records_as_archived_and_is_idempotent(): void
    {
        $independentlyArchived = $this->makeVariant('SKU-BLUE', 'Electric Blue');
        $active = $this->makeVariant('SKU-GRN', 'Glow Green');
        $this->archive($independentlyArchived, $this->variant, $this->product);
        $this->variant->delete();
        $this->product->delete();
        $this->enableRestore();

        $this->artisan('catalogue:restore-deleted')
            ->expectsOutputToContain('Restored 1 product(s) and 1 variant(s)')->assertSuccessful();

        $this->assertNotSoftDeleted($this->product);
        $this->assertNotSoftDeleted($this->variant);
        $this->assertFalse($this->product->fresh()->is_active);
        $this->assertFalse($this->variant->fresh()->is_active);
        $this->assertFalse($independentlyArchived->fresh()->is_active);
        $this->assertTrue($active->fresh()->is_active);

        $this->artisan('catalogue:restore-deleted')
            ->expectsOutputToContain('Restored 0 product(s) and 0 variant(s)')->assertSuccessful();
    }

    public function test_restore_does_nothing_unless_enabled_in_the_demo_environment(): void
    {
        $this->archive($this->variant);
        $this->variant->delete();

        foreach ([['production', true], ['local', true], ['demo', false]] as [$environment, $flag]) {
            $this->app['env'] = $environment;
            config(['demo.auto_restore' => $flag]);

            $this->artisan('catalogue:restore-deleted')->assertSuccessful();

            $this->assertSoftDeleted($this->variant);
        }
    }

    public function test_restore_is_scheduled_for_midnight_in_london(): void
    {
        $this->artisan('schedule:list')->assertSuccessful();

        $event = collect($this->app->make(Schedule::class)->events())
            ->first(fn ($event) => str_contains($event->command ?? '', 'catalogue:restore-deleted'));

        $this->assertSame('0 0 * * *', $event->expression);
        $this->assertSame('Europe/London', $event->timezone);
        $this->assertFalse($event->filtersPass($this->app));

        $this->enableRestore();
        $this->assertTrue($event->filtersPass($this->app));

        // Midnight London is 23:00 UTC during British Summer Time.
        Carbon::setTestNow('2027-06-30 23:00:00 UTC');
        $this->assertTrue($event->isDue($this->app));
    }

    private function enableRestore(): void
    {
        $this->app['env'] = 'demo';
        config(['demo.auto_restore' => true]);
    }

    private function makeVariant(string $sku, ?string $colourName): ProductVariant
    {
        $colour = $colourName
            ? Colour::create(['colour_name' => $colourName, 'colour' => '#000000'])
            : null;

        return $this->product->variants()->create([
            'colour_id' => $colour?->id,
            'sku' => $sku,
            'price' => 9.95,
            'stock_quantity' => 10,
        ]);
    }

    private function archive(Product|ProductVariant ...$records): void
    {
        foreach ($records as $record) {
            $record->forceFill(['is_active' => false])->save();
        }
    }

    private function placeOrder(int $quantity): Order
    {
        $this->actingAs($this->admin)
            ->withSession(['crate' => [$this->variant->id => $quantity]])
            ->post(route('checkout.store'), [
                'address_line_1' => '1 Test Street',
                'town_city' => 'London',
                'postcode' => 'AB1 2CD',
            ])->assertSessionHasNoErrors();

        return Order::firstOrFail();
    }
}
