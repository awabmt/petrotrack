@extends('layouts.customer-dashboard')

@section('title', __('Settings'))
@section('page-title', __('Settings'))
@php $dashboardHomeRoute = 'customer.dashboard'; @endphp

@section('sidebar')
    @include('customer.partials.sidebar')
@endsection

@section('page-styles')
<style>
    /* Brand colors from Petrotrack logo */
    :root {
        --petrotrack-blue: #2E3489;
        --petrotrack-teal: #445058;
    }
    .settings-page { max-width: 960px; margin: 0 auto; }
    /* Hero with brand colors */
    .settings-hero {
        background: linear-gradient(135deg, var(--petrotrack-blue) 0%, var(--petrotrack-teal) 100%);
        border-radius: 24px;
        padding: 2rem 2.25rem;
        margin-bottom: 2rem;
        color: #fff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(46, 52, 137, 0.35);
    }
    .settings-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 60%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 65%);
        pointer-events: none;
    }
    .settings-hero-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        position: relative;
        z-index: 1;
    }
    @media (max-width: 640px) { .settings-hero-inner { flex-direction: column; align-items: flex-start; } }
    .settings-hero-text h1 { font-size: 1.75rem; font-weight: 800; margin: 0 0 0.35rem; }
    .settings-hero-text .subtitle { font-size: 0.95rem; opacity: 0.9; margin: 0; }
    .settings-hero .hero-logo {
        height: 56px;
        width: auto;
        flex-shrink: 0;
        filter: brightness(0) invert(1);
        opacity: 0.9;
    }
    /* Profile card */
    .profile-card {
        background: var(--petro-white);
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
        transition: box-shadow 0.25s ease;
    }
    .profile-card:hover { box-shadow: 0 12px 40px rgba(30, 58, 95, 0.1); }
    .profile-header {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        margin-bottom: 1.75rem;
        padding-bottom: 1.25rem;
        border-bottom: 2px solid rgba(30, 58, 95, 0.08);
    }
    .profile-avatar {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--petrotrack-blue) 0%, var(--petrotrack-teal) 100%);
        color: #fff;
        font-size: 1.75rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .profile-header-text h2 { font-size: 1.15rem; font-weight: 700; color: var(--petro-primary); margin: 0 0 0.25rem; }
    .profile-header-text .desc { font-size: 0.9rem; color: var(--petro-muted); margin: 0; }
    .profile-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }
    @media (max-width: 640px) { .profile-grid { grid-template-columns: 1fr; } }
    .profile-item .label { font-size: 0.75rem; font-weight: 600; color: var(--petro-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.35rem; }
    .profile-item .value { font-size: 1rem; font-weight: 600; color: var(--petro-text); }
    .profile-item .value.code { font-family: ui-monospace, monospace; font-size: 1.15rem; color: var(--petrotrack-blue); letter-spacing: 0.08em; }
    .profile-item .hint { font-size: 0.8rem; color: var(--petro-muted); margin-top: 0.25rem; }
    .code-copy-wrap {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    .code-copy-wrap .code-value {
        font-family: ui-monospace, monospace;
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--petrotrack-blue);
        padding: 0.5rem 1rem;
        background: rgba(46, 52, 137, 0.08);
        border-radius: 12px;
        letter-spacing: 0.1em;
    }
    .btn-copy {
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        border: none;
        cursor: pointer;
        background: var(--petrotrack-blue);
        color: #fff;
        transition: transform 0.15s, box-shadow 0.2s;
    }
    .btn-copy:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(46, 52, 137, 0.3); }
    .btn-copy.copied { background: #059669; }
    /* Plan card */
    .plan-card {
        background: linear-gradient(135deg, rgba(46, 52, 137, 0.95) 0%, rgba(68, 80, 88, 0.95) 100%);
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 1.5rem;
        color: #fff;
        box-shadow: 0 12px 40px rgba(46, 52, 137, 0.25);
    }
    .plan-card h2 { font-size: 1.1rem; font-weight: 700; margin: 0 0 0.5rem; opacity: 0.9; }
    .plan-card .plan-name { font-size: 1.5rem; font-weight: 800; margin: 0 0 0.5rem; }
    .plan-card .plan-end { font-size: 0.9rem; opacity: 0.85; margin: 0; }
    .plan-empty {
        background: var(--petro-white);
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px dashed rgba(30, 58, 95, 0.15);
        text-align: center;
        color: var(--petro-muted);
    }
    .plan-empty p { margin: 0 0 0.75rem; }
    /* Fueling section — تصميم احترافي */
    .fueling-section {
        background: var(--petro-white);
        border-radius: 20px;
        padding: 2rem 2.25rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
    }
    .fueling-section-title {
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--petrotrack-blue);
        margin: 0 0 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }
    .fueling-section-title .icon { font-size: 1.4rem; opacity: 0.9; }
    .fueling-section-title .fueling-info-icon {
        font-size: 1rem;
        font-weight: 600;
        color: var(--petro-muted);
        cursor: help;
        opacity: 0.7;
    }
    .fueling-section-title .fueling-info-icon:hover { opacity: 1; color: var(--petrotrack-blue); }
    .fueling-section-desc { font-size: 0.9rem; color: var(--petro-muted); margin: 0 0 1.75rem; line-height: 1.55; }
    .fueling-cards { display: grid; gap: 1.5rem; }
    .fueling-card {
        background: var(--petro-white);
        border-radius: 16px;
        padding: 0;
        border: 1px solid rgba(46, 52, 137, 0.1);
        box-shadow: 0 2px 12px rgba(46, 52, 137, 0.04);
        overflow: hidden;
        transition: box-shadow 0.25s ease, border-color 0.2s ease;
    }
    .fueling-card:hover {
        box-shadow: 0 8px 28px rgba(46, 52, 137, 0.08);
        border-color: rgba(46, 52, 137, 0.18);
    }
    .fueling-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        padding: 1.25rem 1.5rem;
        background: linear-gradient(135deg, rgba(46, 52, 137, 0.04) 0%, rgba(68, 80, 88, 0.03) 100%);
        border-inline-start: 4px solid var(--petrotrack-blue);
    }
    .fueling-card-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--petrotrack-blue);
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }
    .fueling-card-title .plate {
        font-family: ui-monospace, monospace;
        letter-spacing: 0.08em;
        padding: 0.35rem 0.75rem;
        background: rgba(46, 52, 137, 0.1);
        border-radius: 8px;
    }
    .fueling-card-title .model { font-size: 0.9rem; font-weight: 500; color: var(--petro-muted); }
    .btn-edit-vehicle {
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        background: var(--petrotrack-blue);
        color: #fff;
        transition: transform 0.15s, box-shadow 0.2s;
    }
    .btn-edit-vehicle:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(46, 52, 137, 0.3); color: #fff; }
    .fueling-card-body {
        padding: 1.5rem 1.5rem 1.75rem;
    }
    .fueling-limits-display {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    @media (max-width: 640px) { .fueling-limits-display { grid-template-columns: 1fr; } }
    .fueling-limits-display .limit-item {
        padding: 0.85rem 1rem;
        background: #f8fafc;
        border-radius: 12px;
        border: 1px solid rgba(46, 52, 137, 0.06);
    }
    .fueling-limits-display .limit-item .limit-label { font-size: 0.75rem; font-weight: 600; color: var(--petro-muted); text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 0.35rem; }
    .fueling-limits-display .limit-item .limit-value { font-size: 1.1rem; font-weight: 700; color: var(--petro-text); }
    .fueling-limits-display .limit-item .limit-value.unset { color: var(--petro-muted); font-weight: 500; }
    .fueling-form {
        display: grid;
        grid-template-columns: repeat(4, 1fr) auto;
        gap: 1rem;
        align-items: end;
    }
    @media (max-width: 768px) { .fueling-form { grid-template-columns: 1fr 1fr auto; } }
    @media (max-width: 480px) { .fueling-form { grid-template-columns: 1fr; } }
    .fueling-form .form-group { margin: 0; }
    .fueling-form .form-group label {
        display: block;
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--petro-muted);
        margin-bottom: 0.4rem;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }
    .fueling-form .form-control {
        width: 100%;
        padding: 0.7rem 0.9rem;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.95rem;
        font-weight: 600;
    }
    .fueling-form .form-control:focus { outline: none; border-color: var(--petrotrack-blue); }
    .fueling-form .form-hint { font-size: 0.7rem; color: var(--petro-muted); margin-top: 0.25rem; }
    .fueling-form .btn-save {
        padding: 0.7rem 1.5rem;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.9rem;
        border: none;
        cursor: pointer;
        background: var(--petrotrack-blue);
        color: #fff;
        transition: transform 0.15s, box-shadow 0.2s;
    }
    .fueling-form .btn-save:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(46, 52, 137, 0.35); }
    .fueling-empty {
        text-align: center;
        padding: 3rem 2rem;
        color: var(--petro-muted);
        font-size: 0.95rem;
    }
    .fueling-empty .icon { font-size: 3.5rem; margin-bottom: 1rem; opacity: 0.4; }
    .fueling-empty p { margin: 0; }
    .fueling-empty a {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        margin-top: 1.25rem;
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-weight: 600;
        text-decoration: none;
        background: linear-gradient(135deg, var(--petrotrack-blue) 0%, var(--petrotrack-teal) 100%);
        color: #fff;
        transition: transform 0.15s, box-shadow 0.2s;
    }
    .fueling-empty a:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(46, 52, 137, 0.3); }
