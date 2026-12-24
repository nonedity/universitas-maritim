<?php

namespace Database\Seeders;

use App\Enums\PostType;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()
            ->where('email', config('portal.admin.email'))
            ->firstOrFail();

        $posts = [
            [
                'type' => PostType::News,
                'title' => 'KM Sucky Nusantara Completes Annual Sea Trial',
                'slug' => 'km-sucky-nusantara-completes-annual-sea-trial',
                'excerpt' => 'Flagship training vessel passed dynamic positioning and radar calibration ahead of the 2027 cadet voyage.',
                'body' => "Sucky Maritime University's flagship training vessel, KM Sucky Nusantara, has completed its annual five-day sea trial in the Java Sea.\n\nThe vessel underwent full propulsion endurance tests, ECDIS and ARPA radar recalibration, and emergency steering drills ahead of the January 2027 cadet embarkation schedule.",
                'image_path' => 'images/samples/hero-vessel.svg',
                'published_at' => '2026-12-18 09:00:00',
            ],
            [
                'type' => PostType::News,
                'title' => 'Green Shipping Symposium Draws 18 Maritime Academies',
                'slug' => 'green-shipping-symposium-draws-18-maritime-academies',
                'excerpt' => 'Faculty and industry leaders presented low-emission propulsion research at the coastal auditorium.',
                'body' => "More than 240 maritime researchers, naval architects, and shipping executives gathered for the 2026 Green Shipping & Decarbonization Symposium.\n\nKeynote sessions explored methanol dual-fuel retrofits, shore-power port infrastructure, and weather-routing tools designed to reduce vessel fuel consumption.",
                'image_path' => 'images/samples/hero-bridge.svg',
                'published_at' => '2026-12-12 10:00:00',
            ],
            [
                'type' => PostType::News,
                'title' => 'New Maritime Logistics Wing Opens for 2027 Cohort',
                'slug' => 'new-maritime-logistics-wing-opens-for-2027-cohort',
                'excerpt' => 'Equipped with port terminal simulation labs and collaborative research studios overlooking the harbor.',
                'body' => "The newly inaugurated Maritime Logistics Wing adds six container-terminal simulation studios and a dedicated customs and chartering resource center.\n\nDesigned with natural coastal ventilation and harbor-facing study terraces, the building will host 600 students starting in the Spring 2027 semester.",
                'image_path' => 'images/samples/news-logistics.svg',
                'published_at' => '2026-12-05 08:30:00',
            ],
            [
                'type' => PostType::Announcement,
                'title' => 'Spring 2027 Cadet Admission Registration Opens',
                'slug' => 'spring-2027-cadet-admission-registration-opens',
                'excerpt' => 'Prospective cadets may submit their admission documents through the academic portal.',
                'body' => 'Registration for the Spring 2027 cadet admission cycle is now open for Nautical Science, Marine Engineering, Port & Maritime Logistics, and Naval Architecture.',
                'image_path' => 'images/samples/news-logistics.svg',
                'published_at' => '2026-12-22 08:00:00',
            ],
            [
                'type' => PostType::Announcement,
                'title' => 'KM Sucky Nusantara Boarding Briefing — Batch 42',
                'slug' => 'km-sucky-nusantara-boarding-briefing-batch-42',
                'excerpt' => 'Mandatory briefing for cadets joining the January training voyage.',
                'body' => 'All cadets assigned to Batch 42 must attend the boarding briefing at the Main Auditorium on January 8, 2027, at 09:00 local time.',
                'image_path' => 'images/samples/hero-vessel.svg',
                'published_at' => '2026-12-19 11:00:00',
            ],
            [
                'type' => PostType::Announcement,
                'title' => 'Updated STCW 2027 Refresher Cohort Dates Published',
                'slug' => 'updated-stcw-2027-refresher-cohort-dates-published',
                'excerpt' => 'The refresher schedule has been adjusted for the January and February cohorts.',
                'body' => 'Updated cohort dates for the 2027 STCW refresher programs are now available on the Maritime Training page. Participants should review their assigned sessions before arrival.',
                'image_path' => 'images/samples/hero-bridge.svg',
                'published_at' => '2026-12-15 13:00:00',
            ],
        ];

        foreach ($posts as $post) {
            $admin->posts()->create($post);
        }
    }
}
