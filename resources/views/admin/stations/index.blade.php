@extends('layouts.dashboard')

@section('title', __('Stations'))
@section('page-title', __('Stations'))
@php $dashboardHomeRoute = 'admin.dashboard'; @endphp

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('styles')
<style>
    .stations-page { max-width: 1100px; margin: 0 auto; }
    .stations-hero {
        background: linear-gradient(135deg, var(--petro-primary) 0%, #2a4a6f 100%);
        border-radius: 20px;
        padding: 1.75rem 2rem;
        margin-bottom: 1.75rem;
        color: #fff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(30, 58, 95, 0.2);
    }
    .stations-hero::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -10%;
        width: 50%;
        height: 160%;
        background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 65%);
        pointer-events: none;
    }
    .stations-hero-inner {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        position: relative;
        z-index: 1;
    }
    .stations-hero h1 {
        font-size: 1.6rem;
        font-weight: 800;
        margin: 0;
        letter-spacing: -0.02em;
        line-height: 1.3;
    }
    .stations-hero .subtitle {
        font-size: 0.95rem;
        opacity: 0.9;
        margin-top: 0.35rem;
    }
    .stations-hero .stat-badge {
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
    .stations-hero .stat-badge .stat-label {
        font-size: 0.8rem;
        font-weight: 600;
        opacity: 0.9;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .stations-card {
        background: var(--petro-white);
        border-radius: 20px;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.08);
        border: 1px solid rgba(30, 58, 95, 0.06);
        overflow: hidden;
    }
    .stations-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .stations-table {
        width: 100%;
        border-collapse: collapse;
    }
    .stations-table th {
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
    .stations-table td {
        padding: 1rem 1.35rem;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.9rem;
        color: var(--petro-text);
        vertical-align: middle;
    }
    .stations-table tbody tr { transition: background 0.15s ease; }
    .stations-table tbody tr:hover { background: rgba(30, 58, 95, 0.03); }
    .stations-table tbody tr:last-child td { border-bottom: none; }
    .stations-table .col-code {
        font-family: ui-monospace, 'SF Mono', monospace;
        font-weight: 700;
        font-size: 0.95rem;
        color: var(--petro-primary);
        letter-spacing: 0.02em;
    }
    .stations-table .col-name { font-weight: 600; color: var(--petro-text); }
    .stations-table .col-name .name-ar {
        font-size: 0.85rem;
        color: var(--petro-muted);
        margin-top: 0.2rem;
        font-weight: 500;
    }
    .stations-table .col-attendants {
        font-weight: 700;
        color: var(--petro-primary);
    }
    .stations-table .col-status .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.35rem 0.75rem;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    .stations-table .col-status .status-pill .dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }
    .stations-table .col-status .status-active { background: #d1fae5; color: #065f46; }
    .stations-table .col-status .status-active .dot { background: #059669; }
    .stations-table .col-status .status-inactive { background: #f1f5f9; color: #64748b; }
    .stations-table .col-status .status-inactive .dot { background: #94a3b8; }
    .stations-table .col-actions { white-space: nowrap; }
    .stations-table .btn-toggle {
        display: inline-flex;
        align-items: center;
        padding: 0.45rem 0.9rem;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        border: none;
        cursor: pointer;
        text-decoration: none;
        transition: transform 0.15s, box-shadow 0.2s;
    }
    .stations-table .btn-toggle.btn-deactivate {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }
    .stations-table .btn-toggle.btn-deactivate:hover { background: #fee2e2; transform: translateY(-1px); }
    .stations-table .btn-toggle.btn-activate {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }
    .stations-table .btn-toggle.btn-activate:hover { background: #a7f3d0; transform: translateY(-1px); }

    .stations-empty {
        text-align: center;
        padding: 3.5rem 2rem;
        color: var(--petro-muted);
    }
    .stations-empty .empty-icon {
        font-size: 3.5rem;
        margin-bottom: 1rem;
        opacity: 0.4;
        line-height: 1;
    }
    .stations-empty .empty-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--petro-text);
        margin-bottom: 0.35rem;
    }
    .stations-empty p { margin: 0; font-size: 0.95rem; }

    .stations-footer {
        padding: 1rem 1.5rem;
        border-top: 1px solid #f1f5f9;
        background: #fafbfc;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }
    .stations-footer .showing {
        font-size: 0.9rem;
        color: var(--petro-muted);
    }
    .stations-footer .pagination-wrap {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.25rem;
    }
    .stations-footer nav ul { display: flex; flex-wrap: wrap; gap: 0.25rem; list-style: none; margin: 0; padding: 0; justify-content: center; }
    .stations-footer nav li { display: inline-block; }
    .stations-footer nav a,
    .stations-footer nav span {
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
    .stations-footer nav a:hover { background: var(--petro-light); color: var(--petro-primary); border-color: rgba(30, 58, 95, 0.15); }
    .stations-footer nav span.current { background: var(--petro-primary); color: #fff; border-color: var(--petro-primary); }
    .stations-footer nav span.disabled { opacity: 0.5; pointer-events: none; cursor: default; }

    @media (max-width: 768px) {
        .stations-hero-inner { flex-direction: column; align-items: flex-start; }
        .stations-table th, .stations-table td { padding: 0.8rem 1rem; font-size: 0.85rem; }
    }
    @media (max-width: 640px) {
        .stations-table .th-phone, .stations-table .td-phone { display: none; }
    }
</style>
@endsection

@section('content')
<div class="stations-page">
    <header class="stations-hero">
        <div class="stations-hero-inner">
            <div>
                <h1>{{ __('Stations') }}</h1>
                <p class="subtitle">{{ __('Fuel stations linked to the platform. Manage attendants and settlements.') }}</p>
            </div>
            <div class="stat-badge">
                <div>
                    <div class="stat-value">{{ $stations->total() }}</div>
                    <div class="stat-label">{{ __('Total') }}</div>
                </div>
            </div>
        </div>
    </header>

    <div class="stations-card">
        <div class="stations-table-wrap">
            @if($stations->isEmpty())
            <div class="stations-empty">
                <div class="empty-icon">⛽</div>
                <div class="empty-title">{{ __('No stations yet.') }}</div>
                <p>{{ __('Stations will appear here once registered.') }}</p>
            </div>
            @else
            <table class="stations-table">
<thead>
                <tr>
                    <th>{{ __('Code') }}</th>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Email') }}</th>
                    <th class="th-phone">{{ __('Phone') }}</th>
                    <th>{{ __('Attendants') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                    @foreach($stations as $s)
                    <tr>
                        <td class="col-code">{{ $s->station_code ?? '–' }}</td>
                        <td class="col-name">
                            <div>{{ $s->name ?? '–' }}</div>
                            @if($s->name_ar)<div class="name-ar">{{ $s->name_ar }}</div>@endif
                        </td>
                        <td>{{ $s->email ?? '–' }}</td>
                        <td class="td-phone">{{ $s->phone ?? '–' }}</td>
                        <td class="col-attendants">{{ $s->attendants_count ?? 0 }}</td>
                        <td class="col-status">
                            @if($s->is_active)
                            <span class="status-pill status-active"><span class="dot"></span>{{ __('Active') }}</span>
                            @else
                            <span class="status-pill status-inactive"><span class="dot"></span>{{ __('Inactive') }}</span>
                            @endif
                        </td>
                        <td class="col-actions">
                            <form action="{{ route('admin.stations.toggle-active', $s) }}" method="POST" class="d-inline">
                                @csrf
                                @if($s->is_active)
                                <button type="submit" class="btn-toggle btn-deactivate">{{ __('Deactivate') }}</button>
                                @else
                                <button type="submit" class="btn-toggle btn-activate">{{ __('Activate') }}</button>
                                @endif
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
        @if($stations->hasPages() || $stations->total() > 0)
        <div class="stations-footer">
            <div class="showing">
                @if($stations->total() > 0)
                {{ __('Showing') }} {{ $stations->firstItem() }}–{{ $stations->lastItem() }} {{ __('of') }} {{ number_format($stations->total()) }}
                @endif
            </div>
            @if($stations->hasPages())
            <div class="pagination-wrap">
                {{ $stations->links() }}
            </div>
            @endif
        </div>
        @endif
    </div>
</div>
@endsection
