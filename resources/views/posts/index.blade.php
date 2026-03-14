@extends('layouts.app', ['title' => 'Posts', 'bodyClass' => 'site'])

@section('content')
    <section class="glass glass-card mb-6">
        <h1 class="mb-3 text-xl font-semibold">Nouveau post</h1>
        <form method="POST" action="{{ route('posts.store') }}" class="space-y-3">
            @csrf
            <textarea name="content" rows="4" maxlength="1000" required placeholder="Ecrivez quelque chose...">{{ old('content') }}</textarea>
            <button type="submit" class="btn btn-primary">Publier</button>
        </form>
    </section>

    <section class="space-y-4">
        @forelse ($posts as $post)
            <article class="glass glass-card">
                <div class="mb-2 flex items-center justify-between">
                    <div>
                        <p class="font-semibold">{{ $post->user->name }}</p>
                        <p class="text-xs muted-2">{{ $post->created_at->diffForHumans() }}</p>
                    </div>

                    @can('update', $post)
                        <div class="flex items-center gap-2">
                            <a href="{{ route('posts.edit', $post) }}" class="btn btn-outline btn-sm">Modifier</a>
                            <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Supprimer ce post ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                            </form>
                        </div>
                    @endcan
                </div>

                <p class="mb-3 whitespace-pre-line">{{ $post->content }}</p>

                <form method="POST" action="{{ route('posts.like', $post) }}" class="inline-flex items-center gap-2">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm">
                        {{ in_array($post->id, $likedPostIds, true) ? 'Retirer le like' : 'Liker' }}
                    </button>
                    <span class="text-sm muted">{{ $post->liked_by_users_count }} like(s)</span>
                </form>

                <div class="mt-4">
                    <h2 class="mb-3 text-lg font-semibold">Commentaires ({{ $post->comments_count }})</h2>

                    <form method="POST" action="{{ route('posts.comments.store', $post) }}" class="space-y-3">
                        @csrf
                        <textarea name="content" rows="3" maxlength="500" required placeholder="Ajouter un commentaire..."></textarea>
                        <button type="submit" class="btn btn-primary btn-sm">Commenter</button>
                    </form>

                    <div class="mt-4 space-y-3">
                        @forelse ($post->commentTree() as $comment)
                            @include('posts._comment', ['comment' => $comment, 'post' => $post, 'depth' => 0])
                        @empty
                            <p class="muted">Aucun commentaire pour le moment.</p>
                        @endforelse
                    </div>
                </div>
            </article>
        @empty
            <p class="glass glass-card">Aucun post pour le moment.</p>
        @endforelse
    </section>
@endsection