</style>
@endsection

@section('content')
<div class="settings-page">
    <header class="settings-hero">
        <div class="settings-hero-inner">
            <div class="settings-hero-text">
                <h1>{{ __('Settings') }}</h1>
                <p class="subtitle">{{ __('Manage your account and vehicle fueling limits.') }}</p>
            </div>
            <img src="{{ asset('images/Asset 9-8.png') }}" alt="{{ __('messages.app_name') }}" class="hero-logo">
        </div>
    </header>

    <section class="profile-card">
        <div class="profile-header">
            <div class="profile-avatar">{{ mb_substr($user->name ?? 'U', 0, 1) }}</div>
            <div class="profile-header-text">
                <h2>{{ __('Account & login') }}</h2>
                <p class="desc">{{ __('Your login code and profile details.') }}</p>
            </div>
        </div>
        <div class="profile-grid">
            <div class="profile-item" style="grid-column: 1 / -1;">
                <div class="label">{{ __('Company code') }}</div>
                <div class="code-copy-wrap">
                    <span class="code-value" id="company-code">{{ $org->company_code ?? '–' }}</span>
                    <button type="button" class="btn-copy" id="btn-copy" data-copy="{{ $org->company_code ?? '' }}">{{ __('Copy') }}</button>
                </div>
                <p class="hint">{{ __('Use this code to log in with your email and password.') }}</p>
            </div>
            <div class="profile-item">
                <div class="label">{{ __('Organization') }}</div>
                <div class="value">{{ $org->name ?? '–' }} @if($org->name_ar)<span class="text-muted">({{ $org->name_ar }})</span>@endif</div>
            </div>
            <div class="profile-item">
                <div class="label">{{ __('Email') }}</div>
                <div class="value">{{ $user->email }}</div>
            </div>
            <div class="profile-item">
                <div class="label">{{ __('Name') }}</div>
                <div class="value">{{ $user->name ?? '–' }} @if($user->name_ar ?? null)<span class="text-muted">({{ $user->name_ar }})</span>@endif</div>
            </div>
        </div>
    </section>

    @if($plan)
    <section class="plan-card">
        <h2>{{ __('Your plan') }}</h2>
        <div class="plan-name">{{ app()->getLocale() === 'ar' && $plan->name_ar ? $plan->name_ar : $plan->name }}</div>
        @if($subscription && $subscription->ends_at)
        <p class="plan-end">{{ __('Subscription ends') }}: {{ $subscription->ends_at->format('Y-m-d') }}</p>
        @endif
    </section>
    @else
    <section class="plan-empty">
        <h2 style="font-size:1.1rem;color:var(--petro-primary);margin:0 0 0.5rem;">{{ __('Your plan') }}</h2>
        <p>{{ __('No active subscription. Contact support to activate your plan.') }}</p>
    </section>
    @endif

    <section class="report-section" style="background:var(--petro-white);border-radius:20px;padding:1.75rem 2rem;margin-bottom:1.5rem;box-shadow:0 4px 24px rgba(30,58,95,0.06);">
        <h2 class="fueling-section-title" style="margin-bottom:0.75rem;"><span>📈</span> {{ __('Reports & stations') }}</h2>
        <p style="font-size:0.9rem;color:var(--petro-muted);margin:0 0 1rem;">{{ __('View spending reports and fueling stations.') }}</p>
        <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
            <a href="{{ route('customer.reports.index') }}" class="btn-edit-vehicle" style="background:var(--petrotrack-blue);color:#fff;border:none;">{{ __('Spending reports') }}</a>
            <a href="{{ route('customer.stations.index') }}" class="btn-edit-vehicle">{{ __('Stations list') }}</a>
        </div>
    </section>

    <section class="fueling-section">
        <h2 class="fueling-section-title">
            <span>⛽</span> {{ __('Vehicle fueling plans') }}
            <span class="fueling-info-icon" title="{{ __('0 = no limit') }}" aria-label="{{ __('0 = no limit') }}">ⓘ</span>
        </h2>
        <p class="fueling-section-desc">{{ __('Set daily, monthly and per-transaction limits (SDG) for each vehicle. Leave 0 for no limit.') }}</p>

        @if($vehicles->isEmpty())
        <div class="fueling-empty">
            <div class="icon">🚗</div>
            <p>{{ __('No vehicles yet.') }}</p>
            <a href="{{ route('customer.vehicles.create') }}">+ {{ __('Add vehicle') }}</a>
        </div>
        @else
        <div class="fueling-cards">
            @foreach($vehicles as $v)
            <div class="fueling-card">
                <div class="fueling-card-header">
                    <div class="fueling-card-title">
                        <span class="plate">{{ $v->plate }}</span>
                        @if($v->brand || $v->model)<span class="model">{{ trim(($v->brand ?? '') . ' ' . ($v->model ?? '')) }}</span>@endif
                    </div>
                    <a href="{{ route('customer.vehicles.edit', $v) }}" class="btn-edit-vehicle">{{ __('Full edit') }}</a>
                </div>
                <div class="fueling-card-body">
                <div class="fueling-limits-display">
                    <div class="limit-item">
                        <div class="limit-label">{{ __('Daily limit (SDG)') }}</div>
                        <div class="limit-value {{ !$v->daily_limit ? 'unset' : '' }}">{{ $v->daily_limit ? number_format($v->daily_limit) : __('No limit') }}</div>
                    </div>
                    <div class="limit-item">
                        <div class="limit-label">{{ __('Monthly limit (SDG)') }}</div>
                        <div class="limit-value {{ !$v->monthly_limit ? 'unset' : '' }}">{{ $v->monthly_limit ? number_format($v->monthly_limit) : __('No limit') }}</div>
                    </div>
                    <div class="limit-item">
                        <div class="limit-label">{{ __('Per transaction limit (SDG)') }}</div>
                        <div class="limit-value {{ !$v->per_transaction_limit ? 'unset' : '' }}">{{ $v->per_transaction_limit ? number_format($v->per_transaction_limit) : __('No limit') }}</div>
                    </div>
                </div>
                <form action="{{ route('customer.settings.vehicles.fueling-plan.update', $v) }}" method="POST" class="fueling-form">
                    @csrf
                    @method('PUT')
                    @if(session('fueling_plan_vehicle_id') == $v->id && $errors->any())
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <p class="form-error" style="font-size:0.85rem; color:#dc2626; margin:0;">{{ $errors->first() }}</p>
                    </div>
                    @endif
                    <div class="form-group">
                        <label for="daily_limit_{{ $v->id }}">{{ __('Daily limit (SDG)') }}</label>
                        <input type="number" id="daily_limit_{{ $v->id }}" name="daily_limit" class="form-control" min="0" value="{{ session('fueling_plan_vehicle_id') == $v->id ? old('daily_limit', $v->daily_limit) : $v->daily_limit }}" placeholder="0">
                    </div>
                    <div class="form-group">
                        <label for="monthly_limit_{{ $v->id }}">{{ __('Monthly limit (SDG)') }}</label>
                        <input type="number" id="monthly_limit_{{ $v->id }}" name="monthly_limit" class="form-control" min="0" value="{{ session('fueling_plan_vehicle_id') == $v->id ? old('monthly_limit', $v->monthly_limit) : $v->monthly_limit }}" placeholder="0">
                    </div>
                    <div class="form-group">
                        <label for="per_transaction_limit_{{ $v->id }}">{{ __('Per transaction limit (SDG)') }}</label>
                        <input type="number" id="per_transaction_limit_{{ $v->id }}" name="per_transaction_limit" class="form-control" min="0" value="{{ session('fueling_plan_vehicle_id') == $v->id ? old('per_transaction_limit', $v->per_transaction_limit) : $v->per_transaction_limit }}" placeholder="0">
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn-save">{{ __('Save limits') }}</button>
                    </div>
                </form>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </section>
</div>

<script>
(function() {
    var btn = document.getElementById('btn-copy');
    var codeEl = document.getElementById('company-code');
    if (!btn || !codeEl) return;
    var copyText = btn.getAttribute('data-copy') || codeEl.textContent;
    if (!copyText || copyText === '–') return;
    btn.addEventListener('click', function() {
        navigator.clipboard.writeText(copyText).then(function() {
            btn.textContent = '{{ __("Copied!") }}';
            btn.classList.add('copied');
            setTimeout(function() {
                btn.textContent = '{{ __("Copy") }}';
                btn.classList.remove('copied');
            }, 2000);
        });
    });
})();
</script>
@endsection
