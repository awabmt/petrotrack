<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="google-site-verification" content="MdarktQwnLyJYD03xK8TJozUsQjDklP6Zsfxx-HUXqE" />
    <meta name="description" content="{{ __('Home meta description') }}">
    <title>@yield('title', __('messages.app_name'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --petro-primary: #1e3a5f;
            --petro-primary-dark: #152942;
            --petro-accent: #e8952e;
            --petro-accent-light: #f0a94a;
            --petro-light: #f8fafc;
            --petro-white: #ffffff;
            --petro-text: #1a2d3d;
            --petro-muted: #64748b;
            --radius: 12px;
            --radius-lg: 20px;
            --shadow: 0 4px 24px rgba(30, 58, 95, 0.08);
            --shadow-lg: 0 12px 40px rgba(30, 58, 95, 0.12);
            --nav-height: 72px;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: 'Cairo', sans-serif;
            margin: 0;
            background: var(--petro-white);
            color: var(--petro-text);
            min-height: 100vh;
            line-height: 1.6;
            padding-top: var(--nav-height);
        }

        /* ——— شريط التنقل العلوي ——— */
        .site-nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: var(--nav-height);
            z-index: 300;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(30, 58, 95, 0.08);
            box-shadow: 0 2px 20px rgba(30, 58, 95, 0.06);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            padding: 0;
            transition: box-shadow 0.25s ease;
        }
        .site-nav .nav-container {
            max-width: 1140px;
            width: 100%;
            margin: 0 auto;
            padding: 0 1.5rem;
        }
        .site-nav .nav-wrap { display: flex; align-items: center; justify-content: space-between; width: 100%; }
        .site-nav.scrolled { box-shadow: 0 4px 28px rgba(30, 58, 95, 0.1); }
        .nav-brand {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: var(--petro-primary);
            font-weight: 800;
            font-size: 1.2rem;
            letter-spacing: -0.02em;
        }
        .nav-brand img { height: 58px; width: auto; margin-inline-end: 0.6rem; object-fit: contain; }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        .nav-links a {
            padding: 0.5rem 1rem;
            border-radius: 10px;
            color: var(--petro-text);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: color 0.2s, background 0.2s;
        }
        .nav-links a:hover { color: var(--petro-primary); background: var(--petro-light); }
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .nav-lang {
            display: flex;
            gap: 0.25rem;
        }
        .nav-lang a {
            padding: 0.4rem 0.7rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            color: var(--petro-muted);
            transition: background 0.2s, color 0.2s;
        }
        .nav-lang a:hover { color: var(--petro-primary); background: var(--petro-light); }
        .nav-lang a.active { color: var(--petro-accent); background: rgba(232, 149, 46, 0.12); }
        .nav-actions .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.55rem 1.15rem;
            border-radius: 10px;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .nav-actions .btn:hover { transform: translateY(-1px); }
        .nav-actions .btn-accent {
            background: linear-gradient(135deg, var(--petro-accent) 0%, var(--petro-accent-light) 100%);
            color: var(--petro-primary-dark);
            box-shadow: 0 4px 14px rgba(232, 149, 46, 0.35);
        }
        .nav-actions .btn-accent:hover { box-shadow: 0 6px 20px rgba(232, 149, 46, 0.45); }
        .nav-actions .btn-outline {
            background: transparent;
            color: var(--petro-primary);
            border: 2px solid var(--petro-primary);
        }
        .nav-actions .btn-outline:hover { background: var(--petro-primary); color: var(--petro-white); }

        /* هامبرجر للجوال */
        .nav-toggle {
            display: none;
            width: 44px;
            height: 44px;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 10px;
            background: var(--petro-light);
            color: var(--petro-primary);
            cursor: pointer;
            font-size: 1.4rem;
            transition: background 0.2s;
        }
        .nav-toggle:hover { background: rgba(30, 58, 95, 0.1); }
        .nav-dropdown {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: var(--petro-white);
            border-bottom: 1px solid rgba(30, 58, 95, 0.08);
            box-shadow: 0 12px 32px rgba(30, 58, 95, 0.12);
            padding: 1rem 1.5rem;
            flex-direction: column;
            gap: 0.25rem;
            z-index: 299;
        }
        .nav-dropdown.show { display: flex !important; }
        .nav-dropdown a {
            padding: 0.85rem 1rem;
            border-radius: 10px;
            color: var(--petro-text);
            text-decoration: none;
            font-weight: 600;
            transition: background 0.2s, color 0.2s;
        }
        .nav-dropdown a:hover { background: var(--petro-light); color: var(--petro-primary); }
        .nav-dropdown .btn { width: 100%; justify-content: center; margin-top: 0.5rem; }
        .nav-dropdown .nav-lang-wrap { margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid #eee; }
        .nav-dropdown .nav-lang { justify-content: flex-start; }

        @media (max-width: 992px) {
            .nav-links, .nav-actions .btn { display: none; }
            .nav-toggle { display: flex; }
            .nav-actions .nav-lang { display: none; }
        }
        @media (min-width: 993px) {
            .nav-dropdown { display: none !important; }
        }

        /* المحتوى والقدم */
        .app-main { min-height: calc(100vh - var(--nav-height)); display: flex; flex-direction: column; }
        main { flex: 1; }
        .container { max-width: 1140px; margin: 0 auto; padding: 0 1.5rem; }
        .container-wide { max-width: 1280px; margin: 0 auto; padding: 0 1.5rem; }
        .card {
            background: var(--petro-white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            padding: 1.75rem;
            margin-bottom: 1.25rem;
            border: 1px solid rgba(30, 58, 95, 0.05);
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.6rem 1.35rem;
            border-radius: 10px;
            font-family: inherit;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.12); }
        .btn-primary { background: var(--petro-primary); color: var(--petro-white); }
        .btn-accent { background: linear-gradient(135deg, var(--petro-accent) 0%, var(--petro-accent-light) 100%); color: var(--petro-primary-dark); }
        .btn-accent:hover { filter: brightness(1.05); }
        .btn-outline { background: transparent; color: var(--petro-primary); border: 2px solid var(--petro-primary); }
        .btn-outline:hover { background: var(--petro-primary); color: var(--petro-white); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.75rem; text-align: start; border-bottom: 1px solid #e9ecef; }
        th { background: var(--petro-light); font-weight: 600; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.35rem; font-weight: 600; font-size: 0.9rem; color: var(--petro-text); }
        .form-control {
            width: 100%;
            padding: 0.65rem 0.85rem;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-family: inherit;
            font-size: 0.95rem;
            transition: border-color 0.2s;
        }
        .form-control:focus { outline: none; border-color: var(--petro-accent); box-shadow: 0 0 0 3px rgba(232, 149, 46, 0.15); }
        .alert { padding: 1rem 1.25rem; border-radius: 12px; margin-bottom: 1rem; }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-danger { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-warning { background: #fffbeb; color: #92400e; }
        .text-muted { color: var(--petro-muted); }

        .site-footer {
            background: linear-gradient(180deg, var(--petro-primary-dark) 0%, #0d1929 100%);
            color: var(--petro-white);
            padding: 3.5rem 1.5rem 2rem;
            margin-top: auto;
        }
        .site-footer a { color: rgba(255,255,255,0.9); text-decoration: none; transition: color 0.2s; }
        .site-footer a:hover { color: var(--petro-accent); }
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2.5rem;
            max-width: 1100px;
            margin: 0 auto;
        }
        .footer-brand img { height: 52px; width: auto; opacity: 0.95; }
        .footer-brand p { margin: 0.75rem 0 0; font-size: 0.9rem; opacity: 0.85; }
        .footer-grid h4 { margin: 0 0 1rem; font-size: 1rem; font-weight: 700; letter-spacing: 0.02em; }
        .footer-grid p { margin: 0.35rem 0; font-size: 0.9rem; opacity: 0.9; }
        .footer-bottom {
            text-align: center;
            margin-top: 2.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.12);
            font-size: 0.85rem;
            opacity: 0.8;
        }
        /* ——— شاشة التحميل ——— */
        #app-loader {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(160deg, #0d1929 0%, var(--petro-primary-dark) 50%, var(--petro-primary) 100%);
            transition: opacity 0.6s ease, visibility 0.6s ease;
        }
        #app-loader.hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }
        .loader-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2rem;
        }
        .loader-logo-wrap {
            position: relative;
            width: 140px;
            height: 140px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .loader-ring {
            position: absolute;
            inset: -8px;
            border: 3px solid transparent;
            border-top-color: var(--petro-accent);
            border-right-color: rgba(232, 149, 46, 0.4);
            border-radius: 50%;
            animation: loader-spin 1.2s linear infinite;
        }
        .loader-ring:nth-child(2) {
            inset: -16px;
            border-top-color: transparent;
            border-bottom-color: var(--petro-accent-light);
            border-left-color: rgba(240, 169, 74, 0.3);
            animation-duration: 1.8s;
            animation-direction: reverse;
        }
        .loader-logo {
            position: relative;
            z-index: 1;
            width: 100px;
            height: auto;
            max-height: 100px;
            object-fit: contain;
            animation: loader-pulse 1.5s ease-in-out infinite;
            filter: drop-shadow(0 4px 20px rgba(0,0,0,0.3));
        }
        @keyframes loader-spin {
            to { transform: rotate(360deg); }
        }
        @keyframes loader-pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.08); opacity: 0.95; }
        }
        .loader-dots {
            display: flex;
            gap: 0.5rem;
            align-items: center;
            justify-content: center;
        }
        .loader-dots span {
            width: 8px;
            height: 8px;
            background: var(--petro-accent);
            border-radius: 50%;
            animation: loader-bounce 1.4s ease-in-out infinite both;
            box-shadow: 0 0 12px rgba(232, 149, 46, 0.6);
        }
        .loader-dots span:nth-child(1) { animation-delay: 0s; }
        .loader-dots span:nth-child(2) { animation-delay: 0.2s; }
        .loader-dots span:nth-child(3) { animation-delay: 0.4s; }
        @keyframes loader-bounce {
            0%, 80%, 100% { transform: scale(0.6); opacity: 0.6; }
            40% { transform: scale(1.2); opacity: 1; }
        }
        .loader-text {
            color: rgba(255,255,255,0.85);
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
        }
        @yield('styles')
    </style>
