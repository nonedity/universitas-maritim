<?php

namespace Tests\Feature;

use App\Enums\PostType;
use App\Enums\ShipScheduleStatus;
use App\Enums\UserRole;
use App\Models\Facility;
use App\Models\MaritimeCourse;
use App\Models\Post;
use App\Models\ShipSchedule;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\DemoContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoContentSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_content_seeder_is_idempotent(): void
    {
        User::factory()->admin()->create();

        $this->seed(DemoContentSeeder::class);

        $firstCounts = $this->demoCounts();

        $this->seed(DemoContentSeeder::class);

        $this->assertSame($firstCounts, $this->demoCounts());
        $this->assertSame(12, $firstCounts['news']);
        $this->assertSame(6, $firstCounts['announcements']);
        $this->assertSame(8, $firstCounts['courses']);
        $this->assertSame(1, $firstCounts['unpublished_courses']);
        $this->assertSame(15, $firstCounts['schedules']);
        $this->assertSame(4, $firstCounts['study_programs']);
        $this->assertSame(4, $firstCounts['facilities']);
        $this->assertSame(4, $firstCounts['testimonials']);
    }

    public function test_demo_content_seeder_creates_valid_maritime_content(): void
    {
        $admin = User::factory()->admin()->create();
        $existingProgram = StudyProgram::query()->create([
            'name' => 'Existing Program',
            'slug' => 'marine-electrical-automation-technology',
            'degree' => 'B.Sc.',
            'description' => 'Existing description must not be overwritten.',
            'image_path' => 'images/samples/hero-vessel.svg',
        ]);

        $this->seed(DemoContentSeeder::class);

        $this->assertSame('Existing description must not be overwritten.', $existingProgram->fresh()->description);

        $posts = Post::query()->get();
        $this->assertCount(18, $posts);
        $this->assertTrue($posts->every(fn (Post $post): bool => $post->user_id === $admin->id));
        $this->assertTrue(
            $posts->every(fn (Post $post): bool => $post->published_at->betweenIncluded(now()->subMonths(6), now())),
        );

        $courses = MaritimeCourse::query()->get();
        $this->assertCount(8, $courses);
        $this->assertSame(1, $courses->where('is_published', false)->count());
        $this->assertGreaterThan(1, $courses->pluck('category')->unique()->count());

        $schedules = ShipSchedule::query()->with('maritimeCourse')->get();
        $this->assertCount(15, $schedules);
        $this->assertTrue($schedules->every(fn (ShipSchedule $schedule): bool => $schedule->returns_at->greaterThanOrEqualTo($schedule->departs_at)));
        $this->assertTrue($schedules->every(fn (ShipSchedule $schedule): bool => $schedule->maritimeCourse !== null));
        $this->assertTrue($schedules->every(fn (ShipSchedule $schedule): bool => in_array($schedule->ship_name, ['KM Phoenix', 'KM Storm', 'KM Cyclops'], true)));

        $this->assertSame(1, $schedules->where('status', ShipScheduleStatus::Sailing)->count());
        $this->assertSame(8, $schedules->where('status', ShipScheduleStatus::Scheduled)->count());
        $this->assertSame(4, $schedules->where('status', ShipScheduleStatus::Completed)->count());
        $this->assertSame(2, $schedules->where('status', ShipScheduleStatus::Cancelled)->count());

        foreach ($schedules as $schedule) {
            if ($schedule->status === ShipScheduleStatus::Sailing) {
                $this->assertTrue($schedule->departs_at->isToday());
                $this->assertTrue($schedule->departs_at->lessThanOrEqualTo(now()));
                $this->assertTrue($schedule->returns_at->greaterThan(now()));
            }

            if (in_array($schedule->status, [ShipScheduleStatus::Completed, ShipScheduleStatus::Cancelled], true)) {
                $this->assertTrue($schedule->returns_at->lessThan(now()));
            }

            if ($schedule->status === ShipScheduleStatus::Scheduled) {
                $this->assertTrue($schedule->departs_at->greaterThan(now()));
            }
        }

        $imagePaths = $posts->pluck('image_path')
            ->merge($courses->pluck('image_path'))
            ->merge(StudyProgram::query()->pluck('image_path'))
            ->merge(Facility::query()->pluck('image_path'))
            ->merge(Testimonial::query()->pluck('photo_path'))
            ->unique();

        foreach ($imagePaths as $path) {
            $this->assertStringStartsWith('images/', $path);
            $this->assertFileExists(public_path($path));
        }
    }

    /**
     * @return array<string, int>
     */
    private function demoCounts(): array
    {
        return [
            'news' => Post::query()->ofType(PostType::News)->count(),
            'announcements' => Post::query()->ofType(PostType::Announcement)->count(),
            'courses' => MaritimeCourse::query()->count(),
            'unpublished_courses' => MaritimeCourse::query()->where('is_published', false)->count(),
            'schedules' => ShipSchedule::query()->count(),
            'study_programs' => StudyProgram::query()->count(),
            'facilities' => Facility::query()->count(),
            'testimonials' => Testimonial::query()->count(),
            'users' => User::query()->where('role', UserRole::Admin)->count(),
        ];
    }
}
