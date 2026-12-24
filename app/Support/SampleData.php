<?php

namespace App\Support;

final class SampleData
{
    public static function heroSlides(): array
    {
        return [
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
    }

    public static function welcomePage(): array
    {
        return [
            'key' => 'welcome',
            'title' => 'Preparing Resilient Seafarers for Tomorrow\'s Oceans',
            'body' => "At Sucky Maritime University, we unite rigorous academic scholarship with real-world command experience. Every cadet graduates ready to lead safely, sustainably, and ethically across international waters.\n\nProf. Capt. Hendra Wijaya, M.Mar. — Rector, Sucky Maritime University",
            'image_path' => 'images/samples/rector.svg',
        ];
    }

    public static function visionMissionPage(): array
    {
        return [
            'key' => 'vision_mission',
            'title' => 'Advancing Maritime Science & Seafaring Leadership',
            'body' => "Our Vision\nTo become a globally recognized center of excellence in maritime education, sustainable shipping, and marine technology by 2035.\n\nOur Mission\nDeliver competency-based nautical, engineering, and port logistics curricula meeting international IMO standards.\nAdvance green propulsion, smart port automation, and marine safety engineering through industry partnerships.\nGuarantee structured onboard training aboard our university fleet prior to officer licensing exams.\nEmpower regional seafarers and maritime SMEs through certified short courses and safety outreach.",
            'image_path' => 'images/samples/news-logistics.svg',
        ];
    }

    public static function studyPrograms(): array
    {
        return [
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
    }

    public static function facilities(): array
    {
        return [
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
    }

    public static function posts(): array
    {
        return [
            [
                'user_id' => 1,
                'type' => 'news',
                'title' => 'KM Sucky Nusantara Completes Annual Sea Trial',
                'slug' => 'km-sucky-nusantara-completes-annual-sea-trial',
                'excerpt' => 'Flagship training vessel passed dynamic positioning and radar calibration ahead of the 2027 cadet voyage.',
                'body' => "Sucky Maritime University's flagship training vessel, KM Sucky Nusantara, has completed its annual five-day sea trial in the Java Sea.\n\nThe vessel underwent full propulsion endurance tests, ECDIS and ARPA radar recalibration, and emergency steering drills ahead of the January 2027 cadet embarkation schedule.",
                'image_path' => 'images/samples/hero-vessel.svg',
                'published_at' => '2026-12-18 09:00:00',
            ],
            [
                'user_id' => 1,
                'type' => 'news',
                'title' => 'Green Shipping Symposium Draws 18 Maritime Academies',
                'slug' => 'green-shipping-symposium-draws-18-maritime-academies',
                'excerpt' => 'Faculty and industry leaders presented low-emission propulsion research at the coastal auditorium.',
                'body' => "More than 240 maritime researchers, naval architects, and shipping executives gathered for the 2026 Green Shipping & Decarbonization Symposium.\n\nKeynote sessions explored methanol dual-fuel retrofits, shore-power port infrastructure, and weather-routing tools designed to reduce vessel fuel consumption.",
                'image_path' => 'images/samples/hero-bridge.svg',
                'published_at' => '2026-12-12 10:00:00',
            ],
            [
                'user_id' => 1,
                'type' => 'news',
                'title' => 'New Maritime Logistics Wing Opens for 2027 Cohort',
                'slug' => 'new-maritime-logistics-wing-opens-for-2027-cohort',
                'excerpt' => 'Equipped with port terminal simulation labs and collaborative research studios overlooking the harbor.',
                'body' => "The newly inaugurated Maritime Logistics Wing adds six container-terminal simulation studios and a dedicated customs and chartering resource center.\n\nDesigned with natural coastal ventilation and harbor-facing study terraces, the building will host 600 students starting in the Spring 2027 semester.",
                'image_path' => 'images/samples/news-logistics.svg',
                'published_at' => '2026-12-05 08:30:00',
            ],
            [
                'user_id' => 1,
                'type' => 'announcement',
                'title' => 'Spring 2027 Cadet Admission Registration Opens',
                'slug' => 'spring-2027-cadet-admission-registration-opens',
                'excerpt' => 'Prospective cadets may submit their admission documents through the academic portal.',
                'body' => 'Registration for the Spring 2027 cadet admission cycle is now open for Nautical Science, Marine Engineering, Port & Maritime Logistics, and Naval Architecture.',
                'image_path' => 'images/samples/news-logistics.svg',
                'published_at' => '2026-12-22 08:00:00',
            ],
            [
                'user_id' => 1,
                'type' => 'announcement',
                'title' => 'KM Sucky Nusantara Boarding Briefing — Batch 42',
                'slug' => 'km-sucky-nusantara-boarding-briefing-batch-42',
                'excerpt' => 'Mandatory briefing for cadets joining the January training voyage.',
                'body' => 'All cadets assigned to Batch 42 must attend the boarding briefing at the Main Auditorium on January 8, 2027, at 09:00 local time.',
                'image_path' => 'images/samples/hero-vessel.svg',
                'published_at' => '2026-12-19 11:00:00',
            ],
            [
                'user_id' => 1,
                'type' => 'announcement',
                'title' => 'Updated STCW 2027 Refresher Cohort Dates Published',
                'slug' => 'updated-stcw-2027-refresher-cohort-dates-published',
                'excerpt' => 'The refresher schedule has been adjusted for the January and February cohorts.',
                'body' => 'Updated cohort dates for the 2027 STCW refresher programs are now available on the Maritime Training page. Participants should review their assigned sessions before arrival.',
                'image_path' => 'images/samples/hero-bridge.svg',
                'published_at' => '2026-12-15 13:00:00',
            ],
        ];
    }

    public static function maritimeCourses(): array
    {
        return [
            [
                'id' => 1,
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
                'id' => 2,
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
                'id' => 3,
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
                'id' => 4,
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
    }

    public static function shipSchedules(): array
    {
        return [
            [
                'id' => 1,
                'maritime_course_id' => 1,
                'ship_name' => 'KM Sucky Nusantara',
                'departure_port' => 'Jakarta',
                'route' => 'Jakarta — Surabaya',
                'departs_at' => '2027-01-14 08:00:00',
                'returns_at' => '2027-01-24 18:00:00',
                'quota' => 120,
                'status' => 'scheduled',
            ],
            [
                'id' => 2,
                'maritime_course_id' => 2,
                'ship_name' => 'KM Samudra Pratama',
                'departure_port' => 'Surabaya',
                'route' => 'Surabaya — Makassar',
                'departs_at' => '2027-01-22 07:00:00',
                'returns_at' => '2027-02-02 17:00:00',
                'quota' => 95,
                'status' => 'scheduled',
            ],
            [
                'id' => 3,
                'maritime_course_id' => 3,
                'ship_name' => 'KM Bahari Mandiri',
                'departure_port' => 'Jakarta',
                'route' => 'Jakarta — Batam',
                'departs_at' => '2027-02-05 08:00:00',
                'returns_at' => '2027-02-16 18:00:00',
                'quota' => 80,
                'status' => 'scheduled',
            ],
            [
                'id' => 4,
                'maritime_course_id' => null,
                'ship_name' => 'KM Bahari Mandiri',
                'departure_port' => 'Jakarta',
                'route' => 'Jakarta — Semarang',
                'departs_at' => '2027-01-03 08:00:00',
                'returns_at' => '2027-01-10 18:00:00',
                'quota' => 80,
                'status' => 'cancelled',
            ],
        ];
    }

    public static function testimonials(): array
    {
        return [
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
    }

    public static function siteLinks(): array
    {
        return [
            [
                'label' => 'SIAKAD Academic Portal',
                'url' => 'https://siakad.suckymaritime.ac.id',
                'sort_order' => 1,
            ],
            [
                'label' => 'Maritime E-Learning (LMS)',
                'url' => 'https://lms.suckymaritime.ac.id',
                'sort_order' => 2,
            ],
            [
                'label' => 'Digital Maritime Library',
                'url' => 'https://library.suckymaritime.ac.id',
                'sort_order' => 3,
            ],
            [
                'label' => 'STCW Certificate Verification',
                'url' => 'https://stcw.suckymaritime.ac.id',
                'sort_order' => 4,
            ],
        ];
    }
}
