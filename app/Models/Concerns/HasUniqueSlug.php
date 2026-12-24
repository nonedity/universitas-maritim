<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait HasUniqueSlug
{
    public static function bootHasUniqueSlug(): void
    {
        static::creating(function (Model $model): void {
            $model->slug = $model->makeUniqueSlug();
        });
    }

    protected function makeUniqueSlug(): string
    {
        $base = Str::slug((string) ($this->slug ?: $this->{$this->slugSource()}));

        if ($base === '') {
            $base = Str::random(8);
        }

        $slug = $base;
        $suffix = 2;

        while ($this->slugExists($slug)) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    protected function slugExists(string $slug): bool
    {
        $query = static::query()->where('slug', $slug);

        if ($this->exists) {
            $query->where($this->getKeyName(), '!=', $this->getKey());
        }

        return $query->exists();
    }

    protected function slugSource(): string
    {
        return 'title';
    }
}
