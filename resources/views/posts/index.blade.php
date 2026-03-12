@extends('layouts.app', ['title' => 'Posts', 'bodyClass' => 'site'])

@section('content')
    <section class="glass glass-card mb-6">
        <h1 class="mb-3 text-xl font-semibold">Nouveau post</h1>
        <form id="create-post-form" method="POST" action="{{ route('posts.store') }}" class="space-y-3">
            @csrf
            <textarea name="content" rows="4" maxlength="1000" required
                placeholder="Ecrivez quelque chose...">{{ old('content') }}</textarea>
            <button type="submit" class="btn btn-primary">Publier</button>
        </form>
    </section>

    <section id="posts-list" class="space-y-4">
        @forelse ($posts as $post)
            <article id="post-{{ $post->id }}" class="glass glass-card">
                <div class="mb-2 flex items-center justify-between">
                    <div>
                        <p class="font-semibold">{{ $post->user->name }}</p>
                        <p class="text-xs muted-2">{{ $post->created_at->diffForHumans() }}</p>
                    </div>

                    @can('update', $post)
                        <div class="flex items-center gap-2">
                            <a href="{{ route('posts.edit', $post) }}" class="btn btn-outline btn-sm">Modifier</a>
                            <form method="POST" action="{{ route('posts.destroy', $post) }}" class="js-delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                            </form>
                        </div>
                    @endcan
                </div>

                <p class="mb-3 whitespace-pre-line">{{ $post->content }}</p>

                <form method="POST" action="{{ route('posts.like', $post) }}" class="js-like-form inline-flex items-center gap-2">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm">
                        {{ in_array($post->id, $likedPostIds, true) ? 'Retirer le like' : 'Liker' }}
                    </button>
                    <span class="text-sm muted">
                        <span class="js-like-count">{{ $post->liked_by_users_count }}</span> like(s)
                    </span>
                </form>
            </article>
        @empty
            <p class="glass glass-card">Aucun post pour le moment.</p>
        @endforelse
    </section>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const postsList = document.getElementById('posts-list');

        document.querySelectorAll('.js-like-form').forEach((form) => {
            form.addEventListener('submit', async (event) => {
                event.preventDefault();

                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                if (!response.ok) {
                    form.submit();
                    return;
                }

                const data = await response.json();
                const button = form.querySelector('button');
                const count = form.querySelector('.js-like-count');
                button.textContent = data.liked ? 'Retirer le like' : 'Liker';
                count.textContent = data.likes_count;
            });
        });

        document.querySelectorAll('.js-delete-form').forEach((form) => {
            form.addEventListener('submit', async (event) => {
                event.preventDefault();

                if (!confirm('Supprimer ce post ?')) {
                    return;
                }

                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new URLSearchParams({
                        _method: 'DELETE'
                    }),
                });

                if (!response.ok) {
                    form.submit();
                    return;
                }

                const article = form.closest('article');
                if (article) {
                    article.remove();
                }
            });
        });

        const createForm = document.getElementById('create-post-form');
        createForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            const formData = new FormData(createForm);
            const response = await fetch(createForm.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData,
            });

            if (!response.ok) {
                createForm.submit();
                return;
            }

            const data = await response.json();
            const post = data.post;
            const article = document.createElement('article');
            article.id = `post-${post.id}`;
            article.className = 'glass glass-card';
            article.innerHTML = `
                <div class="mb-2 flex items-center justify-between">
                    <div>
                        <p class="font-semibold">${post.author}</p>
                        <p class="text-xs muted-2">${post.created_at}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="${post.edit_url}" class="btn btn-outline btn-sm">Modifier</a>
                        <form method="POST" action="${post.delete_url}" class="js-delete-form">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                        </form>
                    </div>
                </div>
                <p class="mb-3 whitespace-pre-line"></p>
                <form method="POST" action="${post.like_url}" class="js-like-form inline-flex items-center gap-2">
                    <input type="hidden" name="_token" value="${csrfToken}">
                    <button type="submit" class="btn btn-outline btn-sm">Liker</button>
                    <span class="text-sm muted"><span class="js-like-count">${post.likes_count}</span> like(s)</span>
                </form>
            `;
            article.querySelector('p.mb-3').textContent = post.content;
            postsList.prepend(article);
            createForm.reset();

            const likeForm = article.querySelector('.js-like-form');
            likeForm.addEventListener('submit', async (likeEvent) => {
                likeEvent.preventDefault();
                const likeResponse = await fetch(likeForm.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                if (!likeResponse.ok) {
                    likeForm.submit();
                    return;
                }

                const likeData = await likeResponse.json();
                const button = likeForm.querySelector('button');
                const count = likeForm.querySelector('.js-like-count');
                button.textContent = likeData.liked ? 'Retirer le like' : 'Liker';
                count.textContent = likeData.likes_count;
            });

            const deleteForm = article.querySelector('.js-delete-form');
            deleteForm.addEventListener('submit', async (deleteEvent) => {
                deleteEvent.preventDefault();

                if (!confirm('Supprimer ce post ?')) {
                    return;
                }

                const deleteResponse = await fetch(deleteForm.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new URLSearchParams({
                        _method: 'DELETE'
                    }),
                });

                if (!deleteResponse.ok) {
                    deleteForm.submit();
                    return;
                }

                article.remove();
            });
        });
    </script>
@endsection