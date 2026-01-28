<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class ImageUpload
{
    /**
     * Create a new class instance.
     */
    public static function upload($folder, $image): string
    {
        $path = Storage::disk('public')->putFile($folder, $image);

        return config('app.url') . '/storage/' . $path;
    }

    public static function delete(?string $filePath): bool
    {
        if (!$filePath) {
            return false;
        }

        // Extract the path after '/storage/'
        $path = str_replace(config('app.url') . '/storage/', '', $filePath);

        // Delete from storage
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }

        return false;
    }
}
