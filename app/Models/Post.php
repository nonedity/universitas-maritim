<?php

namespace App\Models;

use App\Enums\PostType;
use App\Models\Concerns\HasImageUrl;
use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory, HasImageUrl, HasUniqueSlug;

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'slug',
        'excerpt',
        'body',
        'image_path',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => PostType::class,
            'published_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
