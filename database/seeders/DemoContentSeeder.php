<?php

namespace Database\Seeders;

use App\Enums\PostType;
use App\Enums\ShipScheduleStatus;
use App\Enums\UserRole;
use App\Models\Facility;
use App\Models\MaritimeCourse;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use RuntimeException;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $author = $this->resolveAuthor();

        $this->seedPosts($author);
        $this->seedStudyPrograms();
        $this->seedFacilities();
        $this->seedTestimonials();

        $courses = $this->seedCourses();
        $this->seedSchedules($courses);
    }

    private function resolveAuthor(): User
    {
        $author = User::query()
            ->where('email', config('portal.admin.email'))
            ->first()
            ?? User::query()->where('role', UserRole::Admin)->orderBy('id')->first()
            ?? User::query()->orderBy('id')->first();

        if ($author === null) {
            throw new RuntimeException('Cannot seed demo content: run DatabaseSeeder or create an admin user first.');
        }

        return $author;
    }

    private function seedPosts(User $author): void
    {
        $posts = [
            [
                'type' => PostType::News,
                'title' => 'Krakoa Cadets Win National Lifeboat Rescue Championship',
                'slug' => 'krakoa-cadets-win-national-lifeboat-rescue-championship',
                'excerpt' => 'A four-cadet crew from the Safety & Survival Centre finished first in the national lifeboat rescue drill held off Surabaya.',
                'body' => "Krakoa Maritime University cadets claimed first place in the National Lifeboat Rescue Championship after a demanding series of capsize recovery, tow-line, and first-aid scenarios.\n\nThe winning crew trained for eleven weeks in the Marine Survival & Fire Complex, completing night drills in the heated survival pool and open-water exercises aboard KM Phoenix.",
                'image_path' => 'images/samples/hero-survival.svg',
                'days_ago' => 6,
                'published_time' => '09:15',
            ],
            [
                'type' => PostType::News,
                'title' => 'Training Fleet Completes Annual Dry-Docking in Surabaya',
                'slug' => 'training-fleet-completes-annual-dry-docking-in-surabaya',
                'excerpt' => 'KM Phoenix, KM Storm, and KM Cyclops returned to service after hull inspections, propulsion overhauls, and safety-system checks.',
                'body' => "All three vessels of the university training fleet completed their annual dry-docking programme at a Surabaya shipyard ahead of the new sailing season.\n\nThe yard teams renewed hull coatings, inspected steering gear, and upgraded lifeboat release systems, while marine engineering cadets observed the survey process as part of their practical training.",
                'image_path' => 'images/samples/hero-vessel.svg',
                'days_ago' => 12,
                'published_time' => '10:30',
            ],
            [
                'type' => PostType::News,
                'title' => 'Hybrid Propulsion Testbed Enters Service at Marine Engineering Lab',
                'slug' => 'hybrid-propulsion-testbed-enters-service',
                'excerpt' => 'The new diesel-electric and battery hybrid bench gives cadets hands-on experience with low-emission vessel control.',
                'body' => "A new hybrid propulsion testbed has entered service in the Marine Engineering Laboratory, allowing cadets to study diesel-electric load sharing, battery storage, and shore-power transfer in a controlled environment.\n\nThe system was developed with regional shipyard engineers to mirror the control architecture of modern coastal ferries and offshore support vessels.",
                'image_path' => 'images/samples/hero-engine.svg',
                'days_ago' => 21,
                'published_time' => '08:45',
            ],
            [
                'type' => PostType::News,
                'title' => 'Port Logistics Students Coordinate Strait Emergency Simulation',
                'slug' => 'port-logistics-students-coordinate-strait-emergency-simulation',
                'excerpt' => 'Forty students managed berth allocation, cargo diversion, and incident communication during a two-day tabletop exercise.',
                'body' => "Students from the Port & Maritime Logistics programme coordinated a two-day emergency simulation in the Maritime Logistics Wing, responding to a simulated grounding incident in a congested strait.\n\nTeams managed vessel traffic separation, cargo diversion, and stakeholder communication while faculty assessors tracked decision-making under time pressure.",
                'image_path' => 'images/samples/news-logistics.svg',
                'days_ago' => 33,
                'published_time' => '14:00',
            ],
            [
                'type' => PostType::News,
                'title' => 'Research Team Publishes Coral-Safe Anchorage Guide',
                'slug' => 'research-team-publishes-coral-safe-anchorage-guide',
                'excerpt' => 'The guide combines hydrographic surveys and seagrass mapping to recommend low-impact anchorage areas for small vessels.',
                'body' => "A research team from the Faculty of Maritime Science has published a coral-safe anchorage guide for inter-island ports in eastern Indonesia.\n\nThe guide combines hydrographic surveys, seabed imagery, and local fisher interviews to identify anchoring zones that reduce damage to coral reefs and seagrass beds.",
                'image_path' => 'images/samples/hero-bridge.svg',
                'days_ago' => 47,
                'published_time' => '11:20',
            ],
            [
                'type' => PostType::News,
                'title' => 'Fourteen International Cadets Join Semester Exchange Programme',
                'slug' => 'fourteen-international-cadets-join-semester-exchange',
                'excerpt' => 'Exchange cadets from five maritime academies will study navigation, port operations, and safety leadership this semester.',
                'body' => "Fourteen cadets from five partner maritime academies have joined Krakoa Maritime University for the spring semester exchange programme.\n\nDuring their stay they will take joint navigation and safety courses, sail on training voyages, and complete a collaborative port logistics project with local students.",
                'image_path' => 'images/samples/hero-vessel.svg',
                'days_ago' => 62,
                'published_time' => '09:00',
            ],
            [
                'type' => PostType::News,
                'title' => 'Naval Architecture Students Launch Solar Ferry Prototype',
                'slug' => 'naval-architecture-students-launch-solar-ferry-prototype',
                'excerpt' => 'The 12-metre catamaran prototype completed its first harbour trials with zero-emission propulsion.',
                'body' => "Final-year Naval Architecture students launched a 12-metre solar ferry prototype during harbour trials at the campus pier.\n\nThe catamaran uses a lightweight composite hull, rooftop photovoltaic arrays, and a battery-electric drivetrain designed for short urban crossings.",
                'image_path' => 'images/samples/hero-engine.svg',
                'days_ago' => 79,
                'published_time' => '15:30',
            ],
            [
                'type' => PostType::News,
                'title' => 'Alumni Mentors Launch Offshore Career Network',
                'slug' => 'alumni-mentors-launch-offshore-career-network',
                'excerpt' => 'Graduates working on LNG carriers, tugs, and survey vessels will offer one-to-one mentoring to final-year cadets.',
                'body' => "A group of alumni has launched an offshore career network connecting final-year cadets with graduates working across the maritime industry.\n\nMentors will support CV reviews, interview preparation, and sea-service planning, with monthly sessions hosted at the Maritime Library.",
                'image_path' => 'images/samples/news-logistics.svg',
                'days_ago' => 95,
                'published_time' => '10:00',
            ],
            [
                'type' => PostType::News,
                'title' => 'Campus Pier Completes Shore-Power Upgrade',
                'slug' => 'campus-pier-completes-shore-power-upgrade',
                'excerpt' => 'Training vessels can now shut down auxiliary engines while berthed, cutting fuel use and emissions during cadet turnover.',
                'body' => "The campus training pier now supplies certified shore power to KM Phoenix, KM Storm, and KM Cyclops during berthing and cadet turnover.\n\nThe upgrade includes new isolation transformers, metered connection points, and a safety interlock system that will also serve as a practical training aid for electrical cadets.",
                'image_path' => 'images/samples/hero-vessel.svg',
                'days_ago' => 112,
                'published_time' => '08:30',
            ],
            [
                'type' => PostType::News,
                'title' => 'University Hosts IMO Model Course Review Workshop',
                'slug' => 'university-hosts-imo-model-course-review-workshop',
                'excerpt' => 'Maritime educators and regulators reviewed updated simulator exercises for radar navigation and bridge resource management.',
                'body' => "Krakoa Maritime University hosted a three-day workshop to review IMO model course exercises for radar navigation and bridge resource management.\n\nParticipants tested updated scenario scripts in the full-mission bridge simulator and discussed assessment methods for distance and blended learning programmes.",
                'image_path' => 'images/samples/news-logistics.svg',
                'days_ago' => 131,
                'published_time' => '13:30',
            ],
            [
                'type' => PostType::News,
                'title' => 'Maritime Library Digitizes Four Thousand Historical Charts',
                'slug' => 'maritime-library-digitizes-four-thousand-historical-charts',
                'excerpt' => 'The digital archive makes rare Indonesian archipelago charts available to students and visiting researchers.',
                'body' => "The Maritime Library has completed a two-year project to digitize more than four thousand historical nautical charts and pilot books covering the Indonesian archipelago.\n\nThe collection is now searchable by region, year, and survey authority, with high-resolution scans accessible through the campus network for teaching and research.",
                'image_path' => 'images/samples/hero-bridge.svg',
                'days_ago' => 149,
                'published_time' => '09:45',
            ],
            [
                'type' => PostType::News,
                'title' => 'Cadets Return from 118-Day Sea Project Across Eastern Indonesia',
                'slug' => 'cadets-return-from-118-day-sea-project',
                'excerpt' => 'Sixty-eight cadets completed their sea project aboard KM Phoenix, KM Storm, and KM Cyclops before returning to campus.',
                'body' => "Sixty-eight cadets returned to campus after completing a 118-day sea project across eastern Indonesia aboard the university training fleet.\n\nThey completed watchkeeping rotations, port documentation exercises, and engine-room maintenance logs, which will now be reviewed as part of their officer certification requirements.",
                'image_path' => 'images/samples/hero-vessel.svg',
                'days_ago' => 165,
                'published_time' => '16:00',
            ],
            [
                'type' => PostType::Announcement,
                'title' => 'Spring 2027 Semester Re-Enrollment Now Open',
                'slug' => 'spring-2027-semester-re-enrollment-now-open',
                'excerpt' => 'Active cadets must confirm their course registrations and dormitory allocations through the academic portal by January 9.',
                'body' => 'Active cadets can now confirm Spring 2027 course registrations, sea-project placements, and dormitory allocations through the academic portal. The re-enrollment window closes on January 9, 2027, at 17:00 local time.',
                'image_path' => 'images/samples/news-logistics.svg',
                'days_ago' => 2,
                'published_time' => '08:00',
            ],
            [
                'type' => PostType::Announcement,
                'title' => 'STCW Medical Certificate Renewal Clinic Dates',
                'slug' => 'stcw-medical-certificate-renewal-clinic-dates',
                'excerpt' => 'The campus health clinic will run renewal examinations for seafarers and cadets during the first two weeks of January.',
                'body' => 'The Campus Health Clinic will hold STCW medical certificate renewal examinations from January 4 to January 15, 2027. Bring your seafarer book, previous medical certificate, and valid identification to the appointment.',
                'image_path' => 'images/samples/hero-survival.svg',
                'days_ago' => 17,
                'published_time' => '09:30',
            ],
            [
                'type' => PostType::Announcement,
                'title' => 'Library Extends Opening Hours for Final Examinations',
                'slug' => 'library-extends-opening-hours-for-final-examinations',
                'excerpt' => 'The Maritime Library will stay open until 22:00 on weekdays through the end of the examination period.',
                'body' => 'The Maritime Library will extend weekday opening hours until 22:00 from January 5 through January 23, 2027. Group study rooms on the third floor can be reserved through the library information desk.',
                'image_path' => 'images/samples/hero-bridge.svg',
                'days_ago' => 38,
                'published_time' => '11:00',
            ],
            [
                'type' => PostType::Announcement,
                'title' => 'Training Vessel Boarding Passes Available for January Voyages',
                'slug' => 'training-vessel-boarding-passes-available-for-january-voyages',
                'excerpt' => 'Cadets assigned to January voyages may collect boarding passes and medical clearance forms from the Fleet Office.',
                'body' => 'Cadets assigned to January training voyages may collect boarding passes and medical clearance forms from the Fleet Office until January 8, 2027. All cadets must attend the mandatory safety briefing before boarding.',
                'image_path' => 'images/samples/hero-vessel.svg',
                'days_ago' => 58,
                'published_time' => '10:15',
            ],
            [
                'type' => PostType::Announcement,
                'title' => 'Call for Papers: Regional Maritime Safety Forum 2027',
                'slug' => 'call-for-papers-regional-maritime-safety-forum-2027',
                'excerpt' => 'Academics and practitioners are invited to submit abstracts on navigation safety, port resilience, and maritime decarbonization.',
                'body' => 'The Regional Maritime Safety Forum 2027 invites abstracts on navigation safety, port resilience, search and rescue, and maritime decarbonization. Submissions are due by February 15, 2027, through the forum website.',
                'image_path' => 'images/samples/news-logistics.svg',
                'days_ago' => 86,
                'published_time' => '14:30',
            ],
            [
                'type' => PostType::Announcement,
                'title' => 'Seafarer Family Scholarship Applications Open',
                'slug' => 'seafarer-family-scholarship-applications-open',
                'excerpt' => 'The foundation offers tuition support for children of active seafarers enrolled in undergraduate maritime programmes.',
                'body' => 'Applications for the Seafarer Family Scholarship are open to dependants of active seafarers enrolled in undergraduate maritime programmes. Complete application packages must reach the Student Affairs Office by January 30, 2027.',
                'image_path' => 'images/samples/rector.svg',
                'days_ago' => 122,
                'published_time' => '09:00',
            ],
        ];

        foreach ($posts as $post) {
            $publishedAt = now()
                ->subDays($post['days_ago'])
                ->setTimeFromTimeString($post['published_time']);

            unset($post['days_ago'], $post['published_time']);

            $post['published_at'] = $publishedAt;

            $author->posts()->firstOrCreate(
                ['slug' => $post['slug']],
                $post,
            );
        }
    }

    private function seedStudyPrograms(): void
    {
        $programs = [
            [
                'name' => 'Marine Electrical & Automation Technology',
                'slug' => 'marine-electrical-automation-technology',
                'degree' => 'B.Eng.',
                'description' => 'Integrates power electronics, marine automation, and control systems with simulator practice in the hybrid propulsion testbed.',
                'image_path' => 'images/samples/hero-engine.svg',
            ],
            [
                'name' => 'Maritime Law & Shipping Policy',
                'slug' => 'maritime-law-shipping-policy',
                'degree' => 'LL.B.',
                'description' => 'Examines international maritime conventions, carriage of goods, marine insurance, and port governance for shipping and public policy careers.',
                'image_path' => 'images/samples/news-logistics.svg',
            ],
            [
                'name' => 'Hydrographic Surveying & Geospatial Science',
                'slug' => 'hydrographic-surveying-geospatial-science',
                'degree' => 'B.Sc.',
                'description' => 'Trains students in multibeam sonar, tidal datums, GNSS positioning, and geospatial mapping for safe navigation and coastal planning.',
                'image_path' => 'images/samples/hero-bridge.svg',
            ],
            [
                'name' => 'Offshore & Subsea Engineering',
                'slug' => 'offshore-subsea-engineering',
                'degree' => 'B.Eng.',
                'description' => 'Covers fixed and floating offshore structures, subsea pipelines, riser mechanics, and inspection planning for harsh marine environments.',
                'image_path' => 'images/samples/hero-vessel.svg',
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::query()->firstOrCreate(
                ['slug' => $program['slug']],
                $program,
            );
        }
    }

    private function seedFacilities(): void
    {
        $facilities = [
            [
                'name' => 'Hybrid Propulsion Test Cell',
                'description' => 'Instrumented diesel-electric and battery testbed for studying load sharing, energy storage, and emission reduction in coastal vessels.',
                'image_path' => 'images/samples/hero-engine.svg',
            ],
            [
                'name' => 'GMDSS Radio & Communications Suite',
                'description' => 'Dedicated radio room with VHF, MF/HF, Inmarsat, and NAVTEX consoles for distress traffic and global maritime communications drills.',
                'image_path' => 'images/samples/hero-bridge.svg',
            ],
            [
                'name' => 'Cargo Handling & Lashing Workshop',
                'description' => 'Full-scale container lashing frames, crane rigging stations, and hatch-cover models for safe cargo operations training.',
                'image_path' => 'images/samples/news-logistics.svg',
            ],
            [
                'name' => 'Training Pier & Shore Power Terminal',
                'description' => 'Berthing facility for the university fleet with metered shore-power connections, bunkering points, and a covered pre-sailing briefing area.',
                'image_path' => 'images/samples/hero-vessel.svg',
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::query()->firstOrCreate(
                ['name' => $facility['name']],
                $facility,
            );
        }
    }

    private function seedTestimonials(): void
    {
        $testimonials = [
            [
                'name' => 'Nadia Kusuma',
                'role' => "Marine Electrical & Automation '22 • Automation Engineer",
                'quote' => 'The hybrid propulsion testbed let me trace real control logic before joining a fleet. I walked onto my first vessel already familiar with the alarm systems.',
                'photo_path' => 'images/samples/avatar-sari.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Rizky Hidayat',
                'role' => "Hydrographic Surveying '20 • Port Hydrographer",
                'quote' => 'Our field weeks combined multibeam surveys with tide modelling, so I understood how chart data is actually used for safe berthing decisions.',
                'photo_path' => 'images/samples/avatar-dimas.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Capt. Maya Lestari',
                'role' => "Maritime Law & Policy '18 • Harbour Master",
                'quote' => 'The programme connected legal frameworks with daily port operations. The case studies still guide how I resolve traffic and compliance issues today.',
                'photo_path' => 'images/samples/avatar-sari.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Arif Wibowo',
                'role' => "Offshore & Subsea Engineering '21 • Subsea Project Engineer",
                'quote' => 'Riser mechanics and inspection planning were taught with real project drawings. That practical focus helped me contribute during my first offshore rotation.',
                'photo_path' => 'images/samples/avatar-bagus.svg',
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::query()->firstOrCreate(
                ['name' => $testimonial['name']],
                $testimonial,
            );
        }
    }

    /**
     * @return Collection<string, MaritimeCourse>
     */
    private function seedCourses(): Collection
    {
        $courses = [
            [
                'name' => 'Crowd Management & Passenger Safety',
                'slug' => 'crowd-management-passenger-safety',
                'category' => 'Safety & Survival',
                'description' => 'Practical training for crew serving on passenger ferries and cruise vessels, covering crowd control, mustering, and communication during emergencies.',
                'duration_days' => 3,
                'requirements' => 'Open to active seafarers and final-year cadets holding Basic Safety Training.',
                'certificate' => 'STCW A-V/2',
                'image_path' => 'images/samples/hero-survival.svg',
                'is_published' => true,
            ],
            [
                'name' => 'Ship Security Officer (SSO)',
                'slug' => 'ship-security-officer-sso',
                'category' => 'Maritime Security',
                'description' => 'Prepares officers to implement ship security plans, conduct risk assessments, and coordinate with port facility security officers.',
                'duration_days' => 5,
                'requirements' => 'Deck or engineering officers with at least twelve months of sea service.',
                'certificate' => 'STCW A-VI/5',
                'image_path' => 'images/samples/hero-bridge.svg',
                'is_published' => true,
            ],
            [
                'name' => 'GMDSS Radio Operations',
                'slug' => 'gmdss-radio-operations',
                'category' => 'Navigation',
                'description' => 'Hands-on radio watchkeeping and distress communication training using VHF, MF/HF, Inmarsat, and NAVTEX equipment.',
                'duration_days' => 6,
                'requirements' => 'Cadets and deck officers preparing for Global Maritime Distress and Safety System duties.',
                'certificate' => 'STCW A-IV/2',
                'image_path' => 'images/samples/hero-bridge.svg',
                'is_published' => true,
            ],
            [
                'name' => 'Marine Electrical & Automation Systems',
                'slug' => 'marine-electrical-automation',
                'category' => 'Engineering',
                'description' => 'Covers marine power distribution, automated monitoring, PLC troubleshooting, and safe isolation procedures on modern vessels.',
                'duration_days' => 4,
                'requirements' => 'Marine engineering cadets and electrical officers with basic electrical knowledge.',
                'certificate' => 'STCW A-III/6',
                'image_path' => 'images/samples/hero-engine.svg',
                'is_published' => true,
            ],
            [
                'name' => 'LNG Bunkering & Fuel Safety',
                'slug' => 'lng-bunkering-safety',
                'category' => 'Engineering',
                'description' => 'Introduces liquefied natural gas fuel properties, bunkering procedures, gas detection, and emergency shutdown protocols.',
                'duration_days' => 3,
                'requirements' => 'Officers and terminal staff involved in LNG fuel operations; valid safety training certificate required.',
                'certificate' => 'IMO Model Course 1.37',
                'image_path' => 'images/samples/hero-engine.svg',
                'is_published' => true,
            ],
            [
                'name' => 'Container Terminal Operations',
                'slug' => 'container-terminal-operations',
                'category' => 'Maritime Logistics',
                'description' => 'Simulator-supported course on yard planning, ship-to-shore scheduling, container lashing, and terminal safety zones.',
                'duration_days' => 4,
                'requirements' => 'Port logistics students and terminal operations staff.',
                'certificate' => 'Krakoa Maritime Certificate',
                'image_path' => 'images/samples/news-logistics.svg',
                'is_published' => true,
            ],
            [
                'name' => 'Shipboard Catering & Food Hygiene',
                'slug' => 'shipboard-catering-food-safety',
                'category' => 'Hospitality',
                'description' => 'Food safety management for galley crews, including cold-chain control, HACCP documentation, and allergy-aware menu planning.',
                'duration_days' => 2,
                'requirements' => 'Galley ratings, catering staff, and cadets assigned to hospitality duties.',
                'certificate' => 'STCW A-V/1-1',
                'image_path' => 'images/samples/hero-vessel.svg',
                'is_published' => true,
            ],
            [
                'name' => 'Dynamic Positioning Induction',
                'slug' => 'dynamic-positioning-induction',
                'category' => 'Offshore Operations',
                'description' => 'Foundation course on DP system architecture, position reference sensors, watchkeeping, and incident reporting for offshore support vessels.',
                'duration_days' => 4,
                'requirements' => 'Deck and engineering officers with offshore or AHTS experience.',
                'certificate' => 'IMCA Introductory',
                'image_path' => 'images/samples/hero-bridge.svg',
                'is_published' => false,
            ],
        ];

        $seeded = collect();

        foreach ($courses as $course) {
            $seeded->put(
                $course['slug'],
                MaritimeCourse::query()->firstOrCreate(
                    ['slug' => $course['slug']],
                    $course,
                ),
            );
        }

        return $seeded;
    }

    /**
     * @param  Collection<string, MaritimeCourse>  $courses
     */
    private function seedSchedules(Collection $courses): void
    {
        $schedules = [
            [
                'course_slug' => 'crowd-management-passenger-safety',
                'ship_name' => 'KM Phoenix',
                'departure_port' => 'Jakarta',
                'route' => 'Jakarta — Belawan',
                'departs_offset' => -128,
                'departs_time' => '08:00',
                'returns_offset' => -120,
                'returns_time' => '18:00',
                'quota' => 120,
                'status' => ShipScheduleStatus::Completed,
            ],
            [
                'course_slug' => 'gmdss-radio-operations',
                'ship_name' => 'KM Phoenix',
                'departure_port' => 'Belawan',
                'route' => 'Belawan — Batam',
                'departs_offset' => -96,
                'departs_time' => '07:00',
                'returns_offset' => -88,
                'returns_time' => '17:00',
                'quota' => 90,
                'status' => ShipScheduleStatus::Completed,
            ],
            [
                'course_slug' => 'ship-security-officer-sso',
                'ship_name' => 'KM Phoenix',
                'departure_port' => 'Jakarta',
                'route' => 'Jakarta — Pontianak',
                'departs_offset' => 0,
                'departs_time' => '00:00',
                'returns_offset' => 6,
                'returns_time' => '18:00',
                'quota' => 110,
                'status' => ShipScheduleStatus::Sailing,
            ],
            [
                'course_slug' => 'marine-electrical-automation',
                'ship_name' => 'KM Phoenix',
                'departure_port' => 'Surabaya',
                'route' => 'Surabaya — Bali',
                'departs_offset' => 5,
                'departs_time' => '08:00',
                'returns_offset' => 13,
                'returns_time' => '18:00',
                'quota' => 80,
                'status' => ShipScheduleStatus::Scheduled,
            ],
            [
                'course_slug' => 'lng-bunkering-safety',
                'ship_name' => 'KM Phoenix',
                'departure_port' => 'Makassar',
                'route' => 'Makassar — Kendari',
                'departs_offset' => 18,
                'departs_time' => '07:30',
                'returns_offset' => 25,
                'returns_time' => '17:30',
                'quota' => 75,
                'status' => ShipScheduleStatus::Scheduled,
            ],
            [
                'course_slug' => 'shipboard-catering-food-safety',
                'ship_name' => 'KM Storm',
                'departure_port' => 'Surabaya',
                'route' => 'Surabaya — Banjarmasin',
                'departs_offset' => -58,
                'departs_time' => '08:00',
                'returns_offset' => -51,
                'returns_time' => '17:00',
                'quota' => 95,
                'status' => ShipScheduleStatus::Cancelled,
            ],
            [
                'course_slug' => 'container-terminal-operations',
                'ship_name' => 'KM Storm',
                'departure_port' => 'Jakarta',
                'route' => 'Jakarta — Palembang',
                'departs_offset' => -72,
                'departs_time' => '08:00',
                'returns_offset' => -64,
                'returns_time' => '18:00',
                'quota' => 100,
                'status' => ShipScheduleStatus::Completed,
            ],
            [
                'course_slug' => 'gmdss-radio-operations',
                'ship_name' => 'KM Storm',
                'departure_port' => 'Palembang',
                'route' => 'Palembang — Jambi',
                'departs_offset' => 9,
                'departs_time' => '08:00',
                'returns_offset' => 16,
                'returns_time' => '17:00',
                'quota' => 85,
                'status' => ShipScheduleStatus::Scheduled,
            ],
            [
                'course_slug' => 'crowd-management-passenger-safety',
                'ship_name' => 'KM Storm',
                'departure_port' => 'Batam',
                'route' => 'Batam — Tanjung Pinang',
                'departs_offset' => 24,
                'departs_time' => '09:00',
                'returns_offset' => 30,
                'returns_time' => '16:00',
                'quota' => 90,
                'status' => ShipScheduleStatus::Scheduled,
            ],
            [
                'course_slug' => 'ship-security-officer-sso',
                'ship_name' => 'KM Storm',
                'departure_port' => 'Makassar',
                'route' => 'Makassar — Manado',
                'departs_offset' => 35,
                'departs_time' => '08:00',
                'returns_offset' => 43,
                'returns_time' => '18:00',
                'quota' => 95,
                'status' => ShipScheduleStatus::Scheduled,
            ],
            [
                'course_slug' => 'marine-electrical-automation',
                'ship_name' => 'KM Cyclops',
                'departure_port' => 'Semarang',
                'route' => 'Semarang — Kumai',
                'departs_offset' => -44,
                'departs_time' => '07:30',
                'returns_offset' => -37,
                'returns_time' => '18:30',
                'quota' => 70,
                'status' => ShipScheduleStatus::Completed,
            ],
            [
                'course_slug' => 'dynamic-positioning-induction',
                'ship_name' => 'KM Cyclops',
                'departure_port' => 'Jakarta',
                'route' => 'Jakarta — Cirebon',
                'departs_offset' => -11,
                'departs_time' => '08:00',
                'returns_offset' => -4,
                'returns_time' => '18:00',
                'quota' => 60,
                'status' => ShipScheduleStatus::Cancelled,
            ],
            [
                'course_slug' => 'lng-bunkering-safety',
                'ship_name' => 'KM Cyclops',
                'departure_port' => 'Surabaya',
                'route' => 'Surabaya — Kupang',
                'departs_offset' => 12,
                'departs_time' => '08:00',
                'returns_offset' => 21,
                'returns_time' => '18:00',
                'quota' => 70,
                'status' => ShipScheduleStatus::Scheduled,
            ],
            [
                'course_slug' => 'gmdss-radio-operations',
                'ship_name' => 'KM Cyclops',
                'departure_port' => 'Bitung',
                'route' => 'Bitung — Ambon',
                'departs_offset' => 29,
                'departs_time' => '08:00',
                'returns_offset' => 37,
                'returns_time' => '18:00',
                'quota' => 65,
                'status' => ShipScheduleStatus::Scheduled,
            ],
            [
                'course_slug' => 'container-terminal-operations',
                'ship_name' => 'KM Cyclops',
                'departure_port' => 'Sorong',
                'route' => 'Sorong — Jayapura',
                'departs_offset' => 41,
                'departs_time' => '08:00',
                'returns_offset' => 50,
                'returns_time' => '18:00',
                'quota' => 60,
                'status' => ShipScheduleStatus::Scheduled,
            ],
        ];

        foreach ($schedules as $schedule) {
            $course = $courses->get($schedule['course_slug']);

            $course->shipSchedules()->firstOrCreate(
                [
                    'ship_name' => $schedule['ship_name'],
                    'route' => $schedule['route'],
                ],
                [
                    'departure_port' => $schedule['departure_port'],
                    'departs_at' => now()
                        ->addDays($schedule['departs_offset'])
                        ->setTimeFromTimeString($schedule['departs_time']),
                    'returns_at' => now()
                        ->addDays($schedule['returns_offset'])
                        ->setTimeFromTimeString($schedule['returns_time']),
                    'quota' => $schedule['quota'],
                    'status' => $schedule['status'],
                ],
            );
        }
    }
}
