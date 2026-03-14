<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class CommentController extends Controller
{
    /**
     * Add a comment to a post.
     * Supports replies via parent_id (validated to belong to the same post).
     */
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'max:500'],
            'parent_id' => [
                'nullable',
                'integer',
                // Prevent replying to a comment from a different post.
                Rule::exists('comments', 'id')->where(fn ($query) => $query->where('post_id', $post->id)),
            ],
        ]);

        $post->comments()->create([
            'user_id' => Auth::id(),
            'parent_id' => $validated['parent_id'] ?? null,
            'content' => $validated['content'],
        ]);

        return redirect()->route('posts.index')->with('success', 'Commentaire ajoute.');
    }

    /**
     * Delete a comment.
     * Kept simple: only the comment owner can delete.
     */
    public function destroy(Comment $comment)
    {
        if (Auth::id() !== $comment->user_id) {
            abort(Response::HTTP_FORBIDDEN);
        }

        $comment->delete();

        return redirect()->route('posts.index')->with('success', 'Commentaire supprime.');
    }
}