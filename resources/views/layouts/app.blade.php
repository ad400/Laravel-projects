<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Mini Reseau Social' }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            :root {
                --glass-bg: rgba(0, 0, 0, 0.30);
                --glass-border: rgba(255, 255, 255, 0.22);
                --glass-border-strong: rgba(255, 255, 255, 0.32);
                --text: rgba(255, 255, 255, 0.95);
                --muted: rgba(255, 255, 255, 0.75);
                --muted-2: rgba(255, 255, 255, 0.60);
                --purple: #7a00d6;
                --purple-2: #9f5adf;
                --red: #dc2626;
                --green: #10b981;
            }

            * { box-sizing: border-box; }
            html, body { height: 100%; }
            body {
                margin: 0;
                font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
                background: linear-gradient(to right, #4a0072, rgb(219, 142, 115));
                color: var(--text);
                line-height: 1.45;
            }

            a { color: inherit; text-underline-offset: 2px; }
            button, input, textarea { font: inherit; }
            button { cursor: pointer; }
            button:disabled { opacity: 0.6; cursor: not-allowed; }

            /* Inputs */
            input, textarea {
                width: 100%;
                padding: 10px 12px;
                border-radius: 18px;
                border: 1px solid rgba(255, 255, 255, 0.18);
                background: rgba(255, 255, 255, 0.18);
                color: rgba(255, 255, 255, 0.95);
            }
            textarea { border-radius: 14px; }
            input:focus, textarea:focus {
                outline: 2px solid rgba(255, 255, 255, 0.25);
                outline-offset: 2px;
            }

            /* Layout */
            .container { max-width: 56rem; margin-left: auto; margin-right: auto; padding: 18px 16px; }
            .site-main { padding-top: 18px; padding-bottom: 24px; }

            .site-header { position: sticky; top: 0; z-index: 10; }
            .header-inner {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                padding: 12px 14px;
            }
            .brand {
                font-weight: 700;
                letter-spacing: 0.2px;
                text-decoration: none;
            }
            .nav { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

            /* Glass */
            .glass {
                background: var(--glass-bg);
                border: 1px solid var(--glass-border);
                border-radius: 14px;
                box-shadow: 10px 10px 20px rgba(0, 0, 0, 0.35);
            }
            .glass-strong { border-color: var(--glass-border-strong); }
            .glass-card { padding: 16px; }

            /* Typography + spacing helpers */
            .text-xs { font-size: 0.75rem; }
            .text-sm { font-size: 0.875rem; }
            .text-lg { font-size: 1.125rem; }
            .text-xl { font-size: 1.25rem; }
            .font-medium { font-weight: 500; }
            .font-semibold { font-weight: 600; }
            .muted { color: var(--muted); }
            .muted-2 { color: var(--muted-2); }
            .underline { text-decoration: underline; }
            .whitespace-pre-line { white-space: pre-line; }

            .mb-2 { margin-bottom: 0.5rem; }
            .mb-3 { margin-bottom: 0.75rem; }
            .mb-4 { margin-bottom: 1rem; }
            .mb-6 { margin-bottom: 1.5rem; }
            .mt-4 { margin-top: 1rem; }
            .space-y-3 > :not([hidden]) ~ :not([hidden]) { margin-top: 0.75rem; }
            .space-y-4 > :not([hidden]) ~ :not([hidden]) { margin-top: 1rem; }

            .flex { display: flex; }
            .inline-flex { display: inline-flex; }
            .items-center { align-items: center; }
            .justify-between { justify-content: space-between; }
            .gap-2 { gap: 0.5rem; }
            .gap-3 { gap: 0.75rem; }

            /* Buttons */
            .btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                padding: 10px 16px;
                border-radius: 999px;
                border: 1px solid rgba(255, 255, 255, 0.22);
                background: rgba(255, 255, 255, 0.10);
                color: rgba(255, 255, 255, 0.95);
                text-decoration: none;
                transition: transform 180ms ease, box-shadow 180ms ease, background-color 180ms ease, border-color 180ms ease;
            }
            .btn:hover {
                transform: scale(1.03);
                box-shadow: 0 0 10px rgba(255, 255, 255, 0.25);
            }
            .btn-sm { padding: 7px 12px; font-size: 0.875rem; }
            .btn-primary {
                background: rgba(122, 0, 214, 0.75);
                border-color: rgba(255, 255, 255, 0.25);
            }
            .btn-primary:hover { background: rgba(159, 90, 223, 0.80); }
            .btn-outline { background: transparent; }
            .btn-danger { background: rgba(220, 38, 38, 0.70); border-color: rgba(255, 255, 255, 0.25); }
            .btn-danger:hover { background: rgba(220, 38, 38, 0.85); }
            .btn-link { background: transparent; border: 0; padding: 0; border-radius: 0; }

            /* Alerts */
            .alert {
                padding: 12px 14px;
                border-radius: 12px;
                border: 1px solid rgba(255, 255, 255, 0.18);
                background: rgba(0, 0, 0, 0.25);
            }
            .alert-success { border-color: rgba(16, 185, 129, 0.55); background: rgba(16, 185, 129, 0.18); }
            .alert-error { border-color: rgba(220, 38, 38, 0.55); background: rgba(220, 38, 38, 0.18); }

            /* Lists */
            .list-disc { list-style-type: disc; }
            .pl-5 { padding-left: 1.25rem; }

            /* Auth look (inspired by your PHP project) */
            .auth-page {
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                padding: 24px;
                color: white;
            }
            .auth-card {
                background: rgba(0, 0, 0, 0.3);
                box-shadow: 10px 10px 20px rgba(0, 0, 0, 0.5);
                width: 350px;
                padding: 20px;
                border-radius: 10px;
                text-align: center;
                transition: transform 300ms ease, box-shadow 300ms ease;
            }
            .auth-card:hover { transform: scale(0.98); cursor: pointer; }
            .auth-card input { width: 90%; text-align: center; border: none; }
            .auth-card button {
                font-size: 16px;
                font-weight: bold;
                background-color: purple;
                width: 160px;
                height: 42px;
                border-radius: 500px 1000px;
                color: white;
                cursor: pointer;
                border: rgb(141, 111, 164) solid;
                border-style: outset;
                margin-top: 16px;
                transition: transform 180ms ease, box-shadow 180ms ease, background-color 180ms ease;
            }
            .auth-card button:hover {
                background-color: rgb(152, 105, 188);
                transform: scale(1.05);
                box-shadow: 0 0 10px rgba(255, 255, 255, 0.35);
            }
            .auth-subtle { opacity: 0.9; font-size: 0.875rem; }

            @media (max-width: 620px) {
                .header-inner { flex-direction: column; align-items: flex-start; }
                .nav { width: 100%; justify-content: space-between; }
            }
        </style>
    @endif
</head>
@php
    $bodyClass = $bodyClass ?? 'site';
    $mainClass = $mainClass ?? 'container site-main';
    $hideHeader = $hideHeader ?? false;
@endphp
<body class="{{ $bodyClass }}">
    @unless ($hideHeader)
        <header class="site-header">
            <div class="container">
                <div class="glass glass-strong header-inner">
                    <a href="{{ route('posts.index') }}" class="brand">Mini Reseau Social</a>

                    <div class="nav text-sm">
                        @auth
                            <span class="muted">Bonjour, {{ auth()->user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="btn btn-primary btn-sm" type="submit">Se deconnecter</button>
                            </form>
                        @else
                            <a href="{{ route('login.form') }}" class="btn btn-primary btn-sm">Connexion</a>
                            <a href="{{ route('register.form') }}" class="btn btn-outline btn-sm">Inscription</a>
                        @endauth
                    </div>
                </div>
            </div>
        </header>
    @endunless

    <main class="{{ $mainClass }}">
        @if (session('success'))
            <div class="mb-4 alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="mb-4 alert alert-error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="mb-4 alert alert-error">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>