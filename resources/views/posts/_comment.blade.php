@php($depth = $depth ?? 0)

<div style="margin-left: {{ $depth * 16 }}px">
    <div class="glass" style="padding: 10px 12px">
        <div class="mb-2 flex items-center justify-between">
            <div>
                <p class="font-semibold">{{ $comment->user->name }}</p>
                <p class="text-xs muted-2">{{ $comment->created_at->diffForHumans() }}</p>
            </div>

            @if (auth()->id() === $comment->user_id)
                <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Supprimer ce commentaire ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                </form>
            @endif
        </div>

        <p class="whitespace-pre-line">{{ $comment->content }}</p>

        <details class="mt-4">
            <summary class="text-sm underline">Repondre</summary>
            <form method="POST" action="{{ route('posts.comments.store', $post) }}" class="space-y-3 mt-4">
                @csrf
                <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                <textarea name="content" rows="3" maxlength="500" required placeholder="Votre reponse..."></textarea>
                <button type="submit" class="btn btn-outline btn-sm">Envoyer</button>
            </form>
        </details>
    </div>

    @if ($comment->replies->isNotEmpty())
        <div class="mt-4 space-y-3">
            @foreach ($comment->replies as $reply)
                @include('posts._comment', ['comment' => $reply, 'post' => $post, 'depth' => $depth + 1])
            @endforeach
        </div>
    @endif
</div>
