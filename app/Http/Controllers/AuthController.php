<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Registration page.
     * If the user is already authenticated, redirect to the feed.
     */
    public function showRegisterForm()
    {
        if (Auth::check()) {
            return redirect()->route('posts.index');
        }

        return view('auth.register');
    }

    /**
     * Create a user account and log the user in.
     * Uses session regeneration to avoid session fixation.
     */
    public function register(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('posts.index');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // Password is hashed automatically via User casts (password => hashed).
        $user = User::create($validated);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('posts.index')->with('success', 'Compte cree avec succes.');
    }

    /**
     * Login page.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('posts.index');
        }

        return view('auth.login');
    }

    /**
     * Attempt authentication with email/password.
     */
    public function login(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('posts.index');
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Attempts authentication and stores the user id into the session.
        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'Identifiants invalides.'])
                ->onlyInput('email');
        }

        // New session id after login.
        $request->session()->regenerate();

        return redirect()->route('posts.index')->with('success', 'Connexion reussie.');
    }

    /**
     * Log the user out and invalidate the session.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Clear session data and rotate CSRF token.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.form')->with('success', 'Deconnexion reussie.');
    }
}