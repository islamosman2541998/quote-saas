<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Centralizes company-scoped image uploads (logo, stamp, signature, product
 * images) so storage paths and replace/delete semantics live in one place
 * instead of being re-implemented per controller.
 */
class ImageUploadService
{
    public function replace(?string $oldPath, UploadedFile $file, string $directory): string
    {
        $this->delete($oldPath);

        return $file->store($directory, 'public');
    }

    public function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