</head>
<body>
    <div id="app-loader" aria-hidden="false" aria-label="{{ __('Loading') }}">
        <div class="loader-content">
            <div class="loader-logo-wrap">
                <span class="loader-ring" aria-hidden="true"></span>
                <span class="loader-ring" aria-hidden="true"></span>
                <img src="{{ asset('images/Asset 9-8.png') }}" alt="" class="loader-logo" width="100" height="100">
            </div>
            <div class="loader-dots">
                <span></span><span></span><span></span>
            </div>
            <span class="loader-text">{{ __('messages.app_name') }}</span>
        </div>
    </div>

    <header class="site-nav" id="site-nav">
        <div class="nav-container">
        <div class="nav-wrap">
            <a href="{{ url('/') }}" class="nav-brand">
                <img src="{{ asset('images/logo.png') }}" alt="{{ __('messages.app_name') }}">
            </a>

            <nav class="nav-links">
                <a href="{{ url('/') }}">{{ __('Home') }}</a>
                <a href="{{ route('plans') }}">{{ __('Plans') }}</a>
                <a href="{{ route('faq') }}">{{ __('FAQ') }}</a>
                <a href="{{ route('contact') }}">{{ __('Contact') }}</a>
            </nav>

            <div class="nav-actions">
                <div class="nav-lang">
                    <a href="{{ route('locale.set', ['locale' => 'ar']) }}" class="{{ app()->getLocale() === 'ar' ? 'active' : '' }}">العربية</a>
                    <a href="{{ route('locale.set', ['locale' => 'en']) }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
                </div>
                <a href="{{ route('subscription.request') }}" class="btn btn-accent">✨ {{ __('Subscribe') }}</a>
                <a href="{{ route('login') }}" class="btn btn-outline">🔐 {{ __('Login') }}</a>
                <button type="button" class="nav-toggle" id="nav-toggle" aria-label="{{ __('Menu') }}" aria-expanded="false">☰</button>
            </div>
        </div>
        </div>

        <div class="nav-dropdown" id="nav-dropdown" aria-hidden="true">
            <a href="{{ url('/') }}">{{ __('Home') }}</a>
            <a href="{{ route('plans') }}">{{ __('Plans') }}</a>
            <a href="{{ route('faq') }}">{{ __('FAQ') }}</a>
            <a href="{{ route('contact') }}">{{ __('Contact') }}</a>
            <a href="{{ route('subscription.request') }}" class="btn btn-accent">✨ {{ __('Subscribe') }}</a>
            <a href="{{ route('login') }}" class="btn btn-outline">🔐 {{ __('Login') }}</a>
            <div class="nav-lang-wrap">
                <div class="nav-lang">
                    <a href="{{ route('locale.set', ['locale' => 'ar']) }}" class="{{ app()->getLocale() === 'ar' ? 'active' : '' }}">العربية</a>
                    <a href="{{ route('locale.set', ['locale' => 'en']) }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
                </div>
            </div>
        </div>
    </header>

    <div class="app-main">
        <main>
            @if(session('success'))
                <div class="container" style="padding-top:1.25rem;"><div class="alert alert-success">{{ __(session('success'), [], 'ar') }}</div></div>
            @endif
            @if(session('error'))
                <div class="container" style="padding-top:1.25rem;"><div class="alert alert-danger">{{ __(session('error'), [], 'ar') }}</div></div>
            @endif
            @if($errors->any())
                <div class="container" style="padding-top:1.25rem;">
                    <div class="alert alert-danger">
                        <ul style="margin:0; padding-inline-start:1.2rem;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                </div>
            @endif
            @yield('content')
        </main>
        @hasSection('footer')
            @yield('footer')
        @else
            <footer class="site-footer">
                <div class="footer-grid">
                    <div class="footer-brand">
                        <img src="{{ asset('images/Asset 9-8.png') }}" alt="{{ __('messages.app_name') }}">
                        <p>{{ __('Smart Fuel Management – Sudan') }}</p>
                    </div>
                    <div>
                        <h4>{{ __('Quick links') }}</h4>
                        <p><a href="{{ url('/') }}">{{ __('Home') }}</a></p>
                        <p><a href="{{ route('plans') }}">{{ __('Plans') }}</a></p>
                        <p><a href="{{ route('subscription.request') }}">{{ __('Subscribe') }}</a></p>
                        <p><a href="{{ route('subscription.request') }}?tab=station">{{ __('Register as station') }}</a></p>
                        <p><a href="{{ route('subscription.status') }}">{{ __('Check request status') }}</a></p>
                        <p><a href="{{ route('faq') }}">{{ __('FAQ') }}</a></p>
                        <p><a href="{{ route('contact') }}">{{ __('Contact') }}</a></p>
                    </div>
                    <div>
                        <h4>{{ __('Legal') }}</h4>
                        <p><a href="{{ route('privacy') }}">{{ __('Privacy Policy') }}</a></p>
                        <p><a href="{{ route('terms') }}">{{ __('Terms of Service') }}</a></p>
                    </div>
                </div>
                <p class="footer-bottom">© {{ date('Y') }} {{ __('messages.app_name') }}. {{ __('All rights reserved.') }}</p>
            </footer>
        @endif
    </div>

    <script>
