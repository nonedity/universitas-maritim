<?php

namespace Database\Seeders;

use App\Models\SiteLink;
use App\Support\SampleData;
use Illuminate\Database\Seeder;

class SiteLinkSeeder extends Seeder
{
    public function run(): void
    {
        foreach (SampleData::siteLinks() as $link) {
            SiteLink::query()->create($link);
        }
    }
}
