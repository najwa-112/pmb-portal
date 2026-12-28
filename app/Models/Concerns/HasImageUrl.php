<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

trait HasImageUrl
{
    public function getImageUrlAttribute(): ?string
    {
        $path = $this->image_path;

        if (empty($path)) {
            return null;
        }

        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        if (str_starts_with($path, '/images/')) {
            return $path;
        }

        $disk = config('pmb.upload_disk', 'public');

        return Storage::disk($disk)->url(ltrim($path, '/'));
    }
}