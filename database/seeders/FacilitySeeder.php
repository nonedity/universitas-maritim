<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Full-Mission Bridge Simulator',
                'description' => '360-degree projection dome simulating congested straits, night pilotage, ARPA radar operations, and severe weather maneuvering.',
                'image_path' => 'images/samples/hero-bridge.svg',
            ],
            [
                'name' => 'Marine Survival & Fire Complex',
                'description' => 'Heated survival pool with helicopter underwater escape training, enclosed lifeboat drills, and live fire-fighting mockups.',
                'image_path' => 'images/samples/hero-survival.svg',
            ],
            [
                'name' => 'University Training Fleet',
                'description' => 'Three dedicated training vessels led by KM Sucky Nusantara, a 3,200-GT ship with berths for 120 cadets and a dedicated training pier.',
                'image_path' => 'images/samples/hero-vessel.svg',
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::query()->create($facility);
        }
    }
}
