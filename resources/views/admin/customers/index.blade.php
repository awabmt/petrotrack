@extends('layouts.dashboard')

@section('title', __('Customers'))
@section('page-title', __('Customers'))
@php $dashboardHomeRoute = 'admin.dashboard'; @endphp

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('styles')
<style>
    .customers-page { max-width: 1100px; margin: 0 auto; }
    .customers-hero {
        background: linear-gradient(135deg, var(--petro-primary) 0%, #2a4a6f 100%);
        border-radius: 20px;
        padding: 1.75rem 2rem;
        margin-bottom: 1.75rem;
        color: #fff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(30, 58, 95, 0.2);
    }
    .customers-hero::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -10%;
        width: 50%;
        height: 160%;
        background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 65%);
        pointer-events: none;
    }
    .customers-hero-inner {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        position: relative;
        z-index: 1;
    }
    .customers-hero h1 {
        font-size: 1.6rem;
        font-weight: 800;
        margin: 0;
        letter-spacing: -0.02em;
        line-height: 1.3;
    }
    .customers-hero .subtitle {
        font-size: 0.95rem;
        opacity: 0.9;
        margin-top: 0.35rem;
    }
    .customers-hero .stat-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.65rem 1.35rem;
        background: rgba(255,255,255,0.18);
        border: 1px solid rgba(255,255,255,0.25);
        border-radius: 14px;
        font-size: 1.25rem;
        font-weight: 800;
    }
    .customers-hero .stat-badge .stat-label {
        font-size: 0.8rem;
        font-weight: 600;
        opacity: 0.9;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .customers-card {
        background: var(--petro-white);
        border-radius: 20px;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.08);
        border: 1px solid rgba(30, 58, 95, 0.06);
        overflow: hidden;
    }
    .customers-toolbar {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        background: #fafbfc;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 1rem;
    }
    .customers-toolbar .search-form {
        position: relative;
        flex: 1;
        min-width: 260px;
        max-width: 400px;
    }
    .customers-toolbar .search-form input {
        width: 100%;
        padding: 0.7rem 1rem 0.7rem 2.75rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-family: inherit;
        font-size: 0.95rem;
        background: #fff;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .customers-toolbar .search-form input:focus {
        outline: none;
        border-color: var(--petro-accent);
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.15);
    }
    .customers-toolbar .search-form .search-icon {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        inset-inline-start: 1rem;
        font-size: 1.1rem;
        opacity: 0.5;
        pointer-events: none;
    }
    [dir="rtl"] .customers-toolbar .search-form input { padding-inline-start: 1rem; padding-inline-end: 2.75rem; }
    [dir="rtl"] .customers-toolbar .search-form .search-icon { inset-inline-start: auto; inset-inline-end: 1rem; }
    .customers-toolbar .result-count {
        font-size: 0.9rem;
        color: var(--petro-muted);
        font-weight: 500;
    }

    .customers-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .customers-table {
        width: 100%;
        border-collapse: collapse;
    }
    .customers-table th {
        padding: 1rem 1.35rem;
        text-align: start;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--petro-muted);
        background: #f8fafc;
        border-bottom: 2px solid #e2e8f0;
    }
    .customers-table td {
        padding: 1rem 1.35rem;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.9rem;
        color: var(--petro-text);
        vertical-align: middle;
    }
    .customers-table tbody tr {
        transition: background 0.15s ease;
    }
    .customers-table tbody tr:hover {
        background: rgba(30, 58, 95, 0.03);
    }
    .customers-table tbody tr:last-child td { border-bottom: none; }
    .customers-table .col-code {
        font-family: ui-monospace, 'SF Mono', monospace;
        font-weight: 700;
        font-size: 0.95rem;
        color: var(--petro-primary);
        letter-spacing: 0.02em;
    }
    .customers-table .col-name {
        font-weight: 600;
        color: var(--petro-text);
    }
    .customers-table .col-name .name-ar {
        font-size: 0.85rem;
        color: var(--petro-muted);
        margin-top: 0.2rem;
        font-weight: 500;
    }
    .customers-table .col-type .type-badge {
        display: inline-block;
        padding: 0.3rem 0.7rem;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: capitalize;
    }
    .customers-table .col-type .type-individual { background: #e0f2fe; color: #0369a1; }
    .customers-table .col-type .type-company { background: #e0e7ff; color: #4338ca; }
    .customers-table .col-type .type-government { background: #fef3c7; color: #92400e; }
    .customers-table .col-vehicles {
        font-weight: 700;
        color: var(--petro-primary);
    }
    .customers-table .col-plan {
        font-size: 0.85rem;
        color: var(--petro-text);
        font-weight: 500;
    }
    .customers-table .col-status .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.35rem 0.75rem;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    .customers-table .col-status .status-pill .dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }
    .customers-table .col-status .status-active { background: #d1fae5; color: #065f46; }
    .customers-table .col-status .status-active .dot { background: #059669; }
    .customers-table .col-status .status-inactive { background: #f1f5f9; color: #64748b; }
    .customers-table .col-status .status-inactive .dot { background: #94a3b8; }
    .customers-table .col-actions .btn-view {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        background: var(--petro-primary);
        color: #fff;
        border: none;
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.2s;
    }
    .customers-table .col-actions .btn-view:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(30, 58, 95, 0.25);
        color: #fff;
    }

    .customers-empty {
        text-align: center;
        padding: 3.5rem 2rem;
        color: var(--petro-muted);
    }
    .customers-empty .empty-icon {
        font-size: 3.5rem;
        margin-bottom: 1rem;
        opacity: 0.4;
        line-height: 1;
    }
    .customers-empty .empty-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--petro-text);
        margin-bottom: 0.35rem;
    }
    .customers-empty p { margin: 0; font-size: 0.95rem; }

    .customers-footer {
        padding: 1rem 1.5rem;
        border-top: 1px solid #f1f5f9;
        background: #fafbfc;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }
    .customers-footer .pagination-wrap {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.25rem;
    }
    .customers-footer nav ul { display: flex; flex-wrap: wrap; gap: 0.25rem; list-style: none; margin: 0; padding: 0; justify-content: center; }
    .customers-footer nav li { display: inline-block; }
    .customers-footer nav a,
    .customers-footer nav span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 2.25rem;
        height: 2.25rem;
        padding: 0 0.5rem;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        color: var(--petro-text);
        background: #fff;
        border: 1px solid #e2e8f0;
        transition: background 0.2s, color 0.2s, border-color 0.2s;
    }
    .customers-footer nav a:hover { background: var(--petro-light); color: var(--petro-primary); border-color: rgba(30, 58, 95, 0.15); }
    .customers-footer nav span.current { background: var(--petro-primary); color: #fff; border-color: var(--petro-primary); }
    .customers-footer nav span.disabled { opacity: 0.5; pointer-events: none; cursor: default; }
    .customers-footer .showing {
        font-size: 0.9rem;
        color: var(--petro-muted);
    }

    @media (max-width: 768px) {
        .customers-page { margin: 0 -0.5rem; }
        .customers-hero { padding: 1.25rem 1.25rem; margin-bottom: 1.25rem; border-radius: 16px; }
        .customers-hero h1 { font-size: 1.3rem; }
        .customers-hero-inner { flex-direction: column; align-items: flex-start; gap: 1rem; }
        .customers-toolbar { padding: 1rem; flex-direction: column; align-items: stretch; }
        .customers-toolbar .search-form { max-width: none; min-width: 0; }
        .customers-table th, .customers-table td { padding: 0.65rem 0.75rem; font-size: 0.8rem; }
        .customers-table .col-email, .customers-table .col-phone { max-width: 120px; overflow: hidden; text-overflow: ellipsis; }
        .customers-table .col-actions .btn-view { padding: 0.4rem 0.7rem; font-size: 0.8rem; }
    }
    @media (max-width: 640px) {
        .customers-table .th-email, .customers-table .td-email,
        .customers-table .th-phone, .customers-table .td-phone { display: none; }
    }
</style>
@endsection

@section('content')
<div class="customers-page">
    <header class="customers-hero">
        <div class="customers-hero-inner">
            <div>
                <h1>{{ __('Customers') }}</h1>
                <p class="subtitle">{{ __('Organization and company accounts with active subscriptions.') }}</p>
            </div>
            <div class="stat-badge">
                <div>
                    <div class="stat-value">{{ $customers->total() }}</div>
                    <div class="stat-label">{{ __('Total') }}</div>
                </div>
            </div>
        </div>
    </header>

    <div class="customers-card">
        <div class="customers-toolbar">
            <form method="GET" action="{{ request()->url() }}" class="search-form" id="customers-search-form">
                <span class="search-icon" aria-hidden="true">🔍</span>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Search by name, code or email…') }}" aria-label="{{ __('Search') }}">
            </form>
            @if(request('q'))
            <span class="result-count">{{ __('Search results') }}: {{ $customers->total() }}</span>
            @endif
        </div>
        <div class="customers-table-wrap">
            @if($customers->isEmpty())
            <div class="customers-empty">
                <div class="empty-icon">🏢</div>
                <div class="empty-title">{{ __('No customers found.') }}</div>
                <p>{{ request('q') ? __('Try a different search term.') : __('No organization is registered yet.') }}</p>
            </div>
            @else
            <table class="customers-table">
                <thead>
                    <tr>
                        <th>{{ __('Code') }}</th>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Type') }}</th>
                        <th class="th-email">{{ __('Email') }}</th>
                        <th class="th-phone">{{ __('Phone') }}</th>
                        <th>{{ __('Vehicles') }}</th>
                        <th>{{ __('Plan') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $c)
                    <tr>
                        <td class="col-code">{{ $c->company_code ?? '–' }}</td>
                        <td class="col-name">
                            <div>{{ $c->name ?? '–' }}</div>
                            @if($c->name_ar)<div class="name-ar">{{ $c->name_ar }}</div>@endif
                        </td>
                        <td class="col-type">
                            @if($c->type)
                            <span class="type-badge type-{{ $c->type }}">{{ __(ucfirst($c->type)) }}</span>
                            @else
                            – 
                            @endif
                        </td>
                        <td class="col-email td-email">{{ $c->email ?? '–' }}</td>
                        <td class="td-phone">{{ $c->phone ?? '–' }}</td>
                        <td class="col-vehicles">{{ $c->vehicles_count ?? 0 }}</td>
                        <td class="col-plan">
                            @if($c->activeSubscription && $c->activeSubscription->plan)
                                {{ app()->getLocale() === 'ar' && $c->activeSubscription->plan->name_ar ? $c->activeSubscription->plan->name_ar : $c->activeSubscription->plan->name }}
                            @else
                                –
                            @endif
                        </td>
                        <td class="col-status">
                            @if($c->is_active)
                            <span class="status-pill status-active"><span class="dot"></span>{{ __('Active') }}</span>
                            @else
                            <span class="status-pill status-inactive"><span class="dot"></span>{{ __('Inactive') }}</span>
                            @endif
                        </td>
                        <td class="col-actions">
                            <a href="{{ route('admin.customers.show', $c) }}" class="btn-view">{{ __('View') }}</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
        @if($customers->hasPages() || $customers->total() > 0)
        <div class="customers-footer">
            <div class="showing">
                @if($customers->total() > 0)
                {{ __('Showing') }} {{ $customers->firstItem() }}–{{ $customers->lastItem() }} {{ __('of') }} {{ number_format($customers->total()) }}
                @endif
            </div>
            @if($customers->hasPages())
            <div class="pagination-wrap">
                {{ $customers->withQueryString()->links() }}
            </div>
            @endif
        </div>
        @endif
    </div>
</div>
@endsection
