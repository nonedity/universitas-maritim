<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use App\Support\SampleData;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        foreach (SampleData::heroSlides() as $slide) {
            HeroSlide::query()->create($slide);
        }
    }
}
