<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GeneratePlaceholderAssets extends Command
{
    protected $signature = 'assets:generate-placeholders {--force : Overwrite existing placeholder files}';

    protected $description = 'Generate studio-lit WebP placeholder assets (120 360-degree hero frames, journey, achievements, lifestyle, and product imagery).';

    public function handle(): int
    {
        if (! extension_loaded('gd') || ! function_exists('imagewebp')) {
            $this->error('PHP GD extension with WebP support is required.');

            return self::FAILURE;
        }

        $baseDir = public_path('assets/placeholder');
        $directories = [
            'hero-frames',
            'journey',
            'achievements',
            'lifestyle',
            'products',
        ];

        foreach ($directories as $dir) {
            File::ensureDirectoryExists($baseDir.DIRECTORY_SEPARATOR.$dir);
        }

        $frameCount = max(1, (int) config('assets.hero_frame_count', 120));
        $force = (bool) $this->option('force');

        $this->info("Generating {$frameCount} studio-lit 360-degree hero frames...");

        for ($i = 1; $i <= $frameCount; $i++) {
            $filename = sprintf('frame-%03d.webp', $i);
            $path = $baseDir.DIRECTORY_SEPARATOR.'hero-frames'.DIRECTORY_SEPARATOR.$filename;

            if (! $force && File::exists($path)) {
                continue;
            }

            $this->renderHeroFrame($path, $i, $frameCount);
        }

        $this->info('Generating editorial and ecommerce placeholder WebP assets...');

        $editorialSets = [
            'journey' => [
                ['origin-2016.webp', '2016 // THE ORIGIN', 'GARAGE IRON & FIRST PREP'],
                ['first-stage-2018.webp', '2018 // FIRST STAGE', 'NATIONAL HEAVYWEIGHT DEBUT'],
                ['pro-card-2021.webp', '2021 // PRO STATUS', 'IFBB PRO CARD EARNED'],
                ['olympia-prep-2024.webp', '2024 // WORLD STAGE', 'PEAK CONDITIONING BLOCK'],
                ['legacy-2026.webp', '2026 // TITAN IRON', 'ATHLETE BRAND & LEGACY'],
            ],
            'achievements' => [
                ['pro-title.webp', 'TITAN PRO CLASSIC', '1ST PLACE OVERALL'],
                ['classic-champ.webp', 'IRON ARNOLD INVITATIONAL', 'GOLD MEDALIST'],
                ['iron-record.webp', 'STAGE CONDITIONING AWARD', 'BEST POSING & SYMMETRY'],
                ['athlete-year.webp', 'PRO LEAGUE HONOREE', 'ATHLETE OF THE YEAR'],
            ],
            'lifestyle' => [
                ['training.webp', 'TRAINING PROTOCOL', 'HIGH-TENSION HYPERTROPHY'],
                ['nutrition.webp', 'PRECISION NUTRITION', 'MACRO PERIODIZATION'],
                ['recovery.webp', 'RECOVERY & SLEEP', 'CNS & MOBILITY SYSTEM'],
                ['behind-the-scenes.webp', 'PEAK WEEK DIARY', 'BACKSTAGE & STUDIO PREP'],
            ],
        ];

        foreach ($editorialSets as $folder => $items) {
            foreach ($items as $index => [$file, $eyebrow, $title]) {
                $width = $folder === 'achievements' ? 1000 : 1200;
                $height = $folder === 'achievements' ? 700 : 800;
                $path = $baseDir.DIRECTORY_SEPARATOR.$folder.DIRECTORY_SEPARATOR.$file;
                if ($force || ! File::exists($path)) {
                    $this->renderEditorialCard($path, $width, $height, $eyebrow, $title, $index);
                }
            }
        }

        $products = [
            ['obsidian-hoodie.webp', 'OBSIDIAN HEAVY HOODIE', '480GSM STUDIO FLEECE'],
            ['obsidian-hoodie-back.webp', 'OBSIDIAN HOODIE BACK', 'METALLIC GOLD CREST'],
            ['gold-stringer.webp', 'CHAMPION GOLD STRINGER', 'ATHLETIC CUT JERSEY'],
            ['gold-stringer-detail.webp', 'STRINGER DETAIL', 'BREATHABLE MICRO-MESH'],
            ['lever-belt.webp', 'TITAN 13MM LEVER BELT', 'GENUINE SUEDE & STEEL'],
            ['lever-belt-buckle.webp', 'ALLOY LEVER BUCKLE', 'PRECISION ENGRAVED LOCK'],
            ['lifting-straps.webp', 'PRO FIGURE-8 STRAPS', 'REINFORCED WEAVE'],
            ['preworkout-gold.webp', 'TITAN GOLD PRE-WORKOUT', 'CLINICAL STIM & PUMP'],
            ['duffel-bag.webp', 'IRON GYM DUFFEL 45L', 'BALLISTIC NYLON EDITION'],
            ['hex-dumbbells.webp', 'TITAN HEX DUMBBELLS', 'VIRGIN RUBBER & CHROME'],
            ['hex-dumbbells-detail.webp', 'DUMBBELL KNURL DETAIL', 'DIAMOND STEEL GRIP'],
            ['cast-kettlebell.webp', 'CAST IRON KETTLEBELL', 'POWDER COATED OBSIDIAN'],
            ['bumper-plates.webp', 'OLYMPIC BUMPER PLATES', 'CALIBRATED STEEL HUB'],
            ['whey-protein.webp', 'TITAN ISOLATE WHEY', '27G COLD-FILTERED PROTEIN'],
            ['knee-sleeves.webp', '7MM KNEE SLEEVES', 'IPF COMPETITION SPEC'],
            ['steel-shaker.webp', 'INSULATED STEEL SHAKER', '750ML OBSIDIAN EDITION'],
        ];

        foreach ($products as $index => [$file, $title, $subtitle]) {
            $path = $baseDir.DIRECTORY_SEPARATOR.'products'.DIRECTORY_SEPARATOR.$file;
            if ($force || ! File::exists($path)) {
                $this->renderProductStudioShot($path, $title, $subtitle, $index);
            }
        }

        $this->info('Placeholder WebP asset generation complete.');

        return self::SUCCESS;
    }

    private function renderHeroFrame(string $path, int $frame, int $totalFrames): void
    {
        $w = 960;
        $h = 540;
        $img = imagecreatetruecolor($w, $h);
        imagealphablending($img, true);

        $angleDeg = (($frame - 1) / max(1, $totalFrames)) * 360.0;
        $rad = deg2rad($angleDeg);

        // Obsidian background
        $bg = imagecolorallocate($img, 9, 9, 12);
        imagefill($img, 0, 0, $bg);

        // Subtle radial studio spotlight (offset gently with rotation for dynamic rim lighting)
        $cx = (int) ($w * 0.56);
        $cy = (int) ($h * 0.48);
        $lightShiftX = (int) (sin($rad) * 34);

        for ($r = 340; $r > 20; $r -= 18) {
            $t = 1 - ($r / 340);
            $goldR = (int) (14 + 34 * $t);
            $goldG = (int) (13 + 26 * $t);
            $goldB = (int) (16 + 12 * $t);
            $col = imagecolorallocate($img, $goldR, $goldG, $goldB);
            imagefilledellipse($img, $cx + $lightShiftX, $cy, $r * 2, (int) ($r * 1.45), $col);
        }

        // Studio turntable pedestal (perspective ellipses)
        $pedestalDark = imagecolorallocate($img, 20, 20, 25);
        $pedestalRim = imagecolorallocate($img, 165, 130, 58);
        $pedestalGlow = imagecolorallocatealpha($img, 212, 175, 92, 95);
        imagefilledellipse($img, $cx, 456, 390, 62, $pedestalGlow);
        imagefilledellipse($img, $cx, 448, 350, 48, $pedestalDark);
        imageellipse($img, $cx, 448, 350, 48, $pedestalRim);

        // Rotating 3D sculptural athlete/monolith silhouette (shoulders, torso V-taper, head, arms, barbell plates)
        $cos = cos($rad);
        $sin = sin($rad);
        $facing = abs($cos);
        $depthSign = $cos >= 0 ? 1 : -1;

        $torsoWidth = (int) (46 + 86 * $facing);
        $waistWidth = (int) (34 + 34 * $facing);
        $shoulderY = 178;
        $waistY = 326;
        $hipY = 432;

        // Silhouette base & metallic gold rim
        $bodyFill = imagecolorallocate($img, 28, 29, 34);
        $bodyHighlight = imagecolorallocate($img, 58, 52, 42);
        $goldRim = imagecolorallocate($img, 212, 174, 86);
        $goldBright = imagecolorallocate($img, 240, 208, 128);

        // Legs
        $legOffset = (int) (18 + 26 * $facing);
        imagefilledpolygon($img, [
            $cx - $waistWidth, $waistY,
            $cx - 4, $waistY,
            $cx - $legOffset + 12, $hipY,
            $cx - $legOffset - 22, $hipY,
        ], $bodyFill);
        imagefilledpolygon($img, [
            $cx + 4, $waistY,
            $cx + $waistWidth, $waistY,
            $cx + $legOffset + 22, $hipY,
            $cx + $legOffset - 12, $hipY,
        ], $bodyFill);

        // V-tapered torso
        $torsoPoly = [
            $cx - $torsoWidth, $shoulderY,
            $cx + $torsoWidth, $shoulderY,
            $cx + $waistWidth, $waistY,
            $cx - $waistWidth, $waistY,
        ];
        imagefilledpolygon($img, $torsoPoly, $bodyFill);

        // Rim highlight edge shifting based on rotation angle
        $rimSide = $sin >= 0 ? 1 : -1;
        $rimShift = (int) ($rimSide * $torsoWidth * 0.82);
        imagefilledpolygon($img, [
            $cx + $rimShift, $shoulderY + 4,
            $cx + ($rimSide * $torsoWidth), $shoulderY,
            $cx + ($rimSide * $waistWidth), $waistY,
            $cx + (int) ($rimSide * $waistWidth * 0.7), $waistY,
        ], $bodyHighlight);

        // Deltoid caps & arms
        $armSpan = (int) (54 + 108 * $facing);
        $armRadius = (int) (24 + 12 * (1 - $facing));
        imagefilledellipse($img, $cx - $torsoWidth + 6, $shoulderY + 14, $armRadius * 2, $armRadius * 2, $bodyFill);
        imagefilledellipse($img, $cx + $torsoWidth - 6, $shoulderY + 14, $armRadius * 2, $armRadius * 2, $bodyFill);

        // Raised athletic champion forearms
        $handOffsetY = 148 + (int) (12 * sin($rad * 2));
        imageline($img, $cx - $torsoWidth, $shoulderY + 16, $cx - $armSpan, $handOffsetY, $goldRim);
        imageline($img, $cx + $torsoWidth, $shoulderY + 16, $cx + $armSpan, $handOffsetY, $goldRim);
        imagefilledellipse($img, $cx - $armSpan, $handOffsetY, 22, 22, $bodyHighlight);
        imagefilledellipse($img, $cx + $armSpan, $handOffsetY, 22, 22, $bodyHighlight);

        // Head & jawline silhouette
        imagefilledellipse($img, $cx, 126, 48 + (int) (10 * $facing), 60, $bodyFill);
        imagearc($img, $cx, 126, 50 + (int) (10 * $facing), 62, 200, 340, $goldRim);

        // 3D-projected rotating Olympic barbell across shoulders
        $barHalfLen = 195;
        $bx1 = $cx - (int) ($barHalfLen * $cos);
        $by1 = 168 - (int) (24 * $sin);
        $bx2 = $cx + (int) ($barHalfLen * $cos);
        $by2 = 168 + (int) (24 * $sin);

        imagesetthickness($img, 6);
        imageline($img, $bx1, $by1, $bx2, $by2, $goldRim);
        imagesetthickness($img, 1);

        // Plates on both ends with perspective foreshortening
        $plateWidth = max(8, (int) (28 * abs($sin) + 8));
        $plateHeight = 76;
        $plateFill = imagecolorallocate($img, 36, 36, 42);
        imagefilledellipse($img, $bx1, $by1, $plateWidth, $plateHeight, $plateFill);
        imageellipse($img, $bx1, $by1, $plateWidth, $plateHeight, $goldBright);
        imagefilledellipse($img, $bx2, $by2, $plateWidth, $plateHeight, $plateFill);
        imageellipse($img, $bx2, $by2, $plateWidth, $plateHeight, $goldBright);

        // Rotating 360 degree tick ring on the pedestal
        $markerX = $cx + (int) (160 * sin($rad));
        $markerY = 448 + (int) (21 * $cos * $depthSign);
        imagefilledellipse($img, $markerX, $markerY, 12, 12, $goldBright);

        // Crisp outline on torso
        imageline($img, $cx - $torsoWidth, $shoulderY, $cx + $torsoWidth, $shoulderY, $goldRim);
        imageline($img, $cx - $torsoWidth, $shoulderY, $cx - $waistWidth, $waistY, $goldRim);
        imageline($img, $cx + $torsoWidth, $shoulderY, $cx + $waistWidth, $waistY, $goldRim);

        // Subtle telemetry overlay top-right (studio frame angle)
        $mutedGold = imagecolorallocate($img, 198, 163, 86);
        $label = sprintf('360 STUDIO // %03d DEG // FRAME %03d/%03d', (int) round($angleDeg), $frame, $totalFrames);
        imagestring($img, 2, $w - 295, 22, $label, $mutedGold);

        imagewebp($img, $path, 76);
        imagedestroy($img);
    }

    private function renderEditorialCard(string $path, int $w, int $h, string $eyebrow, string $title, int $seed): void
    {
        $img = imagecreatetruecolor($w, $h);
        $bg = imagecolorallocate($img, 14, 14, 18);
        imagefill($img, 0, 0, $bg);

        $spotX = (int) ($w * (0.35 + (($seed % 3) * 0.15)));
        $spotY = (int) ($h * 0.42);
        for ($r = 380; $r > 30; $r -= 24) {
            $t = 1 - ($r / 380);
            $c = imagecolorallocate($img, (int) (16 + 44 * $t), (int) (15 + 32 * $t), (int) (18 + 14 * $t));
            imagefilledellipse($img, $spotX, $spotY, $r * 2, (int) ($r * 1.4), $c);
        }

        // Architectural gold geometric framing lines
        $gold = imagecolorallocate($img, 201, 162, 75);
        $goldDim = imagecolorallocate($img, 96, 76, 36);
        $ivory = imagecolorallocate($img, 244, 241, 234);

        imagerectangle($img, 36, 36, $w - 37, $h - 37, $goldDim);
        imageline($img, 64, $h - 140, $w - 64, $h - 140, $goldDim);

        // Abstract barbell / podium emblem
        $emblemY = (int) ($h * 0.40);
        imagefilledellipse($img, (int) ($w / 2), $emblemY, 170, 170, imagecolorallocate($img, 24, 24, 30));
        imageellipse($img, (int) ($w / 2), $emblemY, 170, 170, $gold);
        imagesetthickness($img, 4);
        imageline($img, (int) ($w / 2) - 130, $emblemY, (int) ($w / 2) + 130, $emblemY, $gold);
        imagesetthickness($img, 1);

        imagestring($img, 4, 68, $h - 122, $eyebrow, $gold);
        imagestring($img, 5, 68, $h - 92, $title, $ivory);

        imagewebp($img, $path, 80);
        imagedestroy($img);
    }

    private function renderProductStudioShot(string $path, string $title, string $subtitle, int $seed): void
    {
        $w = 1000;
        $h = 1000;
        $img = imagecreatetruecolor($w, $h);
        $bg = imagecolorallocate($img, 16, 16, 21);
        imagefill($img, 0, 0, $bg);

        for ($r = 420; $r > 40; $r -= 24) {
            $t = 1 - ($r / 420);
            $c = imagecolorallocate($img, (int) (18 + 34 * $t), (int) (18 + 28 * $t), (int) (22 + 16 * $t));
            imagefilledellipse($img, 500, 440, $r * 2, $r * 2, $c);
        }

        $gold = imagecolorallocate($img, 201, 162, 75);
        $goldBright = imagecolorallocate($img, 232, 198, 118);
        $ivory = imagecolorallocate($img, 245, 243, 238);
        $charcoal = imagecolorallocate($img, 32, 33, 40);
        $border = imagecolorallocate($img, 78, 64, 34);

        imagerectangle($img, 40, 40, $w - 41, $h - 41, $border);

        // Minimalist product silhouette card
        $shapeType = $seed % 3;
        if ($shapeType === 0) {
            // Apparel torso silhouette
            imagefilledpolygon($img, [340, 260, 660, 260, 720, 380, 630, 410, 610, 690, 390, 690, 370, 410, 280, 380], $charcoal);
            imagepolygon($img, [340, 260, 660, 260, 720, 380, 630, 410, 610, 690, 390, 690, 370, 410, 280, 380], $gold);
        } elseif ($shapeType === 1) {
            // Gear / belt / supplement canister silhouette
            imagefilledrectangle($img, 340, 270, 660, 680, $charcoal);
            imagerectangle($img, 340, 270, 660, 680, $gold);
            imagefilledrectangle($img, 360, 235, 640, 270, $gold);
        } else {
            // Crest / duffel silhouette
            imagefilledellipse($img, 500, 465, 420, 280, $charcoal);
            imageellipse($img, 500, 465, 420, 280, $goldBright);
            imageellipse($img, 500, 465, 360, 220, $border);
        }

        imagestring($img, 4, 80, 825, 'TITAN IRON ATHLETICS // OFFICIAL GEAR', $gold);
        imagestring($img, 5, 80, 860, $title, $ivory);
        imagestring($img, 3, 80, 895, $subtitle, $goldBright);

        imagewebp($img, $path, 82);
        imagedestroy($img);
    }
}
