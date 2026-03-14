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
            ->with(['user', 'comments.user'])
            ->withCount(['likedByUsers', 'comments'])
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

        Auth::user()->posts()->create($validated);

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

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Post supprime.');
    }

    public function toggleLike(Post $post)
    {
        $user = Auth::user();
        $alreadyLiked = $post->likedByUsers()->where('user_id', $user->id)->exists();

        if ($alreadyLiked) {
            $post->likedByUsers()->detach($user->id);
            return redirect()->route('posts.index')->with('success', 'Like retire.');
        }

        $post->likedByUsers()->attach($user->id);
        return redirect()->route('posts.index')->with('success', 'Like ajoute.');
    }
}
