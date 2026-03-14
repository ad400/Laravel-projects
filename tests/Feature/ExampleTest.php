<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_on_protected_routes(): void
    {
        $response = $this->get('/posts');

        $response->assertRedirect(route('login.form'));
    }

    public function test_user_can_update_own_post_but_not_others_post(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $ownerPost = Post::create([
            'user_id' => $owner->id,
            'content' => 'Ancien contenu',
        ]);

        $otherPost = Post::create([
            'user_id' => $otherUser->id,
            'content' => 'Post autre utilisateur',
        ]);

        $this->actingAs($owner);

        $this->put(route('posts.update', $ownerPost), [
            'content' => 'Nouveau contenu',
        ])->assertRedirect(route('posts.index'));

        $this->assertDatabaseHas('posts', [
            'id' => $ownerPost->id,
            'content' => 'Nouveau contenu',
        ]);

        $this->put(route('posts.update', $otherPost), [
            'content' => 'Tentative',
        ])->assertForbidden();
    }

    public function test_user_can_toggle_like_on_post(): void
    {
        $user = User::factory()->create();
        $post = Post::create([
            'user_id' => $user->id,
            'content' => 'Post test',
        ]);

        $this->actingAs($user);

        $this->post(route('posts.like', $post))
            ->assertRedirect(route('posts.index'));

        $this->assertDatabaseHas('post_user_likes', [
            'post_id' => $post->id,
            'user_id' => $user->id,
        ]);

        $this->post(route('posts.like', $post))
            ->assertRedirect(route('posts.index'));

        $this->assertDatabaseMissing('post_user_likes', [
            'post_id' => $post->id,
            'user_id' => $user->id,
        ]);
    }
}
