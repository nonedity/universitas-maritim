<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_gets_forbidden_on_admin_content_modules(): void
    {
        $editor = User::factory()->editor()->create();
        $page = Page::factory()->create(['key' => 'welcome']);

        $routes = [
            route('admin.hero-slides.index'),
            route('admin.hero-slides.create'),
            route('admin.study-programs.index'),
            route('admin.study-programs.create'),
            route('admin.facilities.index'),
            route('admin.facilities.create'),
            route('admin.testimonials.index'),
            route('admin.testimonials.create'),
            route('admin.site-links.index'),
            route('admin.site-links.create'),
            route('admin.pages.index'),
            route('admin.pages.edit', $page),
        ];

        foreach ($routes as $url) {
            $this->actingAs($editor)->get($url)->assertForbidden();
        }

        $this->actingAs($editor)
            ->post(route('admin.hero-slides.store'), [])
            ->assertForbidden();

        $this->actingAs($editor)
            ->put(route('admin.pages.update', $page), [])
            ->assertForbidden();
    }

    public function test_admin_can_manage_hero_slides_with_images(): void
    {
        $this->fakeDisk();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.hero-slides.create'))->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.hero-slides.store'), [
                'title' => 'New Fleet Milestone',
                'subtitle' => 'Training vessel expansion programme.',
                'link_url' => '/trainings',
                'sort_order' => 1,
                'is_active' => '1',
                'image' => UploadedFile::fake()->image('hero.jpg', 1200, 600),
            ])
            ->assertRedirect(route('admin.hero-slides.index'));

        $slide = HeroSlide::query()->where('title', 'New Fleet Milestone')->firstOrFail();
        $oldImagePath = $slide->image_path;

        $this->assertTrue($slide->is_active);
        $this->assertNotNull($oldImagePath);
        Storage::disk('public')->assertExists($oldImagePath);
        $this->assertSame(Storage::url($oldImagePath), $slide->image_url);

        $this->actingAs($admin)
            ->get(route('admin.hero-slides.index'))
            ->assertOk()
            ->assertSee('New Fleet Milestone');

        $this->actingAs($admin)
            ->get(route('admin.hero-slides.edit', $slide))
            ->assertOk()
            ->assertSee($slide->image_url, false);

        $this->actingAs($admin)
            ->put(route('admin.hero-slides.update', $slide), [
                'title' => 'Updated Fleet Milestone',
                'subtitle' => 'Updated subtitle.',
                'link_url' => '/profile',
                'sort_order' => 2,
                'is_active' => '0',
                'image' => UploadedFile::fake()->image('hero-new.png', 1200, 600),
            ])
            ->assertRedirect(route('admin.hero-slides.index'));

        $slide->refresh();
        $newImagePath = $slide->image_path;

        $this->assertSame('Updated Fleet Milestone', $slide->title);
        $this->assertFalse($slide->is_active);
        $this->assertNotSame($oldImagePath, $newImagePath);
        Storage::disk('public')->assertMissing($oldImagePath);
        Storage::disk('public')->assertExists($newImagePath);

        $this->actingAs($admin)
            ->delete(route('admin.hero-slides.destroy', $slide))
            ->assertRedirect(route('admin.hero-slides.index'));

        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);
        Storage::disk('public')->assertMissing($newImagePath);
    }

    public function test_admin_can_manage_study_programs_with_unique_slugs(): void
    {
        $this->fakeDisk();
        $admin = User::factory()->admin()->create();

        foreach ([1, 2] as $iteration) {
            $this->actingAs($admin)
                ->post(route('admin.study-programs.store'), [
                    'name' => 'Nautical Science',
                    'degree' => 'B.Sc.',
                    'description' => 'Program description '.$iteration,
                    'image' => UploadedFile::fake()->image('program-'.$iteration.'.jpg', 800, 600),
                ])
                ->assertRedirect(route('admin.study-programs.index'));
        }

        $programs = StudyProgram::query()->orderBy('id')->get();

        $this->assertSame(['nautical-science', 'nautical-science-2'], $programs->pluck('slug')->all());
        $this->assertNotNull($programs->first()->image_path);
        Storage::disk('public')->assertExists($programs->first()->image_path);

        $program = $programs->first();

        $this->actingAs($admin)
            ->get(route('admin.study-programs.edit', $program))
            ->assertOk()
            ->assertSee('Nautical Science');

        $this->actingAs($admin)
            ->put(route('admin.study-programs.update', $program), [
                'name' => 'Nautical Science Updated',
                'degree' => 'B.Eng.',
                'description' => 'Updated program description.',
            ])
            ->assertRedirect(route('admin.study-programs.index'));

        $program->refresh();
        $this->assertSame('Nautical Science Updated', $program->name);
        $this->assertSame('B.Eng.', $program->degree);
        $this->assertSame('nautical-science', $program->slug);

        $this->actingAs($admin)
            ->get(route('admin.study-programs.index'))
            ->assertOk()
            ->assertSee('Nautical Science Updated');

        $imagePath = $program->image_path;

        $this->actingAs($admin)
            ->delete(route('admin.study-programs.destroy', $program))
            ->assertRedirect(route('admin.study-programs.index'));

        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_admin_can_manage_facilities_with_images(): void
    {
        $this->fakeDisk();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), [
                'name' => 'Bridge Simulator Lab',
                'description' => 'Full mission bridge simulator.',
                'image' => UploadedFile::fake()->image('facility.jpg', 800, 600),
            ])
            ->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::query()->where('name', 'Bridge Simulator Lab')->firstOrFail();
        $this->assertNotNull($facility->image_path);
        Storage::disk('public')->assertExists($facility->image_path);

        $this->actingAs($admin)
            ->get(route('admin.facilities.index'))
            ->assertOk()
            ->assertSee('Bridge Simulator Lab');

        $this->actingAs($admin)
            ->get(route('admin.facilities.edit', $facility))
            ->assertOk()
            ->assertSee('Bridge Simulator Lab');

        $this->actingAs($admin)
            ->put(route('admin.facilities.update', $facility), [
                'name' => 'Advanced Bridge Simulator',
                'description' => 'Updated facility description.',
            ])
            ->assertRedirect(route('admin.facilities.index'));

        $facility->refresh();
        $this->assertSame('Advanced Bridge Simulator', $facility->name);
        $this->assertNotNull($facility->image_path);

        $imagePath = $facility->image_path;

        $this->actingAs($admin)
            ->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect(route('admin.facilities.index'));

        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_admin_can_manage_testimonials_with_photos(): void
    {
        $this->fakeDisk();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.testimonials.store'), [
                'name' => 'Dimas Prasetyo',
                'role' => 'Deck Officer',
                'quote' => 'The simulator sessions prepared me for real bridge watchkeeping.',
                'is_active' => '0',
                'photo' => UploadedFile::fake()->image('photo.jpg', 400, 400),
            ])
            ->assertRedirect(route('admin.testimonials.index'));

        $testimonial = Testimonial::query()->where('name', 'Dimas Prasetyo')->firstOrFail();
        $oldPhotoPath = $testimonial->photo_path;

        $this->assertFalse($testimonial->is_active);
        $this->assertNotNull($oldPhotoPath);
        Storage::disk('public')->assertExists($oldPhotoPath);

        $this->actingAs($admin)
            ->get(route('admin.testimonials.index'))
            ->assertOk()
            ->assertSee('Dimas Prasetyo');

        $this->actingAs($admin)
            ->get(route('admin.testimonials.edit', $testimonial))
            ->assertOk()
            ->assertSee($testimonial->image_url, false);

        $this->actingAs($admin)
            ->put(route('admin.testimonials.update', $testimonial), [
                'name' => 'Dimas Prasetyo, M.Mar.',
                'role' => 'Chief Officer',
                'quote' => 'Updated testimonial quote.',
                'is_active' => '1',
                'photo' => UploadedFile::fake()->image('photo-new.webp', 400, 400),
            ])
            ->assertRedirect(route('admin.testimonials.index'));

        $testimonial->refresh();
        $newPhotoPath = $testimonial->photo_path;

        $this->assertTrue($testimonial->is_active);
        $this->assertSame('Chief Officer', $testimonial->role);
        $this->assertNotSame($oldPhotoPath, $newPhotoPath);
        Storage::disk('public')->assertMissing($oldPhotoPath);
        Storage::disk('public')->assertExists($newPhotoPath);

        $this->actingAs($admin)
            ->delete(route('admin.testimonials.destroy', $testimonial))
            ->assertRedirect(route('admin.testimonials.index'));

        $this->assertDatabaseMissing('testimonials', ['id' => $testimonial->id]);
        Storage::disk('public')->assertMissing($newPhotoPath);
    }

    public function test_admin_can_manage_site_links(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.site-links.store'), [
                'label' => 'SIAKAD',
                'url' => 'https://siakad.example.test',
                'sort_order' => 1,
            ])
            ->assertRedirect(route('admin.site-links.index'));

        $link = SiteLink::query()->where('label', 'SIAKAD')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.site-links.edit', $link))
            ->assertOk()
            ->assertSee('https://siakad.example.test');

        $this->actingAs($admin)
            ->put(route('admin.site-links.update', $link), [
                'label' => 'Student Portal',
                'url' => 'https://portal.example.test',
                'sort_order' => 3,
            ])
            ->assertRedirect(route('admin.site-links.index'));

        $link->refresh();
        $this->assertSame('Student Portal', $link->label);
        $this->assertSame(3, $link->sort_order);

        $this->actingAs($admin)
            ->delete(route('admin.site-links.destroy', $link))
            ->assertRedirect(route('admin.site-links.index'));

        $this->assertDatabaseMissing('site_links', ['id' => $link->id]);
    }

    public function test_welcome_and_vision_pages_are_edit_only(): void
    {
        $this->fakeDisk();
        $admin = User::factory()->admin()->create();

        Storage::disk('public')->put('pages/old-rector.jpg', 'old-image');

        $page = Page::factory()->create([
            'key' => 'welcome',
            'title' => 'Old Welcome Title',
            'body' => 'Old welcome body.',
            'image_path' => 'pages/old-rector.jpg',
        ]);
        Page::factory()->create(['key' => 'vision_mission']);

        $this->assertFalse(Route::has('admin.pages.create'));
        $this->assertFalse(Route::has('admin.pages.store'));
        $this->assertFalse(Route::has('admin.pages.destroy'));

        $this->actingAs($admin)
            ->get(route('admin.pages.index'))
            ->assertOk()
            ->assertSee('Welcome Message')
            ->assertSee('Vision &amp; Mission', false);

        $this->actingAs($admin)
            ->get(route('admin.pages.edit', $page))
            ->assertOk()
            ->assertSee('Old Welcome Title');

        $this->actingAs($admin)
            ->put(route('admin.pages.update', $page), [
                'title' => 'New Welcome Title',
                'body' => 'New welcome body for the public profile page.',
                'image' => UploadedFile::fake()->image('rector-new.jpg', 600, 600),
            ])
            ->assertRedirect(route('admin.pages.index'));

        $page->refresh();
        $newImagePath = $page->image_path;

        $this->assertSame('welcome', $page->key);
        $this->assertSame('New Welcome Title', $page->title);
        $this->assertNotSame('pages/old-rector.jpg', $newImagePath);
        Storage::disk('public')->assertMissing('pages/old-rector.jpg');
        Storage::disk('public')->assertExists($newImagePath);

        $this->assertSame(2, Page::query()->count());
    }

    public function test_image_url_accessor_uses_asset_for_bundled_images_and_storage_for_uploads(): void
    {
        $this->fakeDisk();

        $bundled = new HeroSlide(['image_path' => 'images/samples/hero-vessel.svg']);
        $uploaded = new HeroSlide(['image_path' => 'hero-slides/uploaded.jpg']);

        $this->assertSame(asset('images/samples/hero-vessel.svg'), $bundled->image_url);
        $this->assertSame(Storage::url('hero-slides/uploaded.jpg'), $uploaded->image_url);

        $testimonial = new Testimonial(['photo_path' => 'images/samples/avatar-dimas.svg']);
        $this->assertSame(asset('images/samples/avatar-dimas.svg'), $testimonial->image_url);
    }

    public function test_invalid_image_uploads_are_rejected(): void
    {
        $this->fakeDisk();
        $admin = User::factory()->admin()->create();
        $payload = [
            'name' => 'Rejected Facility',
            'description' => 'Facility with an invalid upload.',
        ];

        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), $payload + [
                'image' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('image');

        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), $payload + [
                'image' => UploadedFile::fake()->image('huge.jpg', 100, 100)->size(2049),
            ])
            ->assertSessionHasErrors('image');

        $this->assertDatabaseMissing('facilities', ['name' => 'Rejected Facility']);
    }

    private function fakeDisk(): void
    {
        config(['filesystems.default' => 'public']);
        Storage::fake('public');
    }
}
