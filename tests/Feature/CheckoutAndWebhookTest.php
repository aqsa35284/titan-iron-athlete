<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Database\Seeders\StoreSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutAndWebhookTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([UserSeeder::class, ContentSeeder::class, StoreSeeder::class]);
    }

    public function test_authenticated_customer_checkout_decrements_stock_and_records_order_history(): void
    {
        $customer = User::query()->where('email', 'fan@titaniron.com')->firstOrFail();
        $product = Product::query()->where('slug', 'iron-vault-45l-gym-duffel')->firstOrFail();
        $initialStock = $product->stock_quantity;

        $this->actingAs($customer)
            ->post(route('cart.items.store'), [
                'product_id' => $product->id,
                'quantity' => 2,
            ])->assertRedirect(route('cart.index'));

        $response = $this->actingAs($customer)->post(route('checkout.store'), [
            'customer_name' => 'Jordan Mercer',
            'customer_email' => 'fan@titaniron.com',
            'customer_phone' => '+1-555-0142',
            'shipping_address' => '742 Olympic Way',
            'shipping_city' => 'Austin',
            'shipping_postal_code' => '78701',
            'shipping_country' => 'United States',
            'payment_method' => 'sandbox_card',
            'payment_token' => 'tok_sandbox_visa_4242',
            'total_cents' => 100, // Client tampering attempt ignored
        ]);

        $order = Order::query()->firstOrFail();
        $response->assertRedirect(route('order.confirmation', $order->reference));

        $expectedSubtotal = $product->price_cents * 2;
        $expectedShipping = $expectedSubtotal >= (int) config('store.free_shipping_threshold_cents') ? 0 : (int) config('store.shipping_flat_cents');
        $expectedTax = (int) round($expectedSubtotal * (float) config('store.tax_rate'));
        $expectedTotal = $expectedSubtotal + $expectedShipping + $expectedTax;

        $this->assertSame($expectedSubtotal, $order->subtotal_cents);
        $this->assertSame($expectedShipping, $order->shipping_cents);
        $this->assertSame($expectedTax, $order->tax_cents);
        $this->assertSame($expectedTotal, $order->total_cents);
        $this->assertSame('paid', $order->payment_status);

        $product->refresh();
        $this->assertSame($initialStock - 2, $product->stock_quantity);

        // Customer order history shows order
        $this->actingAs($customer)
            ->get(route('account.orders.index'))
            ->assertOk()
            ->assertSee($order->reference);

        // Another customer cannot view this order
        $otherUser = User::factory()->create(['role' => 'customer']);
        $this->actingAs($otherUser)
            ->get(route('account.orders.show', $order->reference))
            ->assertForbidden();
    }

    public function test_checkout_rolls_back_when_stock_is_exhausted(): void
    {
        $product = Product::query()->where('slug', 'iron-vault-45l-gym-duffel')->firstOrFail();

        $this->post(route('cart.items.store'), [
            'product_id' => $product->id,
            'quantity' => 3,
        ])->assertRedirect(route('cart.index'));

        // Simulate concurrent purchase dropping stock below cart quantity
        $product->update(['stock_quantity' => 1]);

        $this->post(route('checkout.store'), [
            'customer_name' => 'Guest Buyer',
            'customer_email' => 'guest@example.com',
            'customer_phone' => '+1-555-9999',
            'shipping_address' => '10 Main St',
            'shipping_city' => 'Miami',
            'shipping_postal_code' => '33101',
            'shipping_country' => 'United States',
            'payment_method' => 'cod',
        ])->assertSessionHasErrors('cart');

        $this->assertSame(0, Order::query()->count());
        $this->assertSame(1, $product->fresh()->stock_quantity);
    }

    public function test_payment_webhook_verifies_hmac_signature_and_is_idempotent(): void
    {
        $product = Product::query()->where('slug', 'iron-vault-45l-gym-duffel')->firstOrFail();
        $this->post(route('cart.items.store'), ['product_id' => $product->id, 'quantity' => 1]);
        $this->post(route('checkout.store'), [
            'customer_name' => 'Webhook Tester',
            'customer_email' => 'hook@example.com',
            'customer_phone' => '+1-555-2222',
            'shipping_address' => '55 Gym Rd',
            'shipping_city' => 'Denver',
            'shipping_postal_code' => '80201',
            'shipping_country' => 'United States',
            'payment_method' => 'cod',
        ]);

        $order = Order::query()->firstOrFail();
        $payloadArray = [
            'event_id' => 'evt_test_001',
            'event_type' => 'payment.succeeded',
            'order_reference' => $order->reference,
        ];
        $rawPayload = json_encode($payloadArray);
        $validSignature = hash_hmac('sha256', $rawPayload, config('store.webhook_secret'));

        // Reject invalid signature
        $this->postJson(route('webhooks.payment'), $payloadArray, [
            'X-Titan-Signature' => 'invalid_sig',
        ])->assertUnauthorized();

        // Accept valid signature
        $this->call('POST', route('webhooks.payment'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_TITAN_SIGNATURE' => $validSignature,
        ], $rawPayload)->assertOk()->assertJson([
            'status' => 'processed',
            'duplicate' => false,
        ]);

        $this->assertSame('paid', $order->fresh()->payment_status);

        // Duplicate event_id is safely ignored
        $this->call('POST', route('webhooks.payment'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_TITAN_SIGNATURE' => $validSignature,
        ], $rawPayload)->assertOk()->assertJson([
            'status' => 'already_processed',
            'duplicate' => true,
        ]);
    }
}
