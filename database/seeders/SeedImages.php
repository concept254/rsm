<?php

namespace Database\Seeders;

/**
 * Small helpers shared by the seeders.
 *
 * Images are optional. Drop a file at uploads/<folder>/<slug>.jpg (or .jpeg/.png/.webp)
 * inside either public/ or storage/app/public/ and the next seed run links it automatically.
 * Nothing breaks when a file is missing: the column simply stays empty.
 * See IMAGES.md for the exact filenames the seed data expects.
 */
class SeedImages
{
    public static function find(string $folder, string $name): ?string
    {
        foreach ([public_path(), storage_path('app/public')] as $root) {
            foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                $relative = "uploads/$folder/$name.$ext";
                if (is_file($root.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $relative))) {
                    return $relative;
                }
            }
        }

        return null;
    }

    public static function slug(string $text): string
    {
        $text = strtolower(trim($text));
        $text = str_replace(['&', "'", '’'], ['and', '', ''], $text);

        return trim(preg_replace('/[^a-z0-9]+/', '-', $text), '-');
    }
}
