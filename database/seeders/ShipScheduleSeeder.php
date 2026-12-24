<?php

namespace Database\Seeders;

use App\Models\MaritimeCourse;
use App\Models\ShipSchedule;
use App\Support\SampleData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class ShipScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $courses = MaritimeCourse::query()->get()->keyBy('slug');
        $courseSlugs = collect(SampleData::maritimeCourses())
            ->mapWithKeys(fn (array $course): array => [$course['id'] => $course['slug']]);

        foreach (SampleData::shipSchedules() as $schedule) {
            $attributes = Arr::except($schedule, ['id', 'maritime_course_id']);
            $sampleCourseId = $schedule['maritime_course_id'];

            if ($sampleCourseId === null) {
                ShipSchedule::query()->create($attributes);

                continue;
            }

            $course = $courses->get($courseSlugs->get($sampleCourseId));
            $course->shipSchedules()->create($attributes);
        }
    }
}
