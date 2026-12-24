<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Support\SampleData;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        Page::query()->create(SampleData::welcomePage());
        Page::query()->create(SampleData::visionMissionPage());
    }
}
