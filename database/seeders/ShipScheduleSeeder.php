<?php

namespace Database\Seeders;

use App\Enums\ShipScheduleStatus;
use App\Models\MaritimeCourse;
use App\Models\ShipSchedule;
use Illuminate\Database\Seeder;

class ShipScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $courses = MaritimeCourse::query()->get()->keyBy('slug');

        $schedules = [
            [
                'course_slug' => 'basic-safety-training-bst',
                'ship_name' => 'KM Sucky Nusantara',
                'departure_port' => 'Jakarta',
                'route' => 'Jakarta — Surabaya',
                'departs_at' => '2027-01-14 08:00:00',
                'returns_at' => '2027-01-24 18:00:00',
                'quota' => 120,
                'status' => ShipScheduleStatus::Scheduled,
            ],
            [
                'course_slug' => 'ecdis-radar-arpa-operations',
                'ship_name' => 'KM Samudra Pratama',
                'departure_port' => 'Surabaya',
                'route' => 'Surabaya — Makassar',
                'departs_at' => '2027-01-22 07:00:00',
                'returns_at' => '2027-02-02 17:00:00',
                'quota' => 95,
                'status' => ShipScheduleStatus::Scheduled,
            ],
            [
                'course_slug' => 'engine-room-resource-management',
                'ship_name' => 'KM Bahari Mandiri',
                'departure_port' => 'Jakarta',
                'route' => 'Jakarta — Batam',
                'departs_at' => '2027-02-05 08:00:00',
                'returns_at' => '2027-02-16 18:00:00',
                'quota' => 80,
                'status' => ShipScheduleStatus::Scheduled,
            ],
            [
                'course_slug' => null,
                'ship_name' => 'KM Bahari Mandiri',
                'departure_port' => 'Jakarta',
                'route' => 'Jakarta — Semarang',
                'departs_at' => '2027-01-03 08:00:00',
                'returns_at' => '2027-01-10 18:00:00',
                'quota' => 80,
                'status' => ShipScheduleStatus::Cancelled,
            ],
        ];

        foreach ($schedules as $schedule) {
            $courseSlug = $schedule['course_slug'];
            unset($schedule['course_slug']);

            if ($courseSlug === null) {
                ShipSchedule::query()->create($schedule);

                continue;
            }

            $courses->get($courseSlug)->shipSchedules()->create($schedule);
        }
    }
}
