<?php

namespace Database\Seeders;

use App\Models\MaritimeCourse;
use Illuminate\Database\Seeder;

class MaritimeCourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            [
                'name' => 'Basic Safety Training (BST)',
                'slug' => 'basic-safety-training-bst',
                'category' => 'Safety & Survival',
                'description' => 'Mandatory international seafarer safety certification covering personal survival techniques, fire prevention and fire fighting, elementary first aid, and personal safety and social responsibilities.',
                'duration_days' => 5,
                'requirements' => 'Open to cadets, active seafarers, and offshore personnel with a valid medical certificate.',
                'certificate' => 'STCW A-VI/1',
                'image_path' => 'images/samples/hero-survival.svg',
                'is_published' => true,
            ],
            [
                'name' => 'ECDIS & Radar ARPA Operations',
                'slug' => 'ecdis-radar-arpa-operations',
                'category' => 'Navigation',
                'description' => 'Simulator-based training on Electronic Chart Display and Information Systems, route planning, sensor integration, and ARPA collision avoidance.',
                'duration_days' => 4,
                'requirements' => 'Applicants should hold a valid certificate of competency or be in their final year of nautical studies.',
                'certificate' => 'IMO Model Course 1.27',
                'image_path' => 'images/samples/hero-bridge.svg',
                'is_published' => true,
            ],
            [
                'name' => 'Engine Room Resource Management',
                'slug' => 'engine-room-resource-management',
                'category' => 'Engineering',
                'description' => 'Leadership, teamwork, and fault-isolation training for marine engineering officers in our full-mission diesel-electric engine room simulator.',
                'duration_days' => 3,
                'requirements' => 'Marine engineering cadets and officers with prior watchkeeping experience.',
                'certificate' => 'STCW A-III/1',
                'image_path' => 'images/samples/hero-engine.svg',
                'is_published' => true,
            ],
            [
                'name' => 'Advanced Fire Fighting',
                'slug' => 'advanced-fire-fighting',
                'category' => 'Safety & Survival',
                'description' => 'Advanced fire-fighting command, breathing apparatus control, and damage-control exercises for senior officers.',
                'duration_days' => 5,
                'requirements' => 'Hold a valid Basic Safety Training certificate and at least twelve months of sea service.',
                'certificate' => 'STCW A-VI/3',
                'image_path' => 'images/samples/hero-survival.svg',
                'is_published' => false,
            ],
        ];

        foreach ($courses as $course) {
            MaritimeCourse::query()->create($course);
        }
    }
}
