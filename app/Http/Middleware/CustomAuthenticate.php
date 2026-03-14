<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CustomAuthenticate
{
    /**
     * Simple custom authentication middleware.
     * Required by the exercise (do not use Laravel built-in auth middleware).
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login.form')->with('error', 'Veuillez vous connecter.');
        }

        return $next($request);
    }
}