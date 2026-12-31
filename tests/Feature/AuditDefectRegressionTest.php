<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\User;
use Database\Seeders\ColourSeeder;
use Database\Seeders\ProductSeeder;
use Database\Seeders\ProductTypeSeeder;
use Database\Seeders\ProductVariantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class AuditDefectRegressionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_admin_order_page_shows_the_delivery_town(): void
    {
        $admin = $this->makeAdmin();
        $address = $admin->addresses()->create([
            'address_line_1' => '1 Test Street',
            'town_city' => 'Harrogate',
            'postcode' => 'AB1 2CD',
            'country' => 'United Kingdom',
        ]);
        $order = Order::create(['user_id' => $admin->id, 'address_id' => $address->id, 'total_amount' => 5]);

        $this->actingAs($admin)->get(route('admin.orders.show', $order))
            ->assertOk()
            ->assertSeeInOrder(['1 Test Street', 'Harrogate', 'AB1 2CD']);
    }

    public function test_catalogue_seeders_fill_an_empty_database(): void
    {
        $this->seed([
            ColourSeeder::class,
            ProductTypeSeeder::class,
            ProductSeeder::class,
            ProductVariantSeeder::class,
        ]);

        $this->assertSame(3, ProductType::count());
        $this->assertSame(3, Product::whereNotNull('slug')->count());
        $this->assertSame(24, ProductVariant::count());
        $this->assertSame(
            'Coloured Shampoo',
            Product::where('product_name', 'Floofers Colour Shampoo')->firstOrFail()->productType->type_name
        );
    }

    #[TestWith([''])]
    #[TestWith(['   '])]
    public function test_creating_a_product_with_a_blank_description_is_rejected(string $description): void
    {
        $type = $this->makeType();

        $this->actingAs($this->makeAdmin())
            ->post(route('admin.products.store'), [
                'product_name' => 'New Product',
                'product_type_id' => $type->id,
                'product_description' => $description,
            ])
            ->assertSessionHasErrors(['product_description' => 'The product description field is required.']);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_updating_a_product_with_a_blank_description_is_rejected(): void
    {
        $type = $this->makeType();
        $product = Product::create([
            'product_type_id' => $type->id,
            'product_name' => 'Original Name',
            'product_description' => 'Original description.',
        ]);

        $this->actingAs($this->makeAdmin())
            ->patch(route('admin.products.update', $product), [
                'product_name' => 'Changed Name',
                'product_type_id' => $type->id,
                'product_description' => '',
            ])
            ->assertSessionHasErrors('product_description');

        $this->assertSame('Original Name', $product->fresh()->product_name);
        $this->assertSame('Original description.', $product->fresh()->product_description);
    }

    #[TestWith(['/'])]
    #[TestWith(['/how-it-works'])]
    public function test_page_images_match_their_filenames_exactly(string $path): void
    {
        $html = $this->get($path)->assertOk()->getContent();

        preg_match_all('#<img[^>]*?\ssrc="[^"]*?/(images/[^"]+)"#', $html, $matches);

        $this->assertNotEmpty($matches[1]);

        foreach ($matches[1] as $image) {
            // file_exists() ignores case on macOS, so compare with the directory listing.
            $this->assertContains(basename($image), scandir(public_path(dirname($image))), $image);
        }
    }

    /**
     * Checks the wiring only. PHPUnit cannot run the Alpine.js that opens the photograph.
     */
    public function test_every_gallery_enlarge_button_is_wired_to_the_lightbox(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertSame(10, substr_count($html, 'aria-label="Enlarge Floofers gallery image'));
        $this->assertSame(10, substr_count($html, '@click="open($el)"'));
        $this->assertStringContainsString(':src="photo"', $html);
    }

    private function makeAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        return $admin;
    }

    private function makeType(): ProductType
    {
        return ProductType::create(['type_name' => 'Shampoo', 'amount' => 800, 'unit' => 'ml']);
    }
}
