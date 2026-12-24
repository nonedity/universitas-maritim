<?php

namespace Tests\Feature;

use App\Models\MaritimeCourse;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_public_pages_return_successful_responses(): void
    {
        $paths = [
            '/',
            '/profile',
            '/study-programs',
            '/facilities',
            '/news',
            '/announcements',
            '/trainings',
            '/ship-schedules',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_post_detail_pages_render_and_unknown_slugs_return_not_found(): void
    {
        $this->get('/news/km-sucky-nusantara-completes-annual-sea-trial')
            ->assertOk()
            ->assertSee('KM Sucky Nusantara Completes Annual Sea Trial');

        $this->get('/announcements/spring-2027-cadet-admission-registration-opens')
            ->assertOk()
            ->assertSee('Spring 2027 Cadet Admission Registration Opens');

        $this->get('/news/unknown-slug')->assertNotFound();
        $this->get('/announcements/unknown-slug')->assertNotFound();
        $this->get('/news/spring-2027-cadet-admission-registration-opens')->assertNotFound();
        $this->get('/trainings/unknown-slug')->assertNotFound();
    }

    public function test_published_training_is_visible_publicly_and_unpublished_training_returns_not_found(): void
    {
        $this->get('/trainings/basic-safety-training-bst')
            ->assertOk()
            ->assertSee('Basic Safety Training (BST)');

        $this->get('/trainings/advanced-fire-fighting')->assertNotFound();
    }

    public function test_training_detail_shows_related_vessel_schedules(): void
    {
        $this->get('/trainings/basic-safety-training-bst')
            ->assertOk()
            ->assertSee('Basic Safety Training (BST)')
            ->assertSee('KM Sucky Nusantara');
    }

    public function test_post_search_filters_by_keyword(): void
    {
        $this->get('/news?q=symposium')
            ->assertOk()
            ->assertSee('Green Shipping Symposium Draws 18 Maritime Academies')
            ->assertDontSee('KM Sucky Nusantara Completes Annual Sea Trial');

        $this->get('/announcements?q=boarding')
            ->assertOk()
            ->assertSee('KM Sucky Nusantara Boarding Briefing')
            ->assertDontSee('Spring 2027 Cadet Admission Registration Opens');
    }

    public function test_training_search_and_category_filters(): void
    {
        $this->get('/trainings?q=radar')
            ->assertOk()
            ->assertSee('ECDIS &amp; Radar ARPA Operations', false)
            ->assertDontSee('Basic Safety Training (BST)');

        $this->get('/trainings?category=Engineering')
            ->assertOk()
            ->assertSee('Engine Room Resource Management')
            ->assertDontSee('ECDIS &amp; Radar ARPA Operations', false);
    }

    public function test_ship_schedule_filters_by_month_and_status(): void
    {
        $this->get('/ship-schedules?month=2027-02')
            ->assertOk()
            ->assertSee('Jakarta — Batam')
            ->assertDontSee('Jakarta — Surabaya');

        $this->get('/ship-schedules?status=cancelled')
            ->assertOk()
            ->assertSee('Jakarta — Semarang')
            ->assertDontSee('Jakarta — Batam');
    }

    public function test_public_news_and_training_lists_are_paginated(): void
    {
        foreach (range(1, 9) as $index) {
            Post::factory()->create([
                'title' => "Extra News {$index}",
                'slug' => "extra-news-{$index}",
            ]);

            MaritimeCourse::factory()->create([
                'name' => "Extra Course {$index}",
                'slug' => "extra-course-{$index}",
            ]);
        }

        $this->get('/news')
            ->assertOk()
            ->assertSee('page=2', false);

        $this->get('/trainings')
            ->assertOk()
            ->assertSee('page=2', false);
    }
}
