<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'name' => 'Nautical Science',
                'slug' => 'nautical-science',
                'degree' => 'B.Sc.',
                'description' => 'Covers bridge watchkeeping, celestial and electronic navigation, cargo handling, and maritime meteorology with a twelve-month sea project.',
                'image_path' => 'images/samples/hero-vessel.svg',
            ],
            [
                'name' => 'Marine Engineering',
                'slug' => 'marine-engineering',
                'degree' => 'B.Eng.',
                'description' => 'Focuses on marine diesel propulsion, auxiliary machinery, electrical power distribution, and automated engine room diagnostics.',
                'image_path' => 'images/samples/hero-engine.svg',
            ],
            [
                'name' => 'Port & Maritime Logistics',
                'slug' => 'port-maritime-logistics',
                'degree' => 'B.Sc.',
                'description' => 'Prepares graduates for container terminal management, chartering, customs compliance, and multimodal ocean freight optimization.',
                'image_path' => 'images/samples/news-logistics.svg',
            ],
            [
                'name' => 'Naval Architecture & Shipbuilding',
                'slug' => 'naval-architecture-shipbuilding',
                'degree' => 'B.Eng.',
                'description' => 'Teaches CAD hull modeling, structural analysis, ship stability, and eco-friendly vessel retrofitting for modern shipyards.',
                'image_path' => 'images/samples/hero-bridge.svg',
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::query()->create($program);
        }
    }
}
