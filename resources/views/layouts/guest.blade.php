<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --sidebar: #0f172a;
                --accent: #16a34a;
                --accent-dark: #15803d;
                --bg: #f1f5f9;
                --card: #ffffff;
                --border: #e2e8f0;
                --text: #1e293b;
                --muted: #64748b;
            }

            * {
                box-sizing: border-box;
            }

            html,
            body {
                margin: 0;
                padding: 0;
            }

            body {
                min-height: 100vh;
                font-family: Arial, Helvetica, sans-serif;
                background: var(--bg);
                color: var(--text);
            }

            .auth-shell {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 32px 16px;
                background:
                    radial-gradient(650px 320px at 50% 0%, rgba(22, 163, 74, .07), transparent 70%),
                    var(--bg);
            }

            .auth-box {
                width: 100%;
                max-width: 440px;
            }

            .auth-brand {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 12px;
                margin-bottom: 22px;
                text-align: center;
            }

            .auth-logo-tile {
                width: 78px;
                height: 78px;
                padding: 12px;
                border-radius: 20px;
                background: #ffffff;
                border: 1px solid var(--border);
                box-shadow: 0 12px 28px rgba(15, 23, 42, .12);
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .auth-logo {
                width: 100%;
                height: 100%;
                object-fit: contain;
                display: block;
            }

            .auth-brand-name {
                font-size: 22px;
                font-weight: 800;
                color: var(--sidebar);
                line-height: 1.2;
            }

            .auth-card {
                width: 100%;
                padding: 28px 26px;
                background: var(--card);
                border: 1px solid var(--border);
                border-top: 4px solid var(--sidebar);
                border-radius: 16px;
                box-shadow: 0 18px 45px rgba(15, 23, 42, .08);
                color: var(--text);
            }

            .auth-card label {
                color: var(--text) !important;
                font-size: 13px !important;
                font-weight: 700 !important;
            }

            .auth-card input[type="email"],
            .auth-card input[type="password"],
            .auth-card input[type="text"] {
                width: 100%;
                padding: 11px 13px !important;
                font-size: 14px !important;
                color: var(--text) !important;
                background: #ffffff !important;
                border: 1px solid #cbd5e1 !important;
                border-radius: 9px !important;
                box-shadow: none !important;
                outline: none;
            }

            .auth-card input[type="email"]:focus,
            .auth-card input[type="password"]:focus,
            .auth-card input[type="text"]:focus {
                border-color: var(--accent) !important;
                box-shadow: 0 0 0 3px rgba(22, 163, 74, .15) !important;
            }

            .auth-card input[type="checkbox"] {
                accent-color: var(--accent);
                width: 16px;
                height: 16px;
                border-radius: 4px;
            }

            .auth-card label span,
            .auth-card .text-gray-600,
            .auth-card p {
                color: var(--muted) !important;
            }

            .auth-card a {
                color: #1e3a5f !important;
                font-weight: 600;
            }

            .auth-card a:hover {
                color: var(--accent-dark) !important;
            }

            .auth-card button[type="submit"] {
                padding: 11px 20px !important;
                background: var(--accent) !important;
                color: #ffffff !important;
                border: none !important;
                border-radius: 9px !important;
                font-size: 12.5px !important;
                font-weight: 700 !important;
                letter-spacing: .04em;
                text-transform: uppercase;
                cursor: pointer;
                box-shadow: 0 6px 16px rgba(22, 163, 74, .25);
                transition: .18s;
            }

            .auth-card button[type="submit"]:hover {
                background: var(--accent-dark) !important;
                transform: translateY(-1px);
            }

            .auth-card button[type="submit"]:focus {
                outline: none;
                box-shadow: 0 0 0 3px rgba(22, 163, 74, .25);
            }

            @media (max-width: 480px) {
                .auth-card {
                    padding: 22px 18px;
                }
            }
        </style>
    </head>
    <body class="antialiased">
        <div class="auth-shell">
            <div class="auth-box">
                <div class="auth-brand">
                    <a href="/" class="auth-logo-tile" aria-label="Lestari Kost">
                        <img
                            src="{{ asset('images/iconprofile.png') }}"
                            alt="Logo Lestari Kost"
                            class="auth-logo"
                        >
                    </a>

                    <div class="auth-brand-name">Lestari Kost</div>
                </div>

                <div class="auth-card">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
