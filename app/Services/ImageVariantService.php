<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageVariantService
{
    public function storeUserPhotoVariants(UploadedFile $file): array
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $ext = 'jpg';
        }

        $baseName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeBase = preg_replace('/[^a-zA-Z0-9_-]/', '_', $baseName) ?: 'avatar';
        $uniqueName = "{$safeBase}_" . uniqid() . '.' . $ext;

        $rawBytes = file_get_contents($file->getRealPath());

        $originalPath = "users/photos/original/{$uniqueName}";
        $thumbPath = "users/photos/thumbnail/{$uniqueName}";
        $squarePath = "users/photos/square/{$uniqueName}";

        Storage::disk('public')->put($originalPath, $rawBytes);

        if (! extension_loaded('gd')) {
            Storage::disk('public')->put($thumbPath, $rawBytes);
            Storage::disk('public')->put($squarePath, $rawBytes);

            return [
                'photo' => $originalPath,
                'photo_thumbnail' => $thumbPath,
                'photo_square' => $squarePath,
            ];
        }

        $src = @imagecreatefromstring($rawBytes);
        if (! $src) {
            Storage::disk('public')->put($thumbPath, $rawBytes);
            Storage::disk('public')->put($squarePath, $rawBytes);

            return [
                'photo' => $originalPath,
                'photo_thumbnail' => $thumbPath,
                'photo_square' => $squarePath,
            ];
        }

        $srcW = imagesx($src);
        $srcH = imagesy($src);

        // Thumbnail
        $targetThumbW = min(300, $srcW);
        $targetThumbH = max(1, (int) round($srcH * ($targetThumbW / max(1, $srcW))));
        $thumbImg = $this->createCanvas($targetThumbW, $targetThumbH, $ext);
        imagecopyresampled($thumbImg, $src, 0, 0, 0, 0, $targetThumbW, $targetThumbH, $srcW, $srcH);
        Storage::disk('public')->put($thumbPath, $this->encodeImage($thumbImg, $ext));
        imagedestroy($thumbImg);

        // Square
        $cropSize = min($srcW, $srcH);
        $srcX = (int) floor(($srcW - $cropSize) / 2);
        $srcY = (int) floor(($srcH - $cropSize) / 2);
        $squareImg = $this->createCanvas(200, 200, $ext);
        imagecopyresampled($squareImg, $src, 0, 0, $srcX, $srcY, 200, 200, $cropSize, $cropSize);
        Storage::disk('public')->put($squarePath, $this->encodeImage($squareImg, $ext));
        imagedestroy($squareImg);

        imagedestroy($src);

        return [
            'photo' => $originalPath,
            'photo_thumbnail' => $thumbPath,
            'photo_square' => $squarePath,
        ];
    }

    public function deleteVariants(?string ...$paths): void
    {
        foreach ($paths as $path) {
            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }
    }

    private function createCanvas(int $width, int $height, string $ext): \GdImage
    {
        $canvas = imagecreatetruecolor($width, $height);
        if (in_array($ext, ['png', 'webp'], true)) {
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
            imagefill($canvas, 0, 0, $transparent);
        }

        return $canvas;
    }

    private function encodeImage(\GdImage $image, string $ext): string
    {
        ob_start();
        match ($ext) {
            'png' => imagepng($image, null, 6),
            'webp' => function_exists('imagewebp') ? imagewebp($image, null, 85) : imagejpeg($image, null, 88),
            default => imagejpeg($image, null, 88),
        };

        return (string) ob_get_clean();
    }
}
