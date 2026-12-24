<?php

namespace Database\Seeders;

use App\Models\SiteLink;
use Illuminate\Database\Seeder;

class SiteLinkSeeder extends Seeder
{
    public function run(): void
    {
        $links = [
            [
                'label' => 'SIAKAD Academic Portal',
                'url' => 'https://siakad.krakoa.example',
                'sort_order' => 1,
            ],
            [
                'label' => 'Maritime E-Learning (LMS)',
                'url' => 'https://lms.krakoa.example',
                'sort_order' => 2,
            ],
            [
                'label' => 'Digital Maritime Library',
                'url' => 'https://library.krakoa.example',
                'sort_order' => 3,
            ],
            [
                'label' => 'STCW Certificate Verification',
                'url' => 'https://stcw.krakoa.example',
                'sort_order' => 4,
            ],
        ];

        foreach ($links as $link) {
            SiteLink::query()->create($link);
        }
    }
}
