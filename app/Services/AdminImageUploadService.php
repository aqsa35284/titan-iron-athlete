<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminImageUploadService
{
    public function storeWebp(
        UploadedFile $file,
        string $folder,
        int $targetWidth,
        int $targetHeight,
        ?string $nameHint = null,
    ): string {
        if (! extension_loaded('gd') || ! function_exists('imagewebp')) {
            throw ValidationException::withMessages([
                'image_upload' => 'Server GD extension with WebP support is required for image uploads.',
            ]);
        }

        $realPath = $file->getRealPath();
        $info = $realPath ? @getimagesize($realPath) : false;

        if (! $info) {
            throw ValidationException::withMessages([
                'image_upload' => 'The uploaded file is not a valid image.',
            ]);
        }

        $source = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($realPath),
            IMAGETYPE_PNG => @imagecreatefrompng($realPath),
            IMAGETYPE_WEBP => @imagecreatefromwebp($realPath),
            default => null,
        };

        if (! $source) {
            throw ValidationException::withMessages([
                'image_upload' => 'Only JPG, PNG, and WebP images are supported.',
            ]);
        }

        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $exif = @exif_read_data($realPath);
            $orientation = is_array($exif) ? (int) ($exif['Orientation'] ?? 1) : 1;
            $rotated = match ($orientation) {
                3 => imagerotate($source, 180, 0),
                6 => imagerotate($source, -90, 0),
                8 => imagerotate($source, 90, 0),
                default => false,
            };
            if ($rotated !== false) {
                imagedestroy($source);
                $source = $rotated;
            }
        }

        $srcW = imagesx($source);
        $srcH = imagesy($source);
        $targetRatio = $targetWidth / max(1, $targetHeight);
        $srcRatio = $srcW / max(1, $srcH);

        if ($srcRatio > $targetRatio) {
            $cropH = $srcH;
            $cropW = (int) round($srcH * $targetRatio);
            $cropX = (int) round(($srcW - $cropW) / 2);
            $cropY = 0;
        } else {
            $cropW = $srcW;
            $cropH = (int) round($srcW / $targetRatio);
            $cropX = 0;
            $cropY = (int) round(($srcH - $cropH) / 2);
        }

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 9, 9, 11, 0);
        imagefill($canvas, 0, 0, $transparent);
        imagealphablending($canvas, true);
        imagecopyresampled($canvas, $source, 0, 0, $cropX, $cropY, $targetWidth, $targetHeight, $cropW, $cropH);

        $baseName = Str::slug($nameHint ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $baseName = $baseName !== '' ? Str::limit($baseName, 60, '') : 'asset';
        $filename = $baseName.'-'.strtolower(Str::random(6)).'.webp';
        $cleanFolder = trim($folder, '/');
        $relativePath = $cleanFolder.'/'.$filename;

        foreach (['real', 'placeholder'] as $mode) {
            $destination = public_path('assets/'.$mode.'/'.$relativePath);
            File::ensureDirectoryExists(dirname($destination));
            imagewebp($canvas, $destination, 84);
        }

        imagedestroy($source);
        imagedestroy($canvas);

        return $relativePath;
    }
}
