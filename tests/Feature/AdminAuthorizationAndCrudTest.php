<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\Category;
use App\Models\JourneyEntry;
use App\Models\LifestylePost;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Database\Seeders\StoreSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthorizationAndCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([UserSeeder::class, ContentSeeder::class, StoreSeeder::class]);
    }

    public function test_guests_and_non_admin_customers_cannot_access_admin_routes(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $customer = User::query()->where('email', 'fan@titaniron.com')->firstOrFail();
        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($customer)->post(route('admin.categories.store'), [
            'name' => 'Unauthorized',
            'slug' => 'unauthorized',
        ])->assertForbidden();
    }

    public function test_admin_can_manage_products_categories_and_editorial_content(): void
    {
        $admin = User::query()->where('email', 'admin@titaniron.com')->firstOrFail();
        $category = Category::query()->firstOrFail();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();

        // Create product with server-side validation
        $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Titan Gold Wrist Wraps',
            'slug' => 'titan-gold-wrist-wraps',
            'sku' => 'TI-WRAP-09',
            'short_description' => 'Heavy-duty elastic wrist wraps.',
            'description' => 'Competition-grade wrist support.',
            'price_dollars' => '34.50',
            'stock_quantity' => 25,
            'featured_image' => 'products/lifting-straps.webp',
            'is_active' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('products', [
            'slug' => 'titan-gold-wrist-wraps',
            'price_cents' => 3450,
        ]);

        // Create Journey, Achievement, Lifestyle
        $this->actingAs($admin)->post(route('admin.journey.store'), [
            'year' => '2027',
            'title' => 'World Tour Prep',
            'body' => 'International guest posing tour.',
            'is_published' => '1',
        ])->assertRedirect(route('admin.journey.index'));
        $this->assertSame(1, JourneyEntry::query()->where('year', '2027')->count());

        $this->actingAs($admin)->post(route('admin.achievements.store'), [
            'title' => 'Guest Classic Award',
            'event_name' => 'Titan Expo',
            'year' => 2026,
            'placement' => 'Gold',
            'category' => 'Open',
            'is_verified' => '1',
            'is_published' => '1',
        ])->assertRedirect(route('admin.achievements.index'));
        $this->assertSame(1, Achievement::query()->where('title', 'Guest Classic Award')->count());

        $this->actingAs($admin)->post(route('admin.lifestyle.store'), [
            'title' => 'Hydration Science',
            'slug' => 'hydration-science',
            'pillar' => 'nutrition',
            'excerpt' => 'Electrolyte timing.',
            'body' => 'Full hydration protocol.',
            'read_time_minutes' => 4,
            'is_published' => '1',
        ])->assertRedirect(route('admin.lifestyle.index'));
        $this->assertSame(1, LifestylePost::query()->where('slug', 'hydration-science')->count());
    }
}
