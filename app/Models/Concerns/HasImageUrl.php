<?php

namespace App\Models\Concerns;

use App\Support\ImageUrl;

trait HasImageUrl
{
    public function getImageUrlAttribute(): ?string
    {
        $path = $this->attributes['image_path'] ?? $this->attributes['photo_path'] ?? null;

        return ImageUrl::make($path);
    }
}
