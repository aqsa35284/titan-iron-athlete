<?php

namespace App\Services;

class AssetResolver
{
    public function mode(): string
    {
        $configured = (string) config('assets.mode', 'placeholder');
        $allowed = config('assets.allowed_modes', ['placeholder', 'real']);

        return in_array($configured, $allowed, true) ? $configured : 'placeholder';
    }

    public function url(string $relativePath): string
    {
        $cleanPath = ltrim($relativePath, '/');

        return asset('assets/'.$this->mode().'/'.$cleanPath);
    }

    public function heroFramePath(int $frameNumber): string
    {
        $prefix = (string) config('assets.hero_frame_prefix', 'frame-');
        $extension = (string) config('assets.hero_frame_extension', 'webp');
        $padded = str_pad((string) max(1, $frameNumber), 3, '0', STR_PAD_LEFT);

        return 'hero-frames/'.$prefix.$padded.'.'.$extension;
    }

    public function heroFrameUrl(int $frameNumber): string
    {
        return $this->url($this->heroFramePath($frameNumber));
    }

    /**
     * @return array{mode: string, baseUrl: string, frameCount: int, prefix: string, extension: string, posterUrl: string}
     */
    public function heroManifest(): array
    {
        return [
            'mode' => $this->mode(),
            'baseUrl' => asset('assets/'.$this->mode().'/hero-frames'),
            'frameCount' => max(1, (int) config('assets.hero_frame_count', 120)),
            'prefix' => (string) config('assets.hero_frame_prefix', 'frame-'),
            'extension' => (string) config('assets.hero_frame_extension', 'webp'),
            'posterUrl' => $this->heroFrameUrl(1),
        ];
    }

    public function exists(string $relativePath): bool
    {
        $cleanPath = ltrim($relativePath, '/');

        return file_exists(public_path('assets/'.$this->mode().'/'.$cleanPath));
    }
}
