<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::query()
            ->with('user')
            ->withCount('likedByUsers')
            ->latest()
            ->get();

        $likedPostIds = Auth::user()
            ->likedPosts()
            ->pluck('posts.id')
            ->toArray();

        return view('posts.index', compact('posts', 'likedPostIds'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'max:1000'],
        ]);

        $post = Auth::user()->posts()->create($validated);
        $post->load('user')->loadCount('likedByUsers');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Post ajoute.',
                'post' => [
                    'id' => $post->id,
                    'content' => $post->content,
                    'author' => $post->user->name,
                    'created_at' => $post->created_at->diffForHumans(),
                    'likes_count' => $post->liked_by_users_count,
                    'can_manage' => true,
                    'liked' => false,
                    'edit_url' => route('posts.edit', $post),
                    'delete_url' => route('posts.destroy', $post),
                    'like_url' => route('posts.like', $post),
                ],
            ], 201);
        }

        return redirect()->route('posts.index')->with('success', 'Post ajoute.');
    }

    public function edit(Post $post)
    {
        $this->authorize('update', $post);

        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:1000'],
        ]);

        $post->update($validated);

        return redirect()->route('posts.index')->with('success', 'Post mis a jour.');
    }

    public function destroy(Request $request, Post $post)
    {
        $this->authorize('delete', $post);
        $post->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Post supprime.']);
        }

        return redirect()->route('posts.index')->with('success', 'Post supprime.');
    }

    public function toggleLike(Request $request, Post $post)
    {
        $user = Auth::user();
        $alreadyLiked = $post->likedByUsers()->where('user_id', $user->id)->exists();

        if ($alreadyLiked) {
            $post->likedByUsers()->detach($user->id);
        } else {
            $post->likedByUsers()->attach($user->id);
        }

        $likesCount = $post->likedByUsers()->count();
        $liked = ! $alreadyLiked;

        if ($request->expectsJson()) {
            return response()->json([
                'liked' => $liked,
                'likes_count' => $likesCount,
                'message' => $liked ? 'Like ajoute.' : 'Like retire.',
            ]);
        }

        return back()->with('success', $liked ? 'Like ajoute.' : 'Like retire.');
    }
}
