@extends('layouts.app')

@section('title', __('Admin access') . ' – ' . __('messages.app_name'))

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
    .auth-hero .container { position: relative; z-index: 1; }
    .auth-hero h1 { font-size: 1.85rem; font-weight: 800; margin: 0 0 0.5rem; }
    .auth-hero p { margin: 0; opacity: 0.92; font-size: 1.05rem; }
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
    }
    .auth-body { max-width: 440px; margin: 0 auto; padding: 0 1.5rem; margin-top: -1.5rem; position: relative; z-index: 2; }
    .auth-form-card {
        background: var(--petro-white);
        border-radius: 24px;
        box-shadow: 0 12px 48px rgba(30, 58, 95, 0.1);
        padding: 2rem 2.25rem;
        border: 1px solid rgba(30, 58, 95, 0.06);
    }
    .auth-form-card .form-head { margin-bottom: 1.5rem; padding-bottom: 1.25rem; border-bottom: 2px solid rgba(30, 58, 95, 0.08); }
    .auth-form-card .form-head h3 { font-size: 1.25rem; font-weight: 800; color: var(--petro-primary); margin: 0 0 0.35rem; }
    .auth-form-card .form-head p { font-size: 0.9rem; color: var(--petro-muted); margin: 0; }
    .auth-form-card .form-group { margin-bottom: 1.25rem; }
    .auth-form-card .form-group label { display: block; font-size: 0.9rem; font-weight: 600; color: var(--petro-text); margin-bottom: 0.45rem; }
    .auth-form-card .form-control {
        width: 100%;
        padding: 0.85rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-family: inherit;
        font-size: 0.95rem;
    }
    .auth-form-card .form-control:focus { outline: none; border-color: var(--petro-accent); box-shadow: 0 0 0 4px rgba(232, 149, 46, 0.12); }
    .auth-form-card .btn-submit {
        width: 100%;
        padding: 1rem;
        border-radius: 14px;
        font-family: inherit;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        border: none;
        background: linear-gradient(135deg, var(--petro-primary) 0%, var(--petro-primary-dark) 100%);
        color: var(--petro-white);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .auth-form-card .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 12px 28px rgba(30, 58, 95, 0.3); }
</style>
@endsection

@section('content')
<div class="auth-page">
    <section class="auth-hero">
        <div class="container">
            <span class="badge">{{ __('Admin access') }}</span>
            <h1>{{ __('Admin access') }}</h1>
            <p>{{ __('Admin access subtitle') }}</p>
        </div>
    </section>

    <div class="auth-body">
        <div class="auth-form-card">
            @if($errors->any())
                <div class="alert alert-danger" style="margin-bottom: 1.25rem;">
                    <ul style="margin:0; padding-inline-start:1.2rem;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif
            <div class="form-head">
                <h3>{{ __('Enter admin password') }}</h3>
                <p>{{ __('Admin access form hint') }}</p>
            </div>
            <form action="{{ route('admin.verify.submit') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="admin_password">{{ __('Admin access password') }}</label>
                    <input id="admin_password" type="password" name="admin_password" class="form-control" required autofocus placeholder="••••••••">
                </div>
                <button type="submit" class="btn-submit">{{ __('Access dashboard') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
