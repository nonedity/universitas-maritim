<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'title' => 'Charting Excellence in Global Maritime Education',
                'subtitle' => 'Accredited STCW academic programs, full-mission bridge simulation, and dedicated sea-time aboard our training fleet.',
                'image_path' => 'images/samples/hero-vessel.svg',
                'link_url' => '/profile',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Full-Mission Bridge & Engine Simulation',
                'subtitle' => 'Prepare for international watchkeeping certificates with 360-degree bridge simulators and ARPA radar labs.',
                'image_path' => 'images/samples/hero-bridge.svg',
                'link_url' => '/trainings',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Safety & Sea Survival Excellence',
                'subtitle' => 'Hands-on Basic Safety Training and offshore emergency response drills in our dedicated maritime survival complex.',
                'image_path' => 'images/samples/hero-survival.svg',
                'link_url' => '/trainings',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::query()->create($slide);
        }
    }
}
