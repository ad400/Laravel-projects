@extends('layouts.app', ['title' => 'Connexion', 'bodyClass' => 'auth-page', 'mainClass' => '', 'hideHeader' => true])

@section('content')
    <form method="POST" action="{{ route('login') }}" class="auth-card">
        @csrf
        <h1 class="mb-4 text-xl font-semibold">Connexion</h1>

        <div class="space-y-3">
            <div>
                <label for="email" class="text-sm font-medium">Email</label>
                <input id="email" name="email" type="email" required value="{{ old('email') }}" autocomplete="email">
            </div>

            <div>
                <label for="password" class="text-sm font-medium">Mot de passe</label>
                <input id="password" name="password" type="password" required autocomplete="current-password">
            </div>
        </div>

        <button type="submit">Se connecter</button>

        <p class="mt-4 auth-subtle">
            Pas de compte ?
            <a href="{{ route('register.form') }}" class="font-medium underline">Inscrivez-vous</a>.
        </p>
    </form>
@endsection