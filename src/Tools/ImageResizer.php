<?php

declare(strict_types=1);

namespace App\Tools;

final class ImageResizer
{
    /**
     * @return array{ok: bool, path?: string, width?: int, height?: int, error?: string}
     */
    public function resize(
        string $sourcePath,
        string $destPath,
        int $maxWidth,
        int $maxHeight,
        bool $keepRatio = true
    ): array {
        if (!is_file($sourcePath)) {
            return ['ok' => false, 'error' => 'Source image not found.'];
        }

        $maxWidth = max(1, min(4000, $maxWidth));
        $maxHeight = max(1, min(4000, $maxHeight));

        $info = @getimagesize($sourcePath);
        if ($info === false) {
            return ['ok' => false, 'error' => 'Unsupported or corrupt image.'];
        }

        [$srcW, $srcH, $type] = $info;
        $src = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($sourcePath),
            IMAGETYPE_PNG => @imagecreatefrompng($sourcePath),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : false,
            IMAGETYPE_GIF => @imagecreatefromgif($sourcePath),
            default => false,
        };

        if ($src === false) {
            return ['ok' => false, 'error' => 'Could not load image (need JPEG/PNG/WEBP/GIF).'];
        }

        if ($keepRatio) {
            $ratio = min($maxWidth / $srcW, $maxHeight / $srcH, 1.0);
            $dstW = max(1, (int) round($srcW * $ratio));
            $dstH = max(1, (int) round($srcH * $ratio));
        } else {
            $dstW = $maxWidth;
            $dstH = $maxHeight;
        }

        $dst = imagecreatetruecolor($dstW, $dstH);
        if ($dst === false) {
            imagedestroy($src);
            return ['ok' => false, 'error' => 'Could not create destination canvas.'];
        }

        if (in_array($type, [IMAGETYPE_PNG, IMAGETYPE_WEBP, IMAGETYPE_GIF], true)) {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
            imagefilledrectangle($dst, 0, 0, $dstW, $dstH, $transparent);
        }

        imagecopyresampled($dst, $src, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);

        $dir = dirname($destPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $saved = match ($type) {
            IMAGETYPE_JPEG => imagejpeg($dst, $destPath, 90),
            IMAGETYPE_PNG => imagepng($dst, $destPath, 6),
            IMAGETYPE_WEBP => function_exists('imagewebp') ? imagewebp($dst, $destPath, 90) : false,
            IMAGETYPE_GIF => imagegif($dst, $destPath),
            default => false,
        };

        imagedestroy($src);
        imagedestroy($dst);

        if (!$saved) {
            return ['ok' => false, 'error' => 'Failed to write resized image.'];
        }

        return ['ok' => true, 'path' => $destPath, 'width' => $dstW, 'height' => $dstH];
    }
}
