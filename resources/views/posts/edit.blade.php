@extends('layouts.app', ['title' => 'Modifier post', 'bodyClass' => 'site'])

@section('content')
    <section class="glass glass-card">
        <h1 class="mb-3 text-xl font-semibold">Modifier le post</h1>

        <form method="POST" action="{{ route('posts.update', $post) }}" class="space-y-3">
            @csrf
            @method('PUT')
            <textarea name="content" rows="5" maxlength="1000" required>{{ old('content', $post->content) }}</textarea>

            <div class="flex items-center gap-3">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('posts.index') }}" class="btn btn-outline">Annuler</a>
            </div>
        </form>
    </section>
@endsection