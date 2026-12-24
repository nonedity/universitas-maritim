<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\StudyProgramFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyProgram extends Model
{
    /** @use HasFactory<StudyProgramFactory> */
    use HasFactory, HasImageUrl, HasUniqueSlug;

    protected $fillable = [
        'name',
        'slug',
        'degree',
        'description',
        'image_path',
    ];

    protected function slugSource(): string
    {
        return 'name';
    }
}
