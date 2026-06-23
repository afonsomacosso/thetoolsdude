<?php
namespace App\Services;

use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    public function upload(UploadedFile $file, string $baseName): string
    {
        $slug = Str::slug($baseName);
        $unique = uniqid('-', false);
        $filename = $slug . $unique . '.webp';
        $path = 'uploads/' . date('Y/m') . '/' . $filename;

        $image = Image::read($file->getRealPath());

        // Optimize: max 1920px wide, convert to WebP
        if ($image->width() > 1920) {
            $image->scale(width: 1920);
        }

        $webpContent = $image->toWebp(quality: 85)->toString();
        Storage::disk('public')->put($path, $webpContent);

        return $path;
    }

    public function delete(string $path): void
    {
        Storage::disk('public')->delete($path);
    }

    public function generatePlaceholder(string $title): string
    {
        // Returns path to a generated placeholder
        return 'images/placeholder.webp';
    }
}
