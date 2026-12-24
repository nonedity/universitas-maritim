<?php

namespace Database\Seeders;

use App\Models\MaritimeCourse;
use App\Support\SampleData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class MaritimeCourseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (SampleData::maritimeCourses() as $course) {
            MaritimeCourse::query()->create(Arr::except($course, ['id']));
        }
    }
}
