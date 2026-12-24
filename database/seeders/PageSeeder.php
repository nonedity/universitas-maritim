<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        Page::query()->create([
            'key' => 'welcome',
            'title' => 'Preparing Resilient Seafarers for Tomorrow\'s Oceans',
            'body' => "At Krakoa Maritime University, we unite rigorous academic scholarship with real-world command experience. Every cadet graduates ready to lead safely, sustainably, and ethically across international waters.\n\nProf. Capt. Hendra Wijaya, M.Mar. — Rector, Krakoa Maritime University",
            'image_path' => 'images/samples/rector.svg',
        ]);

        Page::query()->create([
            'key' => 'vision_mission',
            'title' => 'Advancing Maritime Science & Seafaring Leadership',
            'body' => "Our Vision\nTo become a globally recognized center of excellence in maritime education, sustainable shipping, and marine technology by 2035.\n\nOur Mission\nDeliver competency-based nautical, engineering, and port logistics curricula meeting international IMO standards.\nAdvance green propulsion, smart port automation, and marine safety engineering through industry partnerships.\nGuarantee structured onboard training aboard our university fleet prior to officer licensing exams.\nEmpower regional seafarers and maritime SMEs through certified short courses and safety outreach.",
            'image_path' => 'images/samples/news-logistics.svg',
        ]);
    }
}
