<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\MaritimeCourseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaritimeCourse extends Model
{
    /** @use HasFactory<MaritimeCourseFactory> */
    use HasFactory, HasImageUrl, HasUniqueSlug;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'description',
        'duration_days',
        'requirements',
        'certificate',
        'image_path',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'duration_days' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function shipSchedules(): HasMany
    {
        return $this->hasMany(ShipSchedule::class);
    }

    protected function slugSource(): string
    {
        return 'name';
    }
}
