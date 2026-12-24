<?php

namespace Tests\Feature;

use App\Enums\ShipScheduleStatus;
use App\Models\MaritimeCourse;
use App\Models\ShipSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminMaritimeModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_gets_forbidden_on_maritime_courses_and_ship_schedules(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.maritime-courses.index'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->get(route('admin.maritime-courses.create'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->post(route('admin.maritime-courses.store'), [])
            ->assertForbidden();

        $this->actingAs($editor)
            ->get(route('admin.ship-schedules.index'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->post(route('admin.ship-schedules.store'), [])
            ->assertForbidden();
    }

    public function test_admin_can_create_a_maritime_course(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.maritime-courses.create'))
            ->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.maritime-courses.store'), [
                'name' => 'Radar Navigation',
                'category' => 'Navigation',
                'description' => 'Practical radar navigation and collision avoidance training.',
                'duration_days' => 4,
                'requirements' => 'Open to deck officers and final-year cadets.',
                'certificate' => 'IMO Model Course 1.27',
                'image' => UploadedFile::fake()->image('course.jpg', 800, 600),
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.maritime-courses.index'));

        $course = MaritimeCourse::query()->where('name', 'Radar Navigation')->firstOrFail();

        $this->assertSame('radar-navigation', $course->slug);
        $this->assertSame(4, $course->duration_days);
        $this->assertTrue($course->is_published);
        $this->assertNotNull($course->image_path);
        Storage::disk($disk)->assertExists($course->image_path);

        $this->actingAs($admin)
            ->get(route('admin.maritime-courses.index'))
            ->assertOk()
            ->assertSee('Radar Navigation');

        $this->actingAs($admin)
            ->get(route('admin.maritime-courses.edit', $course))
            ->assertOk();
    }

    public function test_deleting_a_course_keeps_schedules_and_clears_relation(): void
    {
        $admin = User::factory()->admin()->create();
        $course = MaritimeCourse::factory()->create();
        $schedule = ShipSchedule::factory()->create([
            'maritime_course_id' => $course->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.maritime-courses.destroy', $course))
            ->assertRedirect(route('admin.maritime-courses.index'));

        $this->assertDatabaseMissing('maritime_courses', ['id' => $course->id]);
        $this->assertDatabaseHas('ship_schedules', [
            'id' => $schedule->id,
            'maritime_course_id' => null,
        ]);
    }

    public function test_admin_can_create_update_and_delete_a_ship_schedule(): void
    {
        $admin = User::factory()->admin()->create();
        $course = MaritimeCourse::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.ship-schedules.create'))
            ->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.ship-schedules.store'), [
                'maritime_course_id' => $course->id,
                'ship_name' => 'KM Sucky Nusantara',
                'departure_port' => 'Jakarta',
                'route' => 'Jakarta - Surabaya',
                'departs_at' => '2027-03-01 08:00:00',
                'returns_at' => '2027-03-05 18:00:00',
                'quota' => 120,
                'status' => ShipScheduleStatus::Scheduled->value,
            ])
            ->assertRedirect(route('admin.ship-schedules.index'));

        $schedule = ShipSchedule::query()->where('ship_name', 'KM Sucky Nusantara')->firstOrFail();

        $this->assertSame($course->id, $schedule->maritime_course_id);
        $this->assertSame(120, $schedule->quota);
        $this->assertSame(ShipScheduleStatus::Scheduled, $schedule->status);

        $this->actingAs($admin)
            ->get(route('admin.ship-schedules.index'))
            ->assertOk()
            ->assertSee('KM Sucky Nusantara');

        $this->actingAs($admin)
            ->get(route('admin.ship-schedules.edit', $schedule))
            ->assertOk();

        $this->actingAs($admin)
            ->put(route('admin.ship-schedules.update', $schedule), [
                'maritime_course_id' => null,
                'ship_name' => 'KM Samudra Pratama',
                'departure_port' => 'Surabaya',
                'route' => 'Surabaya - Makassar',
                'departs_at' => '2027-03-02 08:00:00',
                'returns_at' => '2027-03-08 18:00:00',
                'quota' => 90,
                'status' => ShipScheduleStatus::Sailing->value,
            ])
            ->assertRedirect(route('admin.ship-schedules.index'));

        $schedule->refresh();

        $this->assertSame('KM Samudra Pratama', $schedule->ship_name);
        $this->assertNull($schedule->maritime_course_id);
        $this->assertSame(90, $schedule->quota);
        $this->assertSame(ShipScheduleStatus::Sailing, $schedule->status);

        $this->actingAs($admin)
            ->delete(route('admin.ship-schedules.destroy', $schedule))
            ->assertRedirect(route('admin.ship-schedules.index'));

        $this->assertDatabaseMissing('ship_schedules', ['id' => $schedule->id]);
    }

    public function test_returns_at_before_departs_at_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.ship-schedules.store'), [
                'maritime_course_id' => null,
                'ship_name' => 'KM Bahari Mandiri',
                'departure_port' => 'Jakarta',
                'route' => 'Jakarta - Batam',
                'departs_at' => '2027-03-10 08:00:00',
                'returns_at' => '2027-03-09 18:00:00',
                'quota' => 80,
                'status' => ShipScheduleStatus::Scheduled->value,
            ])
            ->assertSessionHasErrors('returns_at');

        $this->assertDatabaseCount('ship_schedules', 0);
    }

    public function test_duration_days_and_quota_must_be_at_least_one(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.maritime-courses.store'), [
                'name' => 'Invalid Duration Course',
                'category' => 'Navigation',
                'description' => 'Course with invalid duration.',
                'duration_days' => 0,
                'is_published' => '0',
            ])
            ->assertSessionHasErrors('duration_days');

        $this->actingAs($admin)
            ->post(route('admin.ship-schedules.store'), [
                'maritime_course_id' => null,
                'ship_name' => 'KM Bahari Mandiri',
                'departure_port' => 'Jakarta',
                'route' => 'Jakarta - Batam',
                'departs_at' => '2027-03-10 08:00:00',
                'returns_at' => '2027-03-12 18:00:00',
                'quota' => 0,
                'status' => ShipScheduleStatus::Scheduled->value,
            ])
            ->assertSessionHasErrors('quota');

        $this->assertDatabaseCount('maritime_courses', 0);
        $this->assertDatabaseCount('ship_schedules', 0);
    }
}
