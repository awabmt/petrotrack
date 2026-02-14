@extends('layouts.app')

@section('title', __('Login') . ' – ' . __('messages.app_name'))

@section('styles')
<style>
    .auth-page { min-height: 60vh; padding-bottom: 4rem; }
    .auth-hero {
        background: linear-gradient(135deg, var(--petro-primary) 0%, var(--petro-primary-dark) 100%);
        color: #fff;
        padding: 2.5rem 1.5rem 3rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .auth-hero::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -10%;
        width: 40%;
        height: 140%;
        background: radial-gradient(ellipse, rgba(232, 149, 46, 0.2) 0%, transparent 70%);
        pointer-events: none;
    }
    .auth-hero::after {
        content: '';
        position: absolute;
        bottom: -20%;
        left: -5%;
        width: 30%;
        height: 80%;
        background: radial-gradient(ellipse, rgba(255,255,255,0.06) 0%, transparent 70%);
        pointer-events: none;
    }
    [dir="rtl"] .auth-hero::before { right: auto; left: -10%; }
    [dir="rtl"] .auth-hero::after { left: auto; right: -5%; }
    .auth-hero .container { position: relative; z-index: 1; }
    .auth-hero h1 {
        font-size: 1.85rem;
        font-weight: 800;
        margin: 0 0 0.5rem;
        letter-spacing: -0.02em;
    }
    .auth-hero p {
        margin: 0;
        opacity: 0.92;
        font-size: 1.05rem;
        max-width: 520px;
        margin-inline: auto;
    }
    .auth-hero .badge {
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
    .auth-body {
        max-width: 480px;
        margin: 0 auto;
        padding: 0 1.5rem;
        margin-top: -1.5rem;
        position: relative;
        z-index: 2;
    }
    .auth-form-card {
        background: var(--petro-white);
        border-radius: 24px;
        box-shadow: 0 12px 48px rgba(30, 58, 95, 0.1), 0 4px 24px rgba(0,0,0,0.04);
        padding: 2rem 2.25rem;
        border: 1px solid rgba(30, 58, 95, 0.06);
    }
    .auth-form-card .form-head {
        margin-bottom: 1.75rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid rgba(30, 58, 95, 0.08);
    }
    .auth-form-card .form-head h3 {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--petro-primary);
        margin: 0 0 0.35rem;
    }
    .auth-form-card .form-head p {
        font-size: 0.9rem;
        color: var(--petro-muted);
        margin: 0;
    }
    .auth-form-card .form-group { margin-bottom: 1.1rem; }
    .auth-form-card .form-group label {
        display: block;
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--petro-text);
        margin-bottom: 0.45rem;
    }
    .auth-form-card .form-control {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-family: inherit;
        font-size: 0.95rem;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .auth-form-card .form-control:focus {
        outline: none;
        border-color: var(--petro-accent);
        box-shadow: 0 0 0 4px rgba(232, 149, 46, 0.12);
    }
    .auth-form-card .checkbox-wrap {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        cursor: pointer;
    }
    .auth-form-card .checkbox-wrap input {
        width: 1.15rem;
        height: 1.15rem;
        accent-color: var(--petro-accent);
    }
    .auth-form-card .btn-submit {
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
    .auth-form-card .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(30, 58, 95, 0.3);
    }
    .auth-form-card .form-hint {
        font-size: 0.8rem;
        color: var(--petro-muted);
        margin-top: 1rem;
        line-height: 1.5;
    }
    .auth-form-card .field-hint {
        display: block;
        font-size: 0.75rem;
        color: var(--petro-muted);
        margin-top: 0.35rem;
    }
    .auth-footer-links {
        text-align: center;
        margin-top: 1.5rem;
        font-size: 0.9rem;
        color: var(--petro-muted);
    }
    .auth-footer-links a {
        color: var(--petro-accent);
        text-decoration: none;
        font-weight: 600;
    }
    .auth-footer-links a:hover { text-decoration: underline; }
    .auth-footer-links .sep { margin: 0 0.5rem; color: #cbd5e1; }
</style>
@endsection

@section('content')
<div class="auth-page">
    <section class="auth-hero">
        <div class="container">
            <span class="badge">{{ __('Login') }}</span>
            <h1>{{ __('Login') }}</h1>
            <p>{{ __('Login subtitle') }}</p>
        </div>
    </section>

    <div class="auth-body">
        <div class="auth-form-card">
            @if(session('success'))
                <div class="alert alert-success" style="margin-bottom: 1.25rem;">{{ __(session('success'), [], 'ar') }}</div>
            @endif
            <div class="form-head">
                <h3>{{ __('Enter your account') }}</h3>
                <p>{{ __('Login subtitle') }}</p>
            </div>
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="company_code">{{ __('Company code') }}</label>
                    <input id="company_code" type="text" name="company_code" class="form-control" value="{{ old('company_code') }}" placeholder="1234" autocomplete="organization-title">
                    <span class="field-hint">{{ __('Required for company accounts. Leave empty for admin.') }}</span>
                </div>
                <div class="form-group">
                    <label for="email">{{ __('Email') }}</label>
                    <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="name@example.com">
                </div>
                <div class="form-group">
                    <label for="password">{{ __('Password') }}</label>
                    <input id="password" type="password" name="password" class="form-control" required placeholder="••••••••">
                </div>
                <div class="form-group">
                    <label for="station_code">{{ __('Station code') }}</label>
                    <input id="station_code" type="text" name="station_code" class="form-control" value="{{ old('station_code') }}" placeholder="ST001">
                    <span class="field-hint">{{ __('Required for station accounts only. Leave empty otherwise.') }}</span>
                </div>
                <div class="form-group">
                    <label class="checkbox-wrap">
                        <input type="checkbox" name="remember">
                        <span>{{ __('Remember me') }}</span>
                    </label>
                </div>
                <button type="submit" class="btn-submit">{{ __('Login') }}</button>
            </form>
            <p class="form-hint">{{ __('Company login: enter company code, email and password. Station login: enter station code, email and password. Admin: leave both codes empty.') }}</p>
        </div>
        <p class="auth-footer-links">
            <a href="{{ url('/') }}">{{ __('Home') }}</a>
            <span class="sep">·</span>
            <a href="{{ route('register') }}">{{ __('Register') }}</a>
        </p>
    </div>
</div>
@endsection
