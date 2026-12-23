# Real Production Assets Directory

Switch between placeholder assets and final athlete/product photography using a single setting in `.env`:

```env
ASSET_MODE=real
```

After changing `ASSET_MODE` in production, clear or rebuild Laravel's config cache:

```bash
php artisan config:cache
```

## Required Directory & Filename Conventions

Keep the exact relative paths and filenames below so templates and the GSAP ScrollTrigger 360° hero animation require zero code changes:

- `public/assets/real/hero-frames/frame-001.webp` through `frame-120.webp`
- `public/assets/real/journey/`:
  - `origin-2016.webp`
  - `first-stage-2018.webp`
  - `pro-card-2021.webp`
  - `olympia-prep-2024.webp`
  - `legacy-2026.webp`
- `public/assets/real/achievements/`:
  - `pro-title.webp`
  - `classic-champ.webp`
  - `iron-record.webp`
  - `athlete-year.webp`
- `public/assets/real/lifestyle/`:
  - `training.webp`
  - `nutrition.webp`
  - `recovery.webp`
  - `behind-the-scenes.webp`
- `public/assets/real/products/`:
  - `obsidian-hoodie.webp`
  - `obsidian-hoodie-back.webp`
  - `gold-stringer.webp`
  - `gold-stringer-detail.webp`
  - `lever-belt.webp`
  - `lever-belt-buckle.webp`
  - `lifting-straps.webp`
  - `preworkout-gold.webp`
  - `duffel-bag.webp`
  - `hex-dumbbells.webp`
  - `hex-dumbbells-detail.webp`
  - `cast-kettlebell.webp`
  - `bumper-plates.webp`
  - `whey-protein.webp`
  - `knee-sleeves.webp`
  - `steel-shaker.webp`

## Extracting 120 Rotation Frames with FFmpeg

Record a full 360° athlete turntable/camera orbit with fixed lighting, focal length, and framing, then extract normalized WebP frames:

```bash
ffmpeg -i athlete-360.mp4 -vf "fps=30,scale=1280:-2" -frames:v 120 -c:v libwebp -quality 78 -preset picture public/assets/real/hero-frames/frame-%03d.webp
```
