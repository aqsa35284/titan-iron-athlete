<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Services\CartService;
use Database\Seeders\ContentSeeder;
use Database\Seeders\StoreSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartAndProductTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([UserSeeder::class, ContentSeeder::class, StoreSeeder::class]);
    }

    public function test_product_detail_and_cart_add_update_remove_workflow(): void
    {
        $product = Product::query()->where('slug', 'obsidian-heavyweight-studio-hoodie')->firstOrFail();
        $variant = $product->activeVariants()->firstOrFail();

        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee($product->name);

        // Add to cart (tampered price field must be ignored completely)
        $this->post(route('cart.items.store'), [
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 2,
            'unit_price_cents' => 1,
        ])->assertRedirect(route('cart.index'));

        $summary = app(CartService::class)->summary();
        $this->assertSame(2, $summary['item_count']);
        $this->assertSame($product->effectivePriceCents($variant) * 2, $summary['subtotal_cents']);

        $itemKey = $summary['items'][0]['key'];

        // Update quantity
        $this->patch(route('cart.items.update', $itemKey), ['quantity' => 3])
            ->assertRedirect(route('cart.index'));
        $this->assertSame(3, app(CartService::class)->summary()['item_count']);

        // Remove item
        $this->delete(route('cart.items.destroy', $itemKey))
            ->assertRedirect(route('cart.index'));
        $this->assertSame(0, app(CartService::class)->summary()['item_count']);
    }

    public function test_cart_rejects_excessive_quantity_or_insufficient_stock(): void
    {
        $product = Product::query()->where('slug', 'iron-vault-45l-gym-duffel')->firstOrFail();

        $this->post(route('cart.items.store'), [
            'product_id' => $product->id,
            'quantity' => 999,
        ])->assertSessionHasErrors('quantity');

        $this->post(route('cart.items.store'), [
            'product_id' => $product->id,
            'quantity' => $product->stock_quantity + 5,
        ])->assertSessionHasErrors('quantity');
    }
}
