<?php

namespace Tests\Feature\Products;

use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_can_upload_an_image_for_their_product(): void
    {
        Storage::fake('public');

        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();

        $this->actingAs($seller)->post(route('seller.products.store'), [
            'title' => 'Handmade rug',
            'price' => '120000.00',
            'stock' => 4,
            'image' => UploadedFile::fake()->image('rug.jpg', 600, 400),
        ])->assertRedirect(route('seller.products.index'));

        $product = $store->products()->sole();

        $this->assertNotNull($product->image_path);
        Storage::disk('public')->assertExists($product->image_path);
        $this->assertStringContainsString($product->image_path, (string) $product->image_url);
    }

    public function test_uploaded_file_must_be_a_supported_image(): void
    {
        Storage::fake('public');

        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();

        $this->actingAs($seller)->post(route('seller.products.store'), [
            'title' => 'Broken product',
            'price' => '1000.00',
            'stock' => 1,
            'image' => UploadedFile::fake()->create('script.php', 10, 'text/x-php'),
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseCount('products', 0);
    }

    public function test_updating_a_product_image_removes_the_old_file(): void
    {
        Storage::fake('public');

        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $product = Product::factory()->for($store)->create(['image_path' => 'products/'.$store->id.'/old.jpg']);

        Storage::disk('public')->put($product->image_path, 'old-image');

        $this->actingAs($seller)->put(route('seller.products.update', $product), [
            'title' => $product->title,
            'price' => '1000.00',
            'stock' => 2,
            'image' => UploadedFile::fake()->image('new.png', 300, 300),
        ])->assertRedirect(route('seller.products.index'));

        $product->refresh();

        Storage::disk('public')->assertMissing('products/'.$store->id.'/old.jpg');
        Storage::disk('public')->assertExists($product->image_path);
    }

    public function test_deleting_a_product_removes_its_image(): void
    {
        Storage::fake('public');

        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $product = Product::factory()->for($store)->create(['image_path' => 'products/'.$store->id.'/rug.jpg']);

        Storage::disk('public')->put($product->image_path, 'image');

        $this->actingAs($seller)
            ->delete(route('seller.products.destroy', $product))
            ->assertRedirect(route('seller.products.index'));

        $this->assertDatabaseCount('products', 0);
        Storage::disk('public')->assertMissing('products/'.$store->id.'/rug.jpg');
    }

    public function test_storefront_shows_the_product_image(): void
    {
        Storage::fake('public');

        $store = Store::factory()->create();
        $product = Product::factory()->for($store)->create([
            'title' => 'Handmade rug',
            'image_path' => 'products/'.$store->id.'/rug.jpg',
        ]);

        Storage::disk('public')->put($product->image_path, 'image');

        $this->get(route('shop.show', $store))
            ->assertOk()
            ->assertSee($product->image_url);
    }

    public function test_storefront_keeps_the_placeholder_when_a_product_has_no_image(): void
    {
        $store = Store::factory()->create();
        Product::factory()->for($store)->create(['title' => 'Rug without photo']);

        $this->get(route('shop.show', $store))
            ->assertOk()
            ->assertSee('تصویر محصول');
    }
}
