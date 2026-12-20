<?php

namespace App\Helpers;

class ImageHelper
{
    public static function uploadAndResize($file, string $directory, string $fileName, ?int $width = null, ?int $height = null): string
    {
        $destinationPath = public_path($directory);
        if (! is_dir($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $sourcePath = $file->getRealPath();

        // Fallback to direct move for webp/avif or when GD cannot decode the file
        if (! in_array($extension, ['jpeg', 'jpg', 'png', 'gif'], true) || ! function_exists('imagecreatetruecolor')) {
            $file->move($destinationPath, $fileName);

            return $fileName;
        }

        $image = match ($extension) {
            'jpeg', 'jpg' => @imagecreatefromjpeg($sourcePath),
            'png' => @imagecreatefrompng($sourcePath),
            'gif' => @imagecreatefromgif($sourcePath),
            default => false,
        };

        if (! $image) {
            $file->move($destinationPath, $fileName);

            return $fileName;
        }

        if ($width) {
            $oldWidth = imagesx($image);
            $oldHeight = imagesy($image);
            $aspectRatio = $oldHeight > 0 ? ($oldWidth / $oldHeight) : 1;
            $targetHeight = $height ?: (int) round($width / $aspectRatio);

            $newImage = imagecreatetruecolor($width, $targetHeight);
            if ($extension === 'png' || $extension === 'gif') {
                imagealphablending($newImage, false);
                imagesavealpha($newImage, true);
            }
            imagecopyresampled($newImage, $image, 0, 0, 0, 0, $width, $targetHeight, $oldWidth, $oldHeight);
            imagedestroy($image);
            $image = $newImage;
        }

        $targetFile = rtrim($destinationPath, '/') . '/' . $fileName;
        match ($extension) {
            'jpeg', 'jpg' => imagejpeg($image, $targetFile, 88),
            'png' => imagepng($image, $targetFile),
            'gif' => imagegif($image, $targetFile),
        };

        imagedestroy($image);

        return $fileName;
    }

    public static function deleteIfExists(string $directory, ?string $fileName, array $protected = ['default.jpg', 'user-boy.jpg', 'user-girl.png']): void
    {
        if (! $fileName || in_array($fileName, $protected, true)) {
            return;
        }

        $fullPath = rtrim(public_path($directory), '/') . '/' . $fileName;
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
