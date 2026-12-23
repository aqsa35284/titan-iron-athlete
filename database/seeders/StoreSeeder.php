<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductReview;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Signature Apparel',
                'slug' => 'signature-apparel',
                'description' => 'Heavyweight cotton hoodies and tailored athletic stringers engineered for gym floor and street.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Gym Equipment',
                'slug' => 'gym-equipment',
                'description' => 'Commercial-grade rubber hex dumbbells, cast iron kettlebells, and calibrated Olympic bumper plates built for home and pro iron floors.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Lifting Hardware',
                'slug' => 'lifting-hardware',
                'description' => 'Pro-grade lever belts, straps, and load-bearing training tools.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Performance Nutrition',
                'slug' => 'performance-nutrition',
                'description' => 'Transparently dosed pre-workout and recovery formulas.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Carry & Accessories',
                'slug' => 'carry-accessories',
                'description' => 'Ballistic nylon gym duffels and daily training essentials.',
                'sort_order' => 5,
            ],
        ];

        $categoryMap = [];
        foreach ($categories as $cat) {
            $model = Category::updateOrCreate(['slug' => $cat['slug']], $cat + ['is_active' => true]);
            $categoryMap[$cat['slug']] = $model->id;
        }

        $products = [
            [
                'category_slug' => 'signature-apparel',
                'name' => 'Obsidian Heavyweight Studio Hoodie',
                'slug' => 'obsidian-heavyweight-studio-hoodie',
                'sku' => 'TI-APP-HOOD-01',
                'short_description' => '480GSM brushed French terry with dropped shoulders and metallic gold crest embroidery.',
                'description' => "Cut specifically for broad-shouldered physiques, the Obsidian Heavyweight Studio Hoodie uses custom-milled 480GSM combed cotton fleece.\n\nDouble-lined structured hood, ribbed side gussets for mobility, and tonal metallic gold Titan Iron crest on chest and back.",
                'price_cents' => 680000,
                'compare_at_price_cents' => 820000,
                'stock_quantity' => 45,
                'featured_image' => 'products/obsidian-hoodie.webp',
                'badge' => 'BESTSELLER',
                'is_featured' => true,
                'sort_order' => 1,
                'gallery' => [
                    ['image_path' => 'products/obsidian-hoodie.webp', 'alt_text' => 'Obsidian Heavyweight Studio Hoodie front view'],
                    ['image_path' => 'products/obsidian-hoodie-back.webp', 'alt_text' => 'Obsidian Heavyweight Studio Hoodie metallic gold back crest'],
                ],
                'variants' => [
                    ['name' => 'Medium / Obsidian Black', 'sku' => 'TI-HOOD-M-BLK', 'size' => 'M', 'color' => 'Obsidian Black', 'price_cents' => null, 'stock_quantity' => 12],
                    ['name' => 'Large / Obsidian Black', 'sku' => 'TI-HOOD-L-BLK', 'size' => 'L', 'color' => 'Obsidian Black', 'price_cents' => null, 'stock_quantity' => 18],
                    ['name' => 'XL / Obsidian Black', 'sku' => 'TI-HOOD-XL-BLK', 'size' => 'XL', 'color' => 'Obsidian Black', 'price_cents' => null, 'stock_quantity' => 10],
                    ['name' => '2XL / Obsidian Black', 'sku' => 'TI-HOOD-2XL-BLK', 'size' => '2XL', 'color' => 'Obsidian Black', 'price_cents' => 720000, 'stock_quantity' => 5],
                ],
            ],
            [
                'category_slug' => 'signature-apparel',
                'name' => 'Champion Gold Sculpt Stringer',
                'slug' => 'champion-gold-sculpt-stringer',
                'sku' => 'TI-APP-STR-02',
                'short_description' => 'Ultra-breathable micro-modal jersey engineered for unrestricted shoulder and back visibility.',
                'description' => "Built for peak-intensity upper body sessions, our Champion Gold Sculpt Stringer pairs sweat-wicking stretch jersey with reinforced Y-back seams.\n\nFinished with crisp gold-foil athlete typography that holds up wash after wash.",
                'price_cents' => 285000,
                'compare_at_price_cents' => null,
                'stock_quantity' => 60,
                'featured_image' => 'products/gold-stringer.webp',
                'badge' => 'ATHLETE PICK',
                'is_featured' => true,
                'sort_order' => 2,
                'gallery' => [
                    ['image_path' => 'products/gold-stringer.webp', 'alt_text' => 'Champion Gold Sculpt Stringer'],
                    ['image_path' => 'products/gold-stringer-detail.webp', 'alt_text' => 'Micro-mesh fabric detail'],
                ],
                'variants' => [
                    ['name' => 'Medium / Charcoal Gold', 'sku' => 'TI-STR-M-CG', 'size' => 'M', 'color' => 'Charcoal Gold', 'price_cents' => null, 'stock_quantity' => 18],
                    ['name' => 'Large / Charcoal Gold', 'sku' => 'TI-STR-L-CG', 'size' => 'L', 'color' => 'Charcoal Gold', 'price_cents' => null, 'stock_quantity' => 24],
                    ['name' => 'XL / Charcoal Gold', 'sku' => 'TI-STR-XL-CG', 'size' => 'XL', 'color' => 'Charcoal Gold', 'price_cents' => null, 'stock_quantity' => 18],
                ],
            ],
            [
                'category_slug' => 'lifting-hardware',
                'name' => 'Titan 13mm Pro Lever Lifting Belt',
                'slug' => 'titan-13mm-pro-lever-belt',
                'sku' => 'TI-GEAR-BELT-03',
                'short_description' => 'Competition-spec 13mm genuine suede leather belt with CNC-machined gold-anodized alloy lever.',
                'description' => "Maximum intra-abdominal bracing under heavy squats and deadlifts. Crafted from dense 13mm vegetable-tanned leather with matte black suede lining and quadruple contrast stitching.\n\nIncludes our lifetime-rated cast steel lever buckle.",
                'price_cents' => 1450000,
                'compare_at_price_cents' => 1690000,
                'stock_quantity' => 22,
                'featured_image' => 'products/lever-belt.webp',
                'badge' => 'PRO SPEC',
                'is_featured' => true,
                'sort_order' => 3,
                'gallery' => [
                    ['image_path' => 'products/lever-belt.webp', 'alt_text' => 'Titan 13mm Pro Lever Lifting Belt'],
                    ['image_path' => 'products/lever-belt-buckle.webp', 'alt_text' => 'Gold alloy lever buckle closeup'],
                ],
                'variants' => [
                    ['name' => 'Medium (28"-34") / Matte Black & Gold', 'sku' => 'TI-BELT-M', 'size' => 'M', 'color' => 'Black/Gold', 'price_cents' => null, 'stock_quantity' => 8],
                    ['name' => 'Large (33"-39") / Matte Black & Gold', 'sku' => 'TI-BELT-L', 'size' => 'L', 'color' => 'Black/Gold', 'price_cents' => null, 'stock_quantity' => 9],
                    ['name' => 'XL (38"-44") / Matte Black & Gold', 'sku' => 'TI-BELT-XL', 'size' => 'XL', 'color' => 'Black/Gold', 'price_cents' => null, 'stock_quantity' => 5],
                ],
            ],
            [
                'category_slug' => 'lifting-hardware',
                'name' => 'Pro Figure-8 Heavy Lifting Straps',
                'slug' => 'pro-figure-8-heavy-lifting-straps',
                'sku' => 'TI-GEAR-STRP-04',
                'short_description' => 'Double-stitched cotton-nylon webbing tested to 900+ lbs for deadlifts, shrugs, and heavy rows.',
                'description' => "Eliminate grip fatigue on max-effort pulling days. Features cushioned neoprene wrist zones and dual-loop figure-8 geometry for instant barbell lock-in.",
                'price_cents' => 220000,
                'compare_at_price_cents' => null,
                'stock_quantity' => 75,
                'featured_image' => 'products/lifting-straps.webp',
                'badge' => null,
                'is_featured' => false,
                'sort_order' => 4,
                'gallery' => [
                    ['image_path' => 'products/lifting-straps.webp', 'alt_text' => 'Pro Figure-8 Heavy Lifting Straps'],
                ],
                'variants' => [
                    ['name' => 'Standard / Black Gold', 'sku' => 'TI-STRP-STD', 'size' => 'Standard', 'color' => 'Black/Gold', 'price_cents' => null, 'stock_quantity' => 45],
                    ['name' => 'Large Wrist / Black Gold', 'sku' => 'TI-STRP-LG', 'size' => 'Large', 'color' => 'Black/Gold', 'price_cents' => null, 'stock_quantity' => 30],
                ],
            ],
            [
                'category_slug' => 'performance-nutrition',
                'name' => 'Titan Gold Reserve Pre-Workout (30 Servings)',
                'slug' => 'titan-gold-reserve-pre-workout',
                'sku' => 'TI-NUT-PRE-05',
                'short_description' => 'Clinical-dose L-Citrulline (8g), Beta-Alanine (3.2g), and clean focus matrix with zero proprietary blends.',
                'description' => "Formulated for skin-splitting blood flow and locked-in mental drive through brutal leg and back workouts.\n\nThird-party batch tested, zero artificial dyes, and crisp Blood Orange Gold flavor.",
                'price_cents' => 850000,
                'compare_at_price_cents' => 980000,
                'stock_quantity' => 40,
                'featured_image' => 'products/preworkout-gold.webp',
                'badge' => 'NEW FORMULA',
                'is_featured' => true,
                'sort_order' => 5,
                'gallery' => [
                    ['image_path' => 'products/preworkout-gold.webp', 'alt_text' => 'Titan Gold Reserve Pre-Workout tub'],
                ],
                'variants' => [
                    ['name' => 'Blood Orange Gold / 30 Servings', 'sku' => 'TI-PRE-BOG', 'size' => '30 Servings', 'color' => 'Blood Orange', 'price_cents' => null, 'stock_quantity' => 25],
                    ['name' => 'Blackberry Reserve / 30 Servings', 'sku' => 'TI-PRE-BBR', 'size' => '30 Servings', 'color' => 'Blackberry', 'price_cents' => null, 'stock_quantity' => 15],
                ],
            ],
            [
                'category_slug' => 'carry-accessories',
                'name' => 'Iron Vault 45L Gym Duffel Bag',
                'slug' => 'iron-vault-45l-gym-duffel',
                'sku' => 'TI-CAR-DUF-06',
                'short_description' => '1680D ballistic nylon carryall with ventilated shoe tunnel, meal-prep compartment, and belt straps.',
                'description' => "Designed for athletes going straight from training to travel. Fits a 13mm lever belt flat, two shaker bottles, lifting shoes, and a padded 16-inch laptop sleeve.",
                'price_cents' => 950000,
                'compare_at_price_cents' => null,
                'stock_quantity' => 20,
                'featured_image' => 'products/duffel-bag.webp',
                'badge' => 'LIMITED',
                'is_featured' => false,
                'sort_order' => 6,
                'gallery' => [
                    ['image_path' => 'products/duffel-bag.webp', 'alt_text' => 'Iron Vault 45L Gym Duffel Bag'],
                ],
                'variants' => [],
            ],
            [
                'category_slug' => 'gym-equipment',
                'name' => 'Titan Hex Pro Rubber Dumbbells (Pair)',
                'slug' => 'titan-hex-pro-rubber-dumbbells',
                'sku' => 'TI-EQP-DB-07',
                'short_description' => 'Anti-roll virgin rubber hex dumbbells with diamond-knurled chrome steel handles and raised gold weight markings.',
                'description' => "Engineered for heavy incline pressing, rows, and unilateral hypertrophy work without floor damage or rolling.\n\nEach solid steel head is friction-welded and encased in low-odor virgin rubber, anchored by an ergonomic 34mm diamond-knurled chrome grip.",
                'price_cents' => 2450000,
                'compare_at_price_cents' => 2800000,
                'stock_quantity' => 36,
                'featured_image' => 'products/hex-dumbbells.webp',
                'badge' => 'GYM ESSENTIAL',
                'is_featured' => true,
                'sort_order' => 7,
                'gallery' => [
                    ['image_path' => 'products/hex-dumbbells.webp', 'alt_text' => 'Titan Hex Pro Rubber Dumbbells Pair'],
                    ['image_path' => 'products/hex-dumbbells-detail.webp', 'alt_text' => 'Diamond-knurled chrome steel handle closeup'],
                ],
                'variants' => [
                    ['name' => '25 lb Pair / Matte Black & Gold', 'sku' => 'TI-DB-25', 'size' => '25 lb Pair', 'color' => 'Black/Gold', 'price_cents' => 1850000, 'stock_quantity' => 14],
                    ['name' => '35 lb Pair / Matte Black & Gold', 'sku' => 'TI-DB-35', 'size' => '35 lb Pair', 'color' => 'Black/Gold', 'price_cents' => 2450000, 'stock_quantity' => 12],
                    ['name' => '50 lb Pair / Matte Black & Gold', 'sku' => 'TI-DB-50', 'size' => '50 lb Pair', 'color' => 'Black/Gold', 'price_cents' => 3450000, 'stock_quantity' => 10],
                ],
            ],
            [
                'category_slug' => 'gym-equipment',
                'name' => 'Competition Cast Iron Kettlebell',
                'slug' => 'competition-cast-iron-kettlebell',
                'sku' => 'TI-EQP-KB-08',
                'short_description' => 'Single-cast matte black powder-coated iron kettlebell with balanced flat base and gold collar indicator.',
                'description' => "Gravity-cast from a single solid iron mold with zero welded seams or loose fillers. Features a machined flat base for rock-solid floor stability and a chalk-friendly matte black e-coat finish.\n\nColor-coded gold collar ring allows instant weight recognition across conditioning circuits.",
                'price_cents' => 1480000,
                'compare_at_price_cents' => null,
                'stock_quantity' => 30,
                'featured_image' => 'products/cast-kettlebell.webp',
                'badge' => 'PRO SPEC',
                'is_featured' => false,
                'sort_order' => 8,
                'gallery' => [
                    ['image_path' => 'products/cast-kettlebell.webp', 'alt_text' => 'Competition Cast Iron Kettlebell'],
                ],
                'variants' => [
                    ['name' => '16 kg (35 lb) / Matte Obsidian', 'sku' => 'TI-KB-16', 'size' => '16 kg', 'color' => 'Obsidian', 'price_cents' => 1050000, 'stock_quantity' => 12],
                    ['name' => '24 kg (53 lb) / Matte Obsidian', 'sku' => 'TI-KB-24', 'size' => '24 kg', 'color' => 'Obsidian', 'price_cents' => 1480000, 'stock_quantity' => 10],
                    ['name' => '32 kg (70 lb) / Matte Obsidian', 'sku' => 'TI-KB-32', 'size' => '32 kg', 'color' => 'Obsidian', 'price_cents' => 1950000, 'stock_quantity' => 8],
                ],
            ],
            [
                'category_slug' => 'gym-equipment',
                'name' => 'Calibrated Olympic Bumper Plates (Pair)',
                'slug' => 'calibrated-olympic-bumper-plates',
                'sku' => 'TI-EQP-BP-09',
                'short_description' => '2-inch stainless steel hub dead-bounce virgin rubber Olympic plates with raised metallic gold weight markings.',
                'description' => "Built to withstand thousands of overhead drops on deadlift platforms and Olympic lifting rigs. Precision-balanced within +/- 10 grams with a hooked stainless steel center sleeve.\n\nSlim competition profile fits maximum iron on any standard 2-inch Olympic barbell.",
                'price_cents' => 2950000,
                'compare_at_price_cents' => 3350000,
                'stock_quantity' => 24,
                'featured_image' => 'products/bumper-plates.webp',
                'badge' => 'HEAVY IRON',
                'is_featured' => false,
                'sort_order' => 9,
                'gallery' => [
                    ['image_path' => 'products/bumper-plates.webp', 'alt_text' => 'Calibrated Olympic Bumper Plates Pair'],
                ],
                'variants' => [
                    ['name' => '25 lb Pair / Black & Gold', 'sku' => 'TI-BP-25', 'size' => '25 lb Pair', 'color' => 'Black/Gold', 'price_cents' => 1890000, 'stock_quantity' => 10],
                    ['name' => '45 lb Pair / Black & Gold', 'sku' => 'TI-BP-45', 'size' => '45 lb Pair', 'color' => 'Black/Gold', 'price_cents' => 2950000, 'stock_quantity' => 14],
                ],
            ],
            [
                'category_slug' => 'performance-nutrition',
                'name' => 'Titan Isolate 100% Whey Protein (2 lb)',
                'slug' => 'titan-isolate-100-whey-protein',
                'sku' => 'TI-NUT-WHEY-10',
                'short_description' => 'Cold-filtered whey protein isolate delivering 27g fast-digesting protein and under 1g sugar per scoop.',
                'description' => "Triple-filtered micro-crossflow whey protein isolate engineered for rapid post-workout amino delivery without bloating.\n\nZero amino spiking, digestive enzyme complex included, and silky mixing in cold water or almond milk.",
                'price_cents' => 1350000,
                'compare_at_price_cents' => 1520000,
                'stock_quantity' => 50,
                'featured_image' => 'products/whey-protein.webp',
                'badge' => '27G PROTEIN',
                'is_featured' => true,
                'sort_order' => 10,
                'gallery' => [
                    ['image_path' => 'products/whey-protein.webp', 'alt_text' => 'Titan Isolate 100% Whey Protein tub'],
                ],
                'variants' => [
                    ['name' => 'Double Dutch Chocolate / 2 lb', 'sku' => 'TI-WHEY-CHOC', 'size' => '2 lb', 'color' => 'Chocolate', 'price_cents' => null, 'stock_quantity' => 30],
                    ['name' => 'Vanilla Gold Reserve / 2 lb', 'sku' => 'TI-WHEY-VAN', 'size' => '2 lb', 'color' => 'Vanilla', 'price_cents' => null, 'stock_quantity' => 20],
                ],
            ],
            [
                'category_slug' => 'lifting-hardware',
                'name' => '7mm Competition Neoprene Knee Sleeves (Pair)',
                'slug' => 'competition-neoprene-knee-sleeves-7mm',
                'sku' => 'TI-GEAR-KNEE-11',
                'short_description' => 'IPF-spec 7mm dense SBR neoprene squat sleeves with reinforced triple seams for heavy lower-body compression.',
                'description' => "Delivers consistent joint warmth, proprioceptive stability, and rebound out of the hole on heavy barbell squats and leg presses.\n\nContoured ergonomic stitching prevents bunching behind the knee during deep flexion.",
                'price_cents' => 480000,
                'compare_at_price_cents' => null,
                'stock_quantity' => 45,
                'featured_image' => 'products/knee-sleeves.webp',
                'badge' => 'IPF SPEC',
                'is_featured' => false,
                'sort_order' => 11,
                'gallery' => [
                    ['image_path' => 'products/knee-sleeves.webp', 'alt_text' => '7mm Competition Neoprene Knee Sleeves Pair'],
                ],
                'variants' => [
                    ['name' => 'Medium / Matte Black & Gold', 'sku' => 'TI-KNEE-M', 'size' => 'M', 'color' => 'Black/Gold', 'price_cents' => null, 'stock_quantity' => 15],
                    ['name' => 'Large / Matte Black & Gold', 'sku' => 'TI-KNEE-L', 'size' => 'L', 'color' => 'Black/Gold', 'price_cents' => null, 'stock_quantity' => 18],
                    ['name' => 'XL / Matte Black & Gold', 'sku' => 'TI-KNEE-XL', 'size' => 'XL', 'color' => 'Black/Gold', 'price_cents' => null, 'stock_quantity' => 12],
                ],
            ],
            [
                'category_slug' => 'carry-accessories',
                'name' => 'Obsidian Insulated Steel Gym Shaker (750ml)',
                'slug' => 'obsidian-insulated-steel-shaker',
                'sku' => 'TI-CAR-SHK-12',
                'short_description' => 'Double-wall vacuum-insulated stainless steel shaker bottle with silent brushed-gold agitator whisk and leakproof lock.',
                'description' => "Keeps intra-workout BCAAs and post-workout whey ice-cold for 24 hours without retaining odors like plastic bottles.\n\nBuilt from 18/8 food-grade stainless steel with internal laser-etched ounce/milliliter measurement lines.",
                'price_cents' => 320000,
                'compare_at_price_cents' => null,
                'stock_quantity' => 65,
                'featured_image' => 'products/steel-shaker.webp',
                'badge' => 'NEW',
                'is_featured' => false,
                'sort_order' => 12,
                'gallery' => [
                    ['image_path' => 'products/steel-shaker.webp', 'alt_text' => 'Obsidian Insulated Steel Gym Shaker 750ml'],
                ],
                'variants' => [
                    ['name' => '750ml / Matte Obsidian Black', 'sku' => 'TI-SHK-BLK', 'size' => '750ml', 'color' => 'Obsidian Black', 'price_cents' => null, 'stock_quantity' => 40],
                    ['name' => '750ml / Brushed Gold Edition', 'sku' => 'TI-SHK-GLD', 'size' => '750ml', 'color' => 'Brushed Gold', 'price_cents' => 360000, 'stock_quantity' => 25],
                ],
            ],
        ];

        foreach ($products as $data) {
            $gallery = $data['gallery'];
            $variants = $data['variants'];
            $categoryId = $categoryMap[$data['category_slug']];

            unset($data['gallery'], $data['variants'], $data['category_slug']);

            $product = Product::updateOrCreate(
                ['slug' => $data['slug']],
                $data + [
                    'category_id' => $categoryId,
                    'is_active' => true,
                ]
            );

            $product->images()->delete();
            foreach ($gallery as $index => $img) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $img['image_path'],
                    'alt_text' => $img['alt_text'],
                    'sort_order' => $index + 1,
                ]);
            }

            foreach ($variants as $variantData) {
                ProductVariant::updateOrCreate(
                    ['sku' => $variantData['sku']],
                    $variantData + [
                        'product_id' => $product->id,
                        'is_active' => true,
                    ]
                );
            }
        }

        $coupons = [
            [
                'code' => 'TITAN10',
                'description' => '10% off orders above Rs. 3,000',
                'type' => 'percentage',
                'value' => 10,
                'min_subtotal_cents' => 300000,
                'max_uses' => null,
                'is_active' => true,
            ],
            [
                'code' => 'GYM20',
                'description' => '20% off heavy gear orders above Rs. 15,000',
                'type' => 'percentage',
                'value' => 20,
                'min_subtotal_cents' => 1500000,
                'max_uses' => 500,
                'is_active' => true,
            ],
            [
                'code' => 'IRON1000',
                'description' => 'Flat Rs. 1,000 off orders above Rs. 8,000',
                'type' => 'fixed',
                'value' => 100000,
                'min_subtotal_cents' => 800000,
                'max_uses' => 250,
                'is_active' => true,
            ],
        ];

        foreach ($coupons as $couponData) {
            Coupon::updateOrCreate(['code' => $couponData['code']], $couponData);
        }

        $reviews = [
            [
                'slug' => 'obsidian-heavyweight-studio-hoodie',
                'reviewer_name' => 'Hamza Tariq',
                'rating' => 5,
                'title' => 'Heavyweight fleece, fits broad shoulders cleanly',
                'comment' => 'The 480GSM fabric feels solid right out of the bag and the gold embroidery holds up perfectly after washes.',
            ],
            [
                'slug' => 'obsidian-heavyweight-studio-hoodie',
                'reviewer_name' => 'Usman Qureshi',
                'rating' => 5,
                'title' => 'Best gym-to-street hoodie I own',
                'comment' => 'Ordered Large in Obsidian Black via Easypaisa — fast dispatch and premium stitching throughout.',
            ],
            [
                'slug' => 'titan-13mm-pro-lever-belt',
                'reviewer_name' => 'Bilal Ahmed',
                'rating' => 5,
                'title' => 'Rock-solid bracing on heavy squats',
                'comment' => 'The 13mm suede breaks in nicely and the lever buckle locks tight with zero slip on 180kg squat triples.',
            ],
            [
                'slug' => 'titan-hex-pro-rubber-dumbbells',
                'reviewer_name' => 'Saad Mahmood',
                'rating' => 5,
                'title' => 'Zero rubber smell and crisp knurling',
                'comment' => 'Solid commercial build. The diamond knurled chrome handles feel secure even on heavy incline presses.',
            ],
            [
                'slug' => 'titan-isolate-100-whey-protein',
                'reviewer_name' => 'Zainab Raza',
                'rating' => 4,
                'title' => 'Mixes smoothly, light on the stomach',
                'comment' => 'Double Dutch Chocolate dissolves fast in cold water without clumping. Great post-workout recovery option.',
            ],
            [
                'slug' => 'calibrated-olympic-bumper-plates',
                'reviewer_name' => 'Danish Malik',
                'rating' => 5,
                'title' => 'Competition quality for home gym',
                'comment' => 'Dead bounce and accurate weight tolerance. The steel center hubs fit tight on my Olympic bar.',
            ],
        ];

        foreach ($reviews as $review) {
            $product = Product::query()->where('slug', $review['slug'])->first();
            if ($product === null) {
                continue;
            }

            ProductReview::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'reviewer_name' => $review['reviewer_name'],
                ],
                [
                    'rating' => $review['rating'],
                    'title' => $review['title'],
                    'comment' => $review['comment'],
                    'is_verified_purchase' => true,
                    'is_approved' => true,
                ]
            );
        }
    }
}
