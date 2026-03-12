@extends('layouts.app', ['title' => 'Inscription', 'bodyClass' => 'auth-page', 'mainClass' => '', 'hideHeader' => true])

@section('content')
    <form method="POST" action="{{ route('register') }}" class="auth-card">
        @csrf
        <h1 class="mb-4 text-xl font-semibold">Inscription</h1>

        <div class="space-y-3">
            <div>
                <label for="name" class="text-sm font-medium">Nom</label>
                <input id="name" name="name" type="text" required value="{{ old('name') }}" autocomplete="name">
            </div>

            <div>
                <label for="email" class="text-sm font-medium">Email</label>
                <input id="email" name="email" type="email" required value="{{ old('email') }}" autocomplete="email">
            </div>

            <div>
                <label for="password" class="text-sm font-medium">Mot de passe</label>
                <input id="password" name="password" type="password" required autocomplete="new-password">
            </div>

            <div>
                <label for="password_confirmation" class="text-sm font-medium">Confirmation</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
            </div>
        </div>

        <button type="submit">Creer un compte</button>

        <p class="mt-4 auth-subtle">
            Vous avez deja un compte ?
            <a href="{{ route('login.form') }}" class="font-medium underline">Connectez-vous</a>.
        </p>
    </form>
@endsection