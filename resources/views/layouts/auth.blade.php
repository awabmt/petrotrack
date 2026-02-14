<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="google-site-verification" content="MdarktQwnLyJYD03xK8TJozUsQjDklP6Zsfxx-HUXqE" />
    <title>@yield('title', __('Login'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --petro-primary: #1e3a5f;
            --petro-primary-dark: #152942;
            --petro-accent: #e8952e;
            --petro-accent-light: #f0a94a;
            --petro-accent-rgb: 232, 149, 46;
            --petro-light: #f5f7fa;
            --petro-white: #ffffff;
            --petro-text: #1a2d3d;
            --petro-muted: #5a6c7d;
            --radius: 16px;
            --radius-sm: 12px;
            --shadow: 0 8px 40px rgba(30, 58, 95, 0.08);
            --shadow-lg: 0 24px 56px rgba(30, 58, 95, 0.12);
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: 'Cairo', sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(160deg, #f8fafc 0%, #eef2f7 40%, #e8ecf2 100%);
            color: var(--petro-text);
            padding: 2rem 1rem;
            position: relative;
            overflow-x: hidden;
        }
        body::before {
            content: '';
            position: fixed;
            top: -50%;
            inset-inline-end: -30%;
            width: 80%;
            height: 120%;
            background: radial-gradient(ellipse, rgba(30, 58, 95, 0.06) 0%, transparent 70%);
            pointer-events: none;
        }
        body::after {
            content: '';
            position: fixed;
            bottom: -30%;
            inset-inline-start: -20%;
            width: 60%;
            height: 80%;
            background: radial-gradient(ellipse, rgba(232, 149, 46, 0.06) 0%, transparent 70%);
            pointer-events: none;
        }
        .auth-wrap {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
        }
        .auth-logo {
            text-align: center;
            margin-bottom: 2rem;
        }
        .auth-logo a {
            display: inline-block;
            transition: transform 0.2s, opacity 0.2s;
        }
        .auth-logo a:hover {
            transform: scale(1.02);
            opacity: 0.95;
        }
        .auth-logo img {
            max-height: 96px;
            width: auto;
            display: block;
        }
        .auth-card {
            background: var(--petro-white);
            border-radius: 24px;
            box-shadow: var(--shadow);
            padding: 2.25rem 2rem;
            border: 1px solid rgba(30, 58, 95, 0.06);
            transition: box-shadow 0.3s;
        }
        .auth-card:hover {
            box-shadow: var(--shadow-lg);
        }
        .auth-card h1 {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--petro-primary);
            margin: 0 0 0.35rem;
            letter-spacing: -0.02em;
        }
        .auth-card .subtitle {
            color: var(--petro-muted);
            font-size: 0.95rem;
            margin-bottom: 1.75rem;
            line-height: 1.5;
        }
        .form-group {
            margin-bottom: 1.2rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.45rem;
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--petro-text);
        }
        .form-control {
            width: 100%;
            padding: 0.85rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: var(--radius-sm);
            font-family: inherit;
            font-size: 0.95rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control::placeholder {
            color: #94a3b8;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--petro-accent);
            box-shadow: 0 0 0 4px rgba(var(--petro-accent-rgb), 0.12);
        }
        .btn-auth {
            width: 100%;
            padding: 0.95rem 1.25rem;
            border-radius: var(--radius-sm);
            font-family: inherit;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            border: none;
            background: linear-gradient(135deg, var(--petro-primary) 0%, var(--petro-primary-dark) 100%);
            color: var(--petro-white);
            transition: transform 0.2s, box-shadow 0.2s, opacity 0.2s;
            margin-top: 0.25rem;
        }
        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(30, 58, 95, 0.3);
        }
        .btn-auth:active {
            transform: translateY(0);
        }
        .auth-footer {
            text-align: center;
            margin-top: 1.75rem;
            font-size: 0.9rem;
            color: var(--petro-muted);
        }
        .auth-footer a {
            color: var(--petro-accent);
            text-decoration: none;
            font-weight: 700;
            transition: color 0.2s;
        }
        .auth-footer a:hover {
            color: var(--petro-primary);
        }
        .auth-footer .sep {
            margin: 0 0.5rem;
            color: #cbd5e1;
        }
        .alert {
            padding: 1rem 1.15rem;
            border-radius: var(--radius-sm);
            margin-bottom: 1.25rem;
            font-size: 0.9rem;
            line-height: 1.5;
        }
        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        .checkbox-wrap {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            cursor: pointer;
        }
        .checkbox-wrap input {
            width: 1.15rem;
            height: 1.15rem;
            accent-color: var(--petro-accent);
            cursor: pointer;
        }
        .form-hint {
            font-size: 0.8rem;
            color: var(--petro-muted);
            margin-top: 0.35rem;
        }
        .password-requirements {
            font-size: 0.8rem;
            color: var(--petro-muted);
            margin-top: 0.35rem;
            padding-inline-start: 1.1rem;
        }
        .auth-lang-bar {
            position: fixed;
            top: 1rem;
            inset-inline-end: 1rem;
            z-index: 100;
            display: flex;
            gap: 0.5rem;
        }
        .auth-lang {
            padding: 0.5rem 1rem;
            border-radius: var(--radius-sm);
            font-size: 0.9rem;
            font-weight: 700;
            text-decoration: none;
            color: var(--petro-muted);
            background: var(--petro-white);
            box-shadow: 0 2px 12px rgba(30, 58, 95, 0.1);
            transition: all 0.2s;
        }
        .auth-lang:hover { color: var(--petro-primary); background: var(--petro-light); }
        .auth-lang.active { color: var(--petro-accent); background: rgba(232, 149, 46, 0.12); }
        @yield('styles')
    </style>
    @yield('head')
</head>
<body>
    <div class="auth-lang-bar">
        <a href="{{ route('locale.set', ['locale' => 'ar']) }}" class="auth-lang {{ app()->getLocale() === 'ar' ? 'active' : '' }}">العربية</a>
        <a href="{{ route('locale.set', ['locale' => 'en']) }}" class="auth-lang {{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
    </div>
    <div class="auth-wrap">
        <div class="auth-logo">
            <a href="{{ url('/') }}">
                <img src="{{ asset('images/Asset 9-8.png') }}" alt="{{ __('messages.app_name') }}">
            </a>
        </div>
        <div class="auth-card">
            @if(session('success'))
                <div class="alert alert-success">{{ __(session('success'), [], 'ar') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0" style="padding-inline-start: 1.2rem; margin: 0;">@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
                </div>
            @endif
            @yield('auth-content')
        </div>
        <div class="auth-footer">
            @yield('auth-footer')
        </div>
    </div>
    @stack('scripts')
</body>
</html>
