<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_comment_and_reply(): void
    {
        $author = User::factory()->create();
        $commenter = User::factory()->create();

        $post = Post::create([
            'user_id' => $author->id,
            'content' => 'Post test',
        ]);

        $this->actingAs($commenter);

        $this->post(route('posts.comments.store', $post), [
            'content' => 'Premier commentaire',
        ])->assertRedirect(route('posts.index'));

        $parent = Comment::query()->firstOrFail();

        $this->assertDatabaseHas('comments', [
            'id' => $parent->id,
            'post_id' => $post->id,
            'user_id' => $commenter->id,
            'parent_id' => null,
            'content' => 'Premier commentaire',
        ]);

        $this->post(route('posts.comments.store', $post), [
            'content' => 'Une reponse',
            'parent_id' => $parent->id,
        ])->assertRedirect(route('posts.index'));

        $this->assertDatabaseHas('comments', [
            'post_id' => $post->id,
            'user_id' => $commenter->id,
            'parent_id' => $parent->id,
            'content' => 'Une reponse',
        ]);
    }

    public function test_user_cannot_delete_others_comment(): void
    {
        $author = User::factory()->create();
        $otherUser = User::factory()->create();

        $post = Post::create([
            'user_id' => $author->id,
            'content' => 'Post test',
        ]);

        $comment = Comment::create([
            'post_id' => $post->id,
            'user_id' => $author->id,
            'content' => 'Commentaire',
        ]);

        $this->actingAs($otherUser);

        $this->delete(route('comments.destroy', $comment))
            ->assertForbidden();
    }
}

