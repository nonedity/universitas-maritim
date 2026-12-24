<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Support\SampleData;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        foreach (SampleData::facilities() as $facility) {
            Facility::query()->create($facility);
        }
    }
}
