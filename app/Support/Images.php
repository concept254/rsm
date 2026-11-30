<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Stores public images in public/uploads. This avoids "storage:link",
 * which many shared hosts do not allow.
 */
class Images
{
    public const RULES = ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=8000,max_height=8000'];

    private const MAX_WIDTH = 1600;

    public static function store(UploadedFile $file, string $folder): string
    {
        $extension = match ($file->getMimeType()) {
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'jpg',
        };
        $directory = public_path("uploads/$folder");
        File::ensureDirectoryExists($directory);
        $name = Str::random(32).'.'.$extension;
        $file->move($directory, $name);
        self::shrink("$directory/$name", $extension);

        return "uploads/$folder/$name";
    }

    public static function delete(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && ! str_contains($path, '..')) {
            File::delete(public_path($path));
        }
    }

    public static function url(?string $path): ?string
    {
        return $path ? asset($path) : null;
    }

    /** Resizes large photos so pages load quickly on slow networks. */
    private static function shrink(string $path, string $extension): void
    {
        $read = 'imagecreatefrom'.($extension === 'jpg' ? 'jpeg' : $extension);
        $size = @getimagesize($path);
        // Very large images are left alone so GD cannot run out of memory.
        if (! $size || ! function_exists($read) || $size[0] * $size[1] > 16_000_000) {
            return;
        }
        $rotate = 0;
        if ($extension === 'jpg' && function_exists('exif_read_data')) {
            $rotate = match ((int) (@exif_read_data($path)['Orientation'] ?? 1)) {
                3 => 180, 6 => -90, 8 => 90, default => 0,
            };
        }
        if ($size[0] <= self::MAX_WIDTH && ! $rotate) {
            return;
        }
        $image = @$read($path);
        if (! $image) {
            return;
        }
        if ($rotate) {
            $image = imagerotate($image, $rotate, 0);
        }
        if (imagesx($image) > self::MAX_WIDTH) {
            $image = imagescale($image, self::MAX_WIDTH);
        }
        imagealphablending($image, false);
        imagesavealpha($image, true);
        match ($extension) {
            'png' => imagepng($image, $path, 8),
            'webp' => imagewebp($image, $path, 82),
            default => imagejpeg($image, $path, 82),
        };
    }
}
