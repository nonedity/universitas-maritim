<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    /** @use HasFactory<PageFactory> */
    use HasFactory, HasImageUrl;

    protected $fillable = [
        'key',
        'title',
        'body',
        'image_path',
    ];

    public function getRouteKeyName(): string
    {
        return 'key';
    }
}
