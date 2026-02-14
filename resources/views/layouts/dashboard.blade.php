<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="google-site-verification" content="MdarktQwnLyJYD03xK8TJozUsQjDklP6Zsfxx-HUXqE" />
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
            --sidebar-width: 280px;
            --navbar-height: 68px;
            --dash-font: 'Cairo', sans-serif;
            --radius-sm: 12px;
            --radius-md: 16px;
            --radius-lg: 20px;
            --shadow-sm: 0 2px 8px rgba(30, 58, 95, 0.06);
            --shadow-md: 0 8px 32px rgba(30, 58, 95, 0.08);
            --shadow-lg: 0 16px 48px rgba(30, 58, 95, 0.12);
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: var(--dash-font);
            margin: 0;
            background: var(--petro-light);
            color: var(--petro-text);
            min-height: 100vh;
            line-height: 1.5;
            overflow-x: hidden;
        }
        .dashboard-layout {
            display: flex;
            min-height: 100vh;
        }
        /* —— Sidebar —— */
        .sidebar {
            width: var(--sidebar-width);
            max-width: 85vw;
            background: linear-gradient(180deg, #0f1f33 0%, var(--petro-primary-dark) 40%, var(--petro-primary) 100%);
            color: rgba(255,255,255,0.92);
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            inset-inline-start: 0;
            z-index: 200;
            overflow: hidden;
            transition: transform 0.35s cubic-bezier(0.4,0,0.2,1), box-shadow 0.35s ease;
            box-shadow: 4px 0 24px rgba(0,0,0,0.08);
        }
        .sidebar .sidebar-inner {
            display: flex;
            flex-direction: column;
            height: 100%;
            min-height: 0;
        }
        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            min-height: var(--navbar-height);
            display: flex;
            align-items: center;
        }
        .sidebar-brand a {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #fff;
        }
        .sidebar-brand img {
            height: 48px;
            width: auto;
            margin-inline-end: 0.75rem;
            object-fit: contain;
        }
        .sidebar-brand .brand-text {
            font-family: var(--dash-font);
            font-weight: 800;
            font-size: 1.2rem;
            letter-spacing: -0.02em;
        }
        .sidebar-nav {
            padding: 1rem 0;
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            -webkit-overflow-scrolling: touch;
        }
        .sidebar-section {
            padding: 0 1rem;
            margin-bottom: 1rem;
        }
        .sidebar-section-title {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(255,255,255,0.5);
            padding: 0 1rem;
            margin-bottom: 0.5rem;
        }
        .sidebar a {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 0.8rem 1.15rem;
            margin: 0 0.75rem;
            border-radius: var(--radius-sm);
            color: rgba(255,255,255,0.88);
            text-decoration: none;
            font-family: var(--dash-font);
            font-weight: 600;
            font-size: 0.975rem;
            transition: all 0.25s ease;
        }
        .sidebar a:hover {
            background: rgba(255,255,255,0.12);
            color: #fff;
        }
        .sidebar a.active {
            background: linear-gradient(135deg, var(--petro-accent) 0%, #f0a94a 100%);
            color: var(--petro-primary-dark);
            box-shadow: 0 4px 12px rgba(232,149,46,0.35);
        }
        .sidebar a .icon {
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            opacity: 0.9;
        }
        .sidebar-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-footer a {
            margin: 0;
            padding: 0.5rem 0;
            font-size: 0.85rem;
            color: rgba(255,255,255,0.7);
        }
        .sidebar-footer a:hover { color: var(--petro-accent); background: transparent; }
        .sidebar-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border: none;
            border-radius: 12px;
            background: var(--petro-light);
            color: var(--petro-primary);
            cursor: pointer;
            font-size: 1.35rem;
            transition: background 0.2s;
        }
        .sidebar-toggle:hover { background: rgba(30, 58, 95, 0.1); }
        @media (max-width: 768px) {
            .sidebar-toggle { display: flex; flex-shrink: 0; }
        }
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 190;
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }
        .sidebar-overlay.show { display: block; opacity: 1; pointer-events: auto; }
        .sidebar-close-btn {
            display: none;
            position: absolute;
            top: 1rem;
            inset-inline-end: 1rem;
            width: 44px;
            height: 44px;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 12px;
            background: rgba(255,255,255,0.2);
            color: #fff;
            font-size: 1.5rem;
            cursor: pointer;
            z-index: 10;
            transition: background 0.2s;
        }
        .sidebar-close-btn:hover { background: rgba(255,255,255,0.3); }
        /* —— Main area —— */
        .main-wrap {
            flex: 1;
            margin-inline-start: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            height: var(--navbar-height);
            background: var(--petro-white);
            border-bottom: 1px solid rgba(30, 58, 95, 0.06);
            box-shadow: var(--shadow-sm);
            padding: 0 1rem 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .topbar .page-title {
            font-family: var(--dash-font);
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--petro-primary);
            margin: 0;
            flex: 1;
            min-width: 0;
        }
        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .topbar-lang {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        .topbar-lang a {
            padding: 0.35rem 0.6rem;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            color: var(--petro-muted);
            transition: background 0.2s, color 0.2s;
        }
        .topbar-lang a:hover { color: var(--petro-primary); background: var(--petro-light); }
        .topbar-lang a.active { color: var(--petro-accent); background: rgba(232, 149, 46, 0.12); }
        .topbar-notify {
            position: relative;
        }
        .topbar-notify .notify-btn {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: none;
            background: var(--petro-light);
            color: var(--petro-muted);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            transition: background 0.2s, color 0.2s;
        }
        .topbar-notify .notify-btn:hover { background: rgba(232, 149, 46, 0.15); color: var(--petro-accent); }
        .topbar-notify .notify-drop {
            position: absolute;
            top: 100%;
            inset-inline-end: 0;
            margin-top: 0.5rem;
            min-width: 280px;
            background: var(--petro-white);
            border-radius: 12px;
            box-shadow: 0 12px 40px rgba(30, 58, 95, 0.15);
            border: 1px solid rgba(30, 58, 95, 0.08);
            padding: 0.75rem;
            display: none;
            z-index: 200;
        }
        .topbar-notify.open .notify-drop { display: block; }
        .notify-drop h4 { margin: 0 0 0.5rem; font-size: 0.9rem; color: var(--petro-primary); }
        .notify-drop .empty { font-size: 0.85rem; color: var(--petro-muted); padding: 0.5rem 0; }
        .notify-drop .notify-list { list-style: none; margin: 0; padding: 0; }
        .notify-drop .notify-item { display: block; margin: 0; padding: 0; border: none; }
        .notify-drop .notify-item a {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 0.5rem;
            border-radius: 10px;
            color: var(--petro-text);
            text-decoration: none;
            font-size: 0.9rem;
            transition: background 0.2s;
        }
        .notify-drop .notify-item a:hover { background: var(--petro-light); color: var(--petro-primary); }
        .notify-drop .notify-item .notify-badge {
            flex-shrink: 0;
            min-width: 1.5rem;
            height: 1.5rem;
            padding: 0 0.4rem;
            border-radius: 999px;
            background: var(--petro-accent);
            color: var(--petro-primary-dark);
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .topbar-notify .notify-btn .notify-dot {
            position: absolute;
            top: 4px;
            inset-inline-end: 4px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #dc2626;
            border: 2px solid var(--petro-white);
            display: none;
        }
        .topbar-notify.has-notify .notify-btn .notify-dot { display: block; }
        .topbar-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .topbar-user .name {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--petro-text);
        }
        .topbar-user .btn-logout {
            padding: 0.4rem 0.9rem;
            border-radius: 10px;
            font-family: inherit;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid #e2e8f0;
            background: var(--petro-white);
            color: var(--petro-muted);
            text-decoration: none;
            transition: border-color 0.2s, color 0.2s;
        }
        .topbar-user .btn-logout:hover {
            border-color: var(--petro-accent);
            color: var(--petro-primary);
        }
        .main-content {
            flex: 1;
            padding: 2rem 1.75rem;
            overflow: auto;
        }
        .card {
            background: var(--petro-white);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-md);
            padding: 1.75rem 2rem;
            margin-bottom: 1.75rem;
            border: 1px solid rgba(30, 58, 95, 0.05);
            transition: box-shadow 0.25s ease, transform 0.2s ease;
        }
        .card:hover { box-shadow: var(--shadow-lg); }
        .card-header {
            font-family: var(--dash-font);
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--petro-primary);
            margin-bottom: 1rem;
            padding-bottom: 0.85rem;
            border-bottom: 2px solid rgba(30, 58, 95, 0.06);
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .btn-primary { background: var(--petro-primary); color: var(--petro-white); }
        .btn-accent { background: var(--petro-accent); color: var(--petro-white); }
        .btn-secondary { background: var(--petro-light); color: var(--petro-text); border: 1px solid rgba(30, 58, 95, 0.12); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.85rem 1rem; text-align: start; border-bottom: 1px solid #e9ecef; }
        th { background: var(--petro-light); font-weight: 600; font-size: 0.85rem; color: var(--petro-muted); text-transform: uppercase; letter-spacing: 0.03em; }
        tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: rgba(30, 58, 95, 0.02); }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.4rem; font-weight: 600; font-size: 0.9rem; color: var(--petro-text); }
        .form-control { width: 100%; padding: 0.65rem 0.9rem; border: 2px solid #e2e8f0; border-radius: 10px; font-family: inherit; font-size: 0.95rem; }
        .form-control:focus { outline: none; border-color: var(--petro-accent); }
        .alert { padding: 1rem 1.25rem; border-radius: 12px; margin-bottom: 1.25rem; font-size: 0.95rem; }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-danger { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .text-muted { color: var(--petro-muted); }
        .badge {
            display: inline-block;
            padding: 0.25rem 0.6rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-approved { background: #d1fae5; color: #065f46; }
        .badge-rejected { background: #fee2e2; color: #991b1b; }
        /* —— Global top alert (toast) —— */
        .global-alert-wrap {
            position: fixed;
            top: var(--navbar-height);
            left: var(--sidebar-width);
            right: 0;
            z-index: 90;
            padding: 0.75rem 1.5rem;
            pointer-events: none;
        }
        [dir="rtl"] .global-alert-wrap { left: 0; right: var(--sidebar-width); }
        @media (max-width: 768px) { .global-alert-wrap { left: 72px; } [dir="rtl"] .global-alert-wrap { right: 72px; } }
        .global-alert {
            max-width: 480px;
            margin-inline-start: auto;
            pointer-events: auto;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 1rem 1.25rem;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
            animation: slideIn 0.3s ease;
            transition: opacity 0.3s ease;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .global-alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .global-alert-danger { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .global-alert-warning { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
        .global-alert .alert-close {
            margin-inline-start: auto;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0.2rem;
            opacity: 0.7;
            font-size: 1.1rem;
            line-height: 1;
        }
        .global-alert .alert-close:hover { opacity: 1; }
        .global-alert .alert-body { flex: 1; font-size: 0.9rem; }
        .global-alert .alert-body ul { margin: 0.35rem 0 0; padding-inline-start: 1.2rem; }
        @media (max-width: 768px) {
            .sidebar {
                width: var(--sidebar-width);
                max-width: 85vw;
                box-shadow: 4px 0 24px rgba(0,0,0,0.2);
                transform: translateX(-100%);
            }
            [dir="rtl"] .sidebar { transform: translateX(100%); }
            .dashboard-layout.sidebar-open .sidebar { transform: translateX(0); }
            [dir="rtl"] .dashboard-layout.sidebar-open .sidebar { transform: translateX(0); }
            .main-wrap { margin-inline-start: 0 !important; }
            .global-alert-wrap { left: 0 !important; right: 0 !important; padding: 0.5rem 1rem !important; }
            [dir="rtl"] .global-alert-wrap { right: 0 !important; left: 0 !important; }
            .sidebar-close-btn { display: flex !important; }
            .topbar {
                padding: 0 0.75rem 0 1rem;
                min-height: 56px;
                height: auto;
                gap: 0.5rem;
            }
            .topbar .page-title {
                font-size: 1rem;
                flex: 1;
                min-width: 0;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }
            .topbar .sidebar-toggle { flex-shrink: 0; width: 40px; height: 40px; font-size: 1.2rem; }
            .topbar .topbar-actions { flex-shrink: 0; gap: 0.4rem; }
            .topbar-user .name {
                max-width: 90px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
                font-size: 0.8rem;
            }
            .topbar-user .btn-logout { padding: 0.35rem 0.6rem; font-size: 0.8rem; }
            .topbar-lang a { padding: 0.3rem 0.5rem; font-size: 0.75rem; }
            .topbar-notify .notify-btn { width: 36px; height: 36px; font-size: 1rem; }
            .main-content {
                padding: 1rem 1rem 2rem;
                overflow-x: hidden;
            }
            .card {
                padding: 1.25rem 1.25rem;
                margin-bottom: 1.25rem;
                border-radius: var(--radius-sm);
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            .card-header { font-size: 1rem; margin-bottom: 0.75rem; padding-bottom: 0.65rem; }
            .main-content .card > table { min-width: 480px; }
            .btn { padding: 0.5rem 0.85rem; font-size: 0.85rem; }
            table { font-size: 0.85rem; }
            th, td { padding: 0.6rem 0.75rem; }
        }
        .table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; margin: 0 -0.5rem; }
        .table-wrap table { min-width: 500px; }
        @media (max-width: 480px) {
            .topbar .page-title { font-size: 0.95rem; }
            .topbar-user .name { max-width: 60px; }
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
        @keyframes loader-spin { to { transform: rotate(360deg); } }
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
<body class="@yield('body-class', '')">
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

    <div class="dashboard-layout" id="dashboard-layout">
        <div class="sidebar-overlay" id="sidebar-overlay" aria-hidden="true"></div>
        <aside class="sidebar" id="sidebar" role="navigation">
            <button type="button" class="sidebar-close-btn" id="sidebar-close-btn" aria-label="{{ __('Close') }}" title="{{ __('Close') }}">×</button>
            <div class="sidebar-inner">
                <div class="sidebar-brand">
                    <a href="{{ isset($dashboardHomeRoute) ? route($dashboardHomeRoute) : url('/') }}">
                        <img src="{{ asset('images/Asset 9-8.png') }}" alt="{{ __('messages.app_name') }}">
                    </a>
                </div>
                <nav class="sidebar-nav">
                    @yield('sidebar')
                </nav>
                <div class="sidebar-footer">
                    <a href="{{ url('/') }}">← {{ __('Home') }}</a>
                </div>
            </div>
        </aside>
        <div class="main-wrap">
            <header class="topbar">
                <button type="button" class="sidebar-toggle" id="sidebar-toggle" aria-label="{{ __('Menu') }}" title="{{ __('Menu') }}">☰</button>
                <h1 class="page-title">@yield('page-title', __('Dashboard'))</h1>
                <div class="topbar-actions">
                    <div class="topbar-lang">
                        <a href="{{ route('locale.set', ['locale' => 'ar']) }}" class="{{ app()->getLocale() === 'ar' ? 'active' : '' }}">العربية</a>
                        <a href="{{ route('locale.set', ['locale' => 'en']) }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
                    </div>
                    <div class="topbar-notify {{ isset($adminNotificationCount) && $adminNotificationCount > 0 ? 'has-notify' : '' }}" id="notify-wrap">
                        <button type="button" class="notify-btn" id="notify-btn" title="{{ __('Notifications') }}">🔔<span class="notify-dot"></span></button>
                        <div class="notify-drop" id="notify-drop">
                            <h4>{{ __('Notifications') }}</h4>
                            @if(!empty($adminNotifications))
                                <ul class="notify-list">
                                    @foreach($adminNotifications as $item)
                                    <li class="notify-item">
                                        <a href="{{ $item['url'] }}">
                                            <span class="notify-badge">{{ $item['count'] }}</span>
                                            <span>{{ $item['text'] }}</span>
                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                            @else
                                <div class="empty">{{ __('No new notifications') }}</div>
                            @endif
                        </div>
                    </div>
                    <div class="topbar-user">
                        <span class="name">{{ auth()->user()->name ?? '' }}</span>
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;"> @csrf
                            <button type="submit" class="btn-logout">{{ __('Logout') }}</button>
                        </form>
                    </div>
                </div>
            </header>
            <div class="global-alert-wrap" id="global-alert-wrap">
                @if(session('success'))
                <div class="global-alert global-alert-success" data-auto-dismiss>
                    <div class="alert-body">{{ __(session('success'), [], 'ar') }}</div>
                    <button type="button" class="alert-close" aria-label="{{ __('Close') }}">&times;</button>
                </div>
                @endif
                @if(session('error'))
                <div class="global-alert global-alert-danger" data-auto-dismiss>
                    <div class="alert-body">{{ __(session('error'), [], 'ar') }}</div>
                    <button type="button" class="alert-close" aria-label="{{ __('Close') }}">&times;</button>
                </div>
                @endif
                @if($errors->any())
                <div class="global-alert global-alert-danger" data-auto-dismiss>
                    <div class="alert-body">
                        <strong>{{ __('Please fix the following:') }}</strong>
                        <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                    <button type="button" class="alert-close" aria-label="{{ __('Close') }}">&times;</button>
                </div>
                @endif
            </div>
            <main class="main-content">
                @yield('station-banner')
                @yield('content')
            </main>
        </div>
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
    var wrap = document.getElementById('notify-wrap');
    var btn = document.getElementById('notify-btn');
    var drop = document.getElementById('notify-drop');
    if (wrap && btn && drop) {
        btn.addEventListener('click', function() { wrap.classList.toggle('open'); });
        document.addEventListener('click', function(e) {
            if (wrap && !wrap.contains(e.target)) wrap.classList.remove('open');
        });
    }
    var alertWrap = document.getElementById('global-alert-wrap');
    if (alertWrap) {
        alertWrap.querySelectorAll('.alert-close').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var el = btn.closest('.global-alert');
                if (el) el.remove();
            });
        });
        alertWrap.querySelectorAll('[data-auto-dismiss]').forEach(function(el) {
            setTimeout(function() {
                if (el.parentNode) el.style.opacity = '0';
                setTimeout(function() { if (el.parentNode) el.remove(); }, 300);
            }, 6000);
        });
    }
})();
(function() {
    var layout = document.getElementById('dashboard-layout');
    var overlay = document.getElementById('sidebar-overlay');
    var toggle = document.getElementById('sidebar-toggle');
    var closeBtn = document.getElementById('sidebar-close-btn');

    function isMobile() { return window.innerWidth <= 768; }
    function isOpen() { return layout && layout.classList.contains('sidebar-open'); }
    function closeSidebar() {
        if (!layout) return;
        layout.classList.remove('sidebar-open');
        if (overlay) overlay.classList.remove('show');
        document.body.style.overflow = '';
    }
    function openSidebar() {
        if (!layout) return;
        layout.classList.add('sidebar-open');
        if (overlay) overlay.classList.add('show');
        if (isMobile()) document.body.style.overflow = 'hidden';
    }

    if (toggle) toggle.addEventListener('click', function() {
        if (isOpen()) closeSidebar(); else openSidebar();
    });
    if (overlay) overlay.addEventListener('click', closeSidebar);
    if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
    var sidebarNav = layout && layout.querySelector('.sidebar-nav');
    if (sidebarNav) sidebarNav.querySelectorAll('a').forEach(function(a) { a.addEventListener('click', closeSidebar); });

    window.addEventListener('resize', function() {
        if (!layout) return;
        if (!isMobile()) closeSidebar();
    });
})();
</script>
@stack('scripts')
</body>
</html>
