<?php

namespace Tests\Feature;

use App\Enums\PostType;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPostTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_can_create_news_post_with_image(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);

        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.posts.create'))
            ->assertOk();

        $this->actingAs($editor)
            ->post(route('admin.posts.store'), [
                'type' => PostType::News->value,
                'title' => 'New Harbor Safety Campaign',
                'excerpt' => 'Cadets complete the annual harbor safety drill.',
                'body' => 'Full article body about the harbor safety campaign.',
                'image' => UploadedFile::fake()->image('news.jpg', 800, 600),
                'published_at' => '2026-12-24 10:00:00',
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->where('title', 'New Harbor Safety Campaign')->firstOrFail();

        $this->assertSame($editor->id, $post->user_id);
        $this->assertSame(PostType::News, $post->type);
        $this->assertNotNull($post->image_path);
        Storage::disk($disk)->assertExists($post->image_path);

        $this->actingAs($editor)
            ->get(route('admin.posts.index'))
            ->assertOk()
            ->assertSee('New Harbor Safety Campaign');

        $this->actingAs($editor)
            ->get(route('admin.posts.edit', $post))
            ->assertOk();
    }

    public function test_post_slugs_remain_unique_for_the_same_title(): void
    {
        $editor = User::factory()->editor()->create();

        foreach ([1, 2] as $iteration) {
            $this->actingAs($editor)
                ->post(route('admin.posts.store'), [
                    'type' => PostType::News->value,
                    'title' => 'Shared Headline',
                    'excerpt' => 'Excerpt '.$iteration,
                    'body' => 'Body '.$iteration,
                    'published_at' => '2026-12-24 10:00:00',
                ])
                ->assertRedirect(route('admin.posts.index'));
        }

        $slugs = Post::query()->orderBy('id')->pluck('slug')->all();

        $this->assertSame(['shared-headline', 'shared-headline-2'], $slugs);
    }

    public function test_post_can_be_searched_updated_and_deleted_with_image_cleanup(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);
        Storage::disk($disk)->put('posts/old.jpg', 'old-image');

        $editor = User::factory()->editor()->create();
        $post = Post::factory()->create([
            'user_id' => $editor->id,
            'title' => 'Old Title',
            'slug' => 'old-title',
            'image_path' => 'posts/old.jpg',
        ]);

        $this->actingAs($editor)
            ->put(route('admin.posts.update', $post), [
                'type' => PostType::Announcement->value,
                'title' => 'Updated Title',
                'excerpt' => 'Updated excerpt',
                'body' => 'Updated body',
                'image' => UploadedFile::fake()->image('new.png', 800, 600),
                'published_at' => '2026-12-25 09:00:00',
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post->refresh();

        $this->assertSame('Updated Title', $post->title);
        $this->assertSame(PostType::Announcement, $post->type);
        Storage::disk($disk)->assertMissing('posts/old.jpg');
        Storage::disk($disk)->assertExists($post->image_path);

        $this->actingAs($editor)
            ->get(route('admin.posts.index', ['q' => 'Updated']))
            ->assertOk()
            ->assertSee('Updated Title')
            ->assertDontSee('Old Title');

        $newImagePath = $post->image_path;

        $this->actingAs($editor)
            ->delete(route('admin.posts.destroy', $post))
            ->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        Storage::disk($disk)->assertMissing($newImagePath);
    }
}
