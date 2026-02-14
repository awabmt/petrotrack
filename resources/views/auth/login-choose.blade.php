@extends('layouts.app')

@section('title', __('Login') . ' – ' . __('messages.app_name'))

@section('styles')
<style>
    .login-choose-page { min-height: 60vh; padding: 2rem 0 4rem; }
    .login-choose-hero {
        background: linear-gradient(135deg, var(--petro-primary) 0%, var(--petro-primary-dark) 100%);
        color: #fff;
        padding: 2.5rem 1.5rem 3rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .login-choose-hero::before {
        content: '';
        position: absolute;
        top: -30%; right: -10%;
        width: 40%; height: 140%;
        background: radial-gradient(ellipse, rgba(232, 149, 46, 0.2) 0%, transparent 70%);
        pointer-events: none;
    }
    [dir="rtl"] .login-choose-hero::before { right: auto; left: -10%; }
    .login-choose-hero .container { position: relative; z-index: 1; }
    .login-choose-hero h1 { font-size: 1.85rem; font-weight: 800; margin: 0 0 0.5rem; letter-spacing: -0.02em; }
    .login-choose-hero p { margin: 0; opacity: 0.92; font-size: 1.05rem; max-width: 520px; margin-inline: auto; }
    .login-choose-hero .badge {
        display: inline-block;
        background: var(--petro-accent);
        color: var(--petro-primary-dark);
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.35rem 0.85rem;
        border-radius: 999px;
        margin-bottom: 1rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .login-choose-body {
        max-width: 480px;
        margin: 0 auto;
        padding: 0 1.5rem;
        margin-top: -1.5rem;
        position: relative;
        z-index: 2;
    }
    .login-choose-card {
        background: var(--petro-white);
        border-radius: 24px;
        box-shadow: 0 12px 48px rgba(30, 58, 95, 0.1), 0 4px 24px rgba(0,0,0,0.04);
        padding: 2rem 2.25rem;
        border: 1px solid rgba(30, 58, 95, 0.06);
    }
    .login-choose-card .form-head {
        margin-bottom: 1.5rem;
        padding-bottom: 1.25rem;
        border-bottom: 2px solid rgba(30, 58, 95, 0.08);
    }
    .login-choose-card .form-head h3 { font-size: 1.2rem; font-weight: 800; color: var(--petro-primary); margin: 0 0 0.35rem; }
    .login-choose-card .form-head p { font-size: 0.9rem; color: var(--petro-muted); margin: 0; }
    .login-choose-card .form-group { margin-bottom: 1.25rem; }
    .login-choose-card .form-group label {
        display: block;
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--petro-text);
        margin-bottom: 0.5rem;
    }
    .login-choose-card .form-control {
        width: 100%;
        padding: 0.85rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-family: 'Cairo', sans-serif;
        font-size: 1rem;
        background: var(--petro-white);
        color: var(--petro-text);
        cursor: pointer;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .login-choose-card .form-control:focus {
        outline: none;
        border-color: var(--petro-accent);
        box-shadow: 0 0 0 4px rgba(232, 149, 46, 0.12);
    }
    .login-choose-card .btn-continue {
        width: 100%;
        padding: 1rem 1.25rem;
        border-radius: 14px;
        font-family: inherit;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        border: none;
        background: linear-gradient(135deg, var(--petro-primary) 0%, var(--petro-primary-dark) 100%);
        color: var(--petro-white);
        margin-top: 0.5rem;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .login-choose-card .btn-continue:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(30, 58, 95, 0.3);
    }
    .login-choose-card .btn-continue:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }
    .login-choose-links {
        margin-top: 1.5rem;
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        justify-content: center;
    }
    .login-choose-links a {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1rem;
        border-radius: 12px;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        color: var(--petro-muted);
        background: #f1f5f9;
        transition: background 0.2s, color 0.2s;
    }
    .login-choose-links a:hover { background: #e2e8f0; color: var(--petro-primary); }
    .login-choose-footer {
        text-align: center;
        margin-top: 1.5rem;
        font-size: 0.9rem;
        color: var(--petro-muted);
    }
    .login-choose-footer a { color: var(--petro-accent); text-decoration: none; font-weight: 600; }
    .login-choose-footer a:hover { text-decoration: underline; }
    .login-choose-footer .sep { margin: 0 0.5rem; color: #cbd5e1; }
</style>
@endsection

@section('content')
<div class="login-choose-page">
    <section class="login-choose-hero">
        <div class="container">
            <span class="badge">{{ __('Login') }}</span>
            <h1>{{ __('Choose login type') }}</h1>
            <p>{{ __('Choose login type subtitle') }}</p>
        </div>
    </section>

    <div class="login-choose-body">
        <div class="login-choose-card">
            <div class="form-head">
                <h3>{{ __('Login as') }}</h3>
                <p>{{ __('Select your account type to go to the correct login page.') }}</p>
            </div>
            <form id="login-choose-form" method="GET" action="">
                <div class="form-group">
                    <label for="login_type">{{ __('Account type') }}</label>
                    <select id="login_type" name="login_type" class="form-control" required>
                        <option value="">{{ __('Select account type') }}</option>
                        <option value="admin">{{ __('Administration') }}</option>
                        <option value="customer">{{ __('Customer') }}</option>
                        <option value="station">{{ __('Station') }}</option>
                    </select>
                </div>
                <button type="submit" class="btn-continue" id="btn-continue" disabled>{{ __('Continue') }}</button>
            </form>
            <div class="login-choose-links">
                <a href="{{ route('login.admin') }}">🔐 {{ __('Admin login') }}</a>
                <a href="{{ route('login.customer') }}">🏢 {{ __('Customer login') }}</a>
                <a href="{{ route('login.station') }}">⛽ {{ __('Station login') }}</a>
            </div>
        </div>
        <p class="login-choose-footer">
            <a href="{{ url('/') }}">{{ __('Home') }}</a>
            <span class="sep">·</span>
            <a href="{{ route('register') }}">{{ __('Register') }}</a>
        </p>
    </div>
</div>
@push('scripts')
<script>
(function() {
    var form = document.getElementById('login-choose-form');
    var select = document.getElementById('login_type');
    var btn = document.getElementById('btn-continue');
    var routes = {
        admin: '{{ route('login.admin') }}',
        customer: '{{ route('login.customer') }}',
        station: '{{ route('login.station') }}'
    };
    select.addEventListener('change', function() {
        btn.disabled = !this.value;
    });
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        var v = select.value;
        if (routes[v]) window.location.href = routes[v];
    });
})();
</script>
@endpush
@endsection
