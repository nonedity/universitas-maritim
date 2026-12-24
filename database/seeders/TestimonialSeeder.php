<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'name' => 'Capt. Dimas Prakoso',
                'role' => 'Nautical Science \'19 • LNG Carrier Master',
                'quote' => 'Our six-month sea project aboard KM Sucky Nusantara gave me the bridge confidence I needed to pass my Second Mate exam on the first attempt.',
                'photo_path' => 'images/samples/avatar-dimas.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Sari Rahmawati, S.T.',
                'role' => 'Marine Engineering \'21 • Second Engineer',
                'quote' => 'The Engine Room Simulator mirrors real offshore vessel emergencies. Every troubleshooting drill directly prepared me for international fleet service.',
                'photo_path' => 'images/samples/avatar-sari.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Bagus Santoso',
                'role' => 'Port & Logistics \'23 • Terminal Planner',
                'quote' => 'Strong industry partnerships meant I secured a terminal operations internship at Tanjung Priok before my final semester even concluded.',
                'photo_path' => 'images/samples/avatar-bagus.svg',
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::query()->create($testimonial);
        }
    }
}
