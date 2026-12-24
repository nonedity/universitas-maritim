<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_gets_forbidden_on_user_management(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.users.index'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->post(route('admin.users.store'), [
                'name' => 'New User',
                'email' => 'new-user@example.test',
                'role' => UserRole::Editor->value,
                'password' => 'password',
                'password_confirmation' => 'password',
            ])
            ->assertForbidden();
    }

    public function test_admin_can_create_update_and_delete_users(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.users.create'))
            ->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Editor Account',
                'email' => 'editor-account@example.test',
                'role' => UserRole::Editor->value,
                'password' => 'password',
                'password_confirmation' => 'password',
            ])
            ->assertRedirect(route('admin.users.index'));

        $user = User::query()->where('email', 'editor-account@example.test')->firstOrFail();

        $this->assertSame(UserRole::Editor, $user->role);

        $this->actingAs($admin)
            ->get(route('admin.users.edit', $user))
            ->assertOk();

        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), [
                'name' => 'Senior Editor',
                'email' => 'editor-account@example.test',
                'role' => UserRole::Admin->value,
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertRedirect(route('admin.users.index'));

        $user->refresh();

        $this->assertSame('Senior Editor', $user->name);
        $this->assertSame(UserRole::Admin, $user->role);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_admin_cannot_demote_their_own_account(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Original Admin',
            'email' => 'original-admin@example.test',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.users.edit', $admin))
            ->put(route('admin.users.update', $admin), [
                'name' => 'Renamed Admin',
                'email' => 'original-admin@example.test',
                'role' => UserRole::Editor->value,
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertRedirect(route('admin.users.edit', $admin))
            ->assertSessionHas('error', 'You cannot change your own role.');

        $admin->refresh();

        $this->assertSame(UserRole::Admin, $admin->role);
        $this->assertSame('Original Admin', $admin->name);
    }

    public function test_deleting_user_removes_post_images(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);
        Storage::disk($disk)->put('posts/editor-article.jpg', 'image');

        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();
        $post = Post::factory()->create([
            'user_id' => $editor->id,
            'title' => 'Editor Article',
            'slug' => 'editor-article',
            'image_path' => 'posts/editor-article.jpg',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $editor))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        Storage::disk($disk)->assertMissing('posts/editor-article.jpg');
    }
}