(function() {
    var loader = document.getElementById('app-loader');
    var loaderMinTime = 1200;
    var loaderStart = Date.now();
    function hideLoader() {
        if (!loader) return;
        var elapsed = Date.now() - loaderStart;
        var wait = Math.max(0, loaderMinTime - elapsed);
        setTimeout(function() {
            loader.classList.add('hidden');
            loader.setAttribute('aria-hidden', 'true');
            setTimeout(function() {
                if (loader.parentNode) loader.parentNode.removeChild(loader);
            }, 650);
        }, wait);
    }
    if (document.readyState === 'complete') hideLoader();
    else window.addEventListener('load', hideLoader);
})();
(function() {
    var nav = document.getElementById('site-nav');
    var toggle = document.getElementById('nav-toggle');
    var dropdown = document.getElementById('nav-dropdown');
    function isOpen() { return dropdown && dropdown.classList.contains('show'); }
    function closeMenu() {
        if (dropdown) dropdown.classList.remove('show');
        if (toggle) { toggle.setAttribute('aria-expanded', 'false'); toggle.setAttribute('aria-label', '{{ __("Menu") }}'); }
        if (dropdown) dropdown.setAttribute('aria-hidden', 'true');
    }
    function openMenu() {
        if (dropdown) { dropdown.classList.add('show'); dropdown.setAttribute('aria-hidden', 'false'); }
        if (toggle) toggle.setAttribute('aria-expanded', 'true');
    }
    if (toggle && dropdown) {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (isOpen()) closeMenu();
            else openMenu();
        });
        document.addEventListener('click', function(e) {
            if (!isOpen()) return;
            if (nav && nav.contains(e.target)) return;
            closeMenu();
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && isOpen()) closeMenu();
        });
    }
    if (nav) {
        window.addEventListener('scroll', function() {
            nav.classList.toggle('scrolled', window.scrollY > 20);
        });
    }
})();
    </script>
    @stack('scripts')
</body>
</html>
