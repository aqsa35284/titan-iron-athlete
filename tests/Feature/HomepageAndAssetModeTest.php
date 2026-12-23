<?php

namespace Tests\Feature;

use App\Services\AssetResolver;
use Database\Seeders\ContentSeeder;
use Database\Seeders\StoreSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageAndAssetModeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([UserSeeder::class, ContentSeeder::class, StoreSeeder::class]);
    }

    public function test_homepage_renders_five_sections_in_exact_order_and_store_outside_pin_wrapper(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $html = $response->getContent();

        $heroPos = strpos($html, 'id="hero"');
        $journeyPos = strpos($html, 'id="journey"');
        $achievementsPos = strpos($html, 'id="achievements"');
        $lifestylePos = strpos($html, 'id="lifestyle"');
        $storePos = strpos($html, 'id="store"');

        $this->assertNotFalse($heroPos);
        $this->assertNotFalse($journeyPos);
        $this->assertNotFalse($achievementsPos);
        $this->assertNotFalse($lifestylePos);
        $this->assertNotFalse($storePos);

        $this->assertTrue($heroPos < $journeyPos);
        $this->assertTrue($journeyPos < $achievementsPos);
        $this->assertTrue($achievementsPos < $lifestylePos);
        $this->assertTrue($lifestylePos < $storePos);

        // Verify #store is outside #hero-pin-wrapper (pinned wrapper closes inside hero section)
        $heroClosePos = strpos($html, '</section>', $heroPos);
        $this->assertNotFalse($heroClosePos);
        $this->assertTrue($heroClosePos < $storePos);

        // Verify static poster fallback and Canvas element exist
        $response->assertSee('data-hero-fallback', false);
        $response->assertSee('data-hero-canvas', false);
        $response->assertSee('assets/placeholder/hero-frames/frame-001.webp', false);
    }

    public function test_asset_mode_switches_all_asset_urls_without_template_changes(): void
    {
        config(['assets.mode' => 'real']);
        app()->forgetInstance(AssetResolver::class);

        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('assets/real/hero-frames/frame-001.webp', false);
        $response->assertSee('assets/real/products/obsidian-hoodie.webp', false);
        $response->assertDontSee('assets/placeholder/hero-frames/frame-001.webp', false);
    }

    public function test_unverified_or_unpublished_achievements_are_hidden_from_public_homepage(): void
    {
        \App\Models\Achievement::create([
            'title' => 'Unverified Exhibition Claim',
            'event_name' => 'Rumored Invitational',
            'year' => 2025,
            'placement' => '1st Place',
            'category' => 'Open',
            'is_verified' => false,
            'is_published' => true,
        ]);

        $response = $this->get('/');
        $response->assertOk();
        $response->assertDontSee('Unverified Exhibition Claim');
    }
}
