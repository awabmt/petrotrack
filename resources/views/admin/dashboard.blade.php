@extends('layouts.dashboard')

@section('title', __('Admin Dashboard'))
@section('page-title', __('Admin Dashboard'))
@php $dashboardHomeRoute = 'admin.dashboard'; @endphp

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('styles')
<style>
    .admin-dash { font-family: var(--dash-font); }
    .dash-welcome {
        margin-bottom: 2.5rem;
        padding: 1.5rem 2rem;
        background: linear-gradient(135deg, var(--petro-white) 0%, #f8fafc 100%);
        border-radius: var(--radius-md);
        border: 1px solid rgba(30, 58, 95, 0.06);
        box-shadow: var(--shadow-sm);
    }
    .dash-welcome h2 {
        font-family: var(--dash-font);
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--petro-primary);
        margin: 0 0 0.4rem;
        letter-spacing: -0.02em;
    }
    .dash-welcome p {
        font-family: var(--dash-font);
        color: var(--petro-muted);
        font-size: 1rem;
        margin: 0;
    }
    .stat-cards {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
        gap: 1.75rem;
    }
    .stat-card {
        background: var(--petro-white);
        border-radius: var(--radius-md);
        padding: 1.75rem 2rem;
        box-shadow: var(--shadow-md);
        border: 1px solid rgba(30, 58, 95, 0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        text-decoration: none;
        color: inherit;
        display: block;
    }
    .stat-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--shadow-lg);
    }
    .stat-card .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: var(--radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        margin-bottom: 1.15rem;
    }
    .stat-card.stat-subscriptions .stat-icon { background: linear-gradient(135deg, rgba(232, 149, 46, 0.2) 0%, rgba(240, 169, 74, 0.15) 100%); }
    .stat-card.stat-deposits .stat-icon { background: linear-gradient(135deg, rgba(30, 58, 95, 0.12) 0%, rgba(21, 41, 66, 0.08) 100%); }
    .stat-card.stat-settlements .stat-icon { background: linear-gradient(135deg, rgba(21, 41, 66, 0.14) 0%, rgba(15, 31, 51, 0.1) 100%); }
    .stat-card.stat-station-requests .stat-icon { background: linear-gradient(135deg, rgba(232, 149, 46, 0.25) 0%, rgba(240, 169, 74, 0.18) 100%); }
    .stat-card .stat-value {
        font-family: var(--dash-font);
        font-size: 2.25rem;
        font-weight: 800;
        color: var(--petro-primary);
        margin-bottom: 0.3rem;
        line-height: 1.2;
        letter-spacing: -0.03em;
    }
    .stat-card .stat-label {
        font-family: var(--dash-font);
        font-size: 0.95rem;
        color: var(--petro-muted);
        margin-bottom: 1rem;
        font-weight: 600;
    }
    .stat-card .stat-link {
        font-family: var(--dash-font);
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--petro-accent);
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: color 0.2s;
    }
    .stat-card .stat-link:hover { color: var(--petro-primary-dark); }
    .dash-pending-alert {
        display: flex;
        align-items: flex-start;
        gap: 1.25rem;
        padding: 1.5rem 2rem;
        margin-bottom: 2rem;
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
        border: 2px solid #fcd34d;
        border-radius: var(--radius-md);
        box-shadow: 0 8px 32px rgba(245, 158, 11, 0.15);
    }
    .dash-pending-alert-icon { font-size: 2rem; flex-shrink: 0; }
    .dash-pending-alert-body { flex: 1; }
    .dash-pending-alert-body strong { display: block; font-family: var(--dash-font); font-size: 1.1rem; color: #92400e; margin-bottom: 0.4rem; font-weight: 800; }
    .dash-pending-alert-body p { margin: 0 0 0.85rem; font-family: var(--dash-font); font-size: 1rem; color: #78350f; }
    .dash-pending-alert-links { display: flex; flex-wrap: wrap; gap: 0.85rem; }
    .dash-pending-alert-links a {
        display: inline-block;
        padding: 0.6rem 1.2rem;
        border-radius: var(--radius-sm);
        font-family: var(--dash-font);
        font-weight: 700;
        font-size: 0.95rem;
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: #fff;
        text-decoration: none;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .dash-pending-alert-links a:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(245, 158, 11, 0.4); }
    .quick-links-card .btn { font-family: var(--dash-font); font-weight: 600; }
    @media (max-width: 768px) {
        .admin-dash { padding: 0; }
        .dash-welcome {
            padding: 1.25rem 1.25rem;
            margin-bottom: 1.5rem;
        }
        .dash-welcome h2 { font-size: 1.2rem; }
        .dash-welcome p { font-size: 0.9rem; }
        .stat-cards {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        .stat-card {
            padding: 1.35rem 1.5rem;
        }
        .stat-card .stat-value { font-size: 1.85rem; }
        .stat-card .stat-label { font-size: 0.9rem; }
        .dash-pending-alert {
            flex-direction: column;
            padding: 1.25rem 1.25rem;
            margin-bottom: 1.5rem;
        }
        .dash-pending-alert-links { flex-direction: column; }
        .dash-pending-alert-links a { width: 100%; text-align: center; }
        .quick-links-card div[style*="flex-wrap"] { gap: 0.5rem; }
        .quick-links-card .btn { width: 100%; justify-content: center; }
    }
    @media (max-width: 480px) {
        .dash-welcome h2 { font-size: 1.1rem; }
        .stat-card .stat-icon { width: 48px; height: 48px; font-size: 1.4rem; }
    }
</style>
@endsection

@section('content')
<div class="admin-dash">
<div class="dash-welcome">
    <h2>{{ __('Welcome back') }}, {{ auth()->user()->name }}</h2>
    <p>{{ __('Admin dashboard subtitle') }}</p>
</div>

@if($pendingSubscriptions > 0 || $pendingStationRequests > 0)
<div class="dash-pending-alert">
    <div class="dash-pending-alert-icon">🔔</div>
    <div class="dash-pending-alert-body">
        <strong>{{ __('Requests pending review') }}</strong>
        <p>{{ __('Review and approve or reject the following requests.') }}</p>
        <div class="dash-pending-alert-links">
            @if($pendingSubscriptions > 0)
            <a href="{{ route('admin.subscription-requests.index', ['status' => 'pending']) }}">{{ $pendingSubscriptions }} {{ __('Pending subscriptions') }}</a>
            @endif
            @if($pendingStationRequests > 0)
            <a href="{{ route('admin.station-requests.index', ['status' => 'pending']) }}">{{ $pendingStationRequests }} {{ __('Pending station requests') }}</a>
            @endif
        </div>
    </div>
</div>
@endif

<div class="stat-cards">
    <a href="{{ route('admin.subscription-requests.index') }}?status=pending" class="stat-card stat-subscriptions">
        <div class="stat-icon">📋</div>
        <div class="stat-value">{{ $pendingSubscriptions }}</div>
        <div class="stat-label">{{ __('Pending subscriptions') }}</div>
        <span class="stat-link">{{ __('View') }} →</span>
    </a>
    <a href="{{ route('admin.station-requests.index') }}?status=pending" class="stat-card stat-station-requests">
        <div class="stat-icon">⛽</div>
        <div class="stat-value">{{ $pendingStationRequests }}</div>
        <div class="stat-label">{{ __('Pending station requests') }}</div>
        <span class="stat-link">{{ __('View') }} →</span>
    </a>
    <a href="{{ route('admin.deposits.index') }}" class="stat-card stat-deposits">
        <div class="stat-icon">💰</div>
        <div class="stat-value">{{ $pendingDeposits }}</div>
        <div class="stat-label">{{ __('Pending deposits') }}</div>
        <span class="stat-link">{{ __('View') }} →</span>
    </a>
    <a href="{{ route('admin.settlements.index') }}" class="stat-card stat-settlements">
        <div class="stat-icon">📤</div>
        <div class="stat-value">{{ $pendingSettlements }}</div>
        <div class="stat-label">{{ __('Pending settlements') }}</div>
        <div class="stat-sub" style="font-size: 0.95rem; font-weight: 700; color: var(--petro-accent); margin-top: 0.25rem;">{{ number_format($pendingSettlementsAmount / 100) }} SDG</div>
        <span class="stat-link">{{ __('View') }} →</span>
    </a>
</div>

<div class="card quick-links-card" style="margin-top: 2.5rem;">
    <div class="card-header">{{ __('Quick links') }}</div>
    <p style="margin: 0; color: var(--petro-muted); font-size: 0.95rem;">
        {{ __('Use the sidebar to manage subscription requests, approve deposits, process settlements, manage plans, customers and stations.') }}
    </p>
    <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 1rem;">
        <a href="{{ route('admin.subscription-requests.index') }}" class="btn btn-primary">{{ __('Subscription requests') }}</a>
        <a href="{{ route('admin.station-requests.index') }}" class="btn btn-secondary">{{ __('Station requests') }}</a>
        <a href="{{ route('admin.deposits.index') }}" class="btn btn-secondary">{{ __('Deposits') }}</a>
        <a href="{{ route('admin.settlements.index') }}" class="btn btn-secondary">{{ __('Settlements') }}</a>
        <a href="{{ route('admin.plans.index') }}" class="btn btn-secondary">{{ __('Plans') }}</a>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">{{ __('Reports') }}</a>
        <a href="{{ route('admin.reports.stations') }}" class="btn btn-secondary">{{ __('Stations statement') }}</a>
        <a href="{{ route('admin.reports.customers') }}" class="btn btn-secondary">{{ __('Customers statement') }}</a>
    </div>
</div>
</div>
@endsection
