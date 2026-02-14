@extends('layouts.dashboard')

@section('title', __('Station Dashboard'))
@php $dashboardHomeRoute = 'station.dashboard'; @endphp

@section('sidebar')
    <a href="{{ route('station.dashboard') }}" class="active">
        <span class="icon">📊</span>{{ __('Dashboard') }}
    </a>
    <a href="{{ route('station.shifts.index') }}">
        <span class="icon">🕐</span>{{ __('Shifts') }}
    </a>
    <a href="{{ route('station.transactions.index') }}">
        <span class="icon">⛽</span>{{ __('Transactions') }}
    </a>
    <a href="{{ route('station.settlements.index') }}">
        <span class="icon">💰</span>{{ __('Settlements') }}
    </a>
    <a href="{{ route('station.attendants.index') }}">
        <span class="icon">👥</span>{{ __('Employees') }}
    </a>
    <a href="{{ route('station.reports.index') }}">
        <span class="icon">📈</span>{{ __('Reports') }}
    </a>
@endsection

@section('styles')
<style>
    .station-dash { font-family: var(--dash-font); --dash-radius: var(--radius-lg, 20px); --card-shadow: var(--shadow-lg, 0 16px 48px rgba(30, 58, 95, 0.1)); }
    /* —— Hero (static wallet balance) —— */
    .station-hero {
        position: relative;
        border-radius: var(--dash-radius);
        overflow: hidden;
        margin-bottom: 2rem;
        min-height: 140px;
        background: linear-gradient(135deg, var(--petro-primary) 0%, var(--petro-primary-dark) 50%, #0f1f33 100%);
        box-shadow: var(--card-shadow);
        display: flex;
        align-items: center;
        padding: 2rem 2.5rem;
        color: #fff;
    }
    .station-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        pointer-events: none;
    }
    .station-hero .hero-inner { position: relative; z-index: 1; }
    .station-hero .hero-station-code {
        font-family: var(--dash-font);
        margin: 0 0 0.5rem;
        font-size: 0.95rem;
        font-weight: 600;
        opacity: 0.9;
        background: rgba(255,255,255,0.15);
        padding: 0.35rem 0.75rem;
        border-radius: 8px;
        display: inline-block;
    }
    .station-hero .hero-station-code strong { color: var(--petro-accent); }
    .station-hero .hero-title {
        font-family: var(--dash-font);
        margin: 0 0 0.35rem;
        font-size: 1.15rem;
        font-weight: 700;
        opacity: 0.92;
    }
    .station-hero .hero-balance {
        font-family: var(--dash-font);
        font-size: 2.5rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        text-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }
    .station-hero .hero-balance span { color: var(--petro-accent); }
    /* —— Stats cards —— */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 1.25rem;
        margin-bottom: 2rem;
    }
    .stat-card {
        background: var(--petro-white);
        border-radius: 16px;
        padding: 1.35rem 1.25rem;
        box-shadow: var(--card-shadow);
        border: 1px solid rgba(30, 58, 95, 0.06);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .stat-card:hover { transform: translateY(-4px); box-shadow: 0 16px 48px rgba(30, 58, 95, 0.12); }
    .stat-card .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        margin-bottom: 0.85rem;
    }
    .stat-card .stat-icon.balance { background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); }
    .stat-card .stat-icon.today { background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); }
    .stat-card .stat-icon.month { background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); }
    .stat-card .stat-icon.shifts { background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); }
    .stat-card .stat-icon.attendants { background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%); }
    .stat-card .stat-icon.settlements { background: linear-gradient(135deg, #fed7aa 0%, #fdba74 100%); }
    .stat-card .stat-label {
        font-family: var(--dash-font);
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--petro-muted);
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 0.35rem;
    }
    .stat-card .stat-value {
        font-family: var(--dash-font);
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--petro-primary);
        letter-spacing: -0.02em;
    }
    .stat-card .stat-value.accent { color: var(--petro-accent); }
    /* —— Section headers —— */
    .section-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid rgba(30, 58, 95, 0.08);
    }
    .section-title h3 {
        font-family: var(--dash-font);
        margin: 0;
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--petro-primary);
    }
    .section-title .btn-link {
        font-family: var(--dash-font);
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--petro-accent);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        transition: color 0.2s;
    }
    .section-title .btn-link:hover { color: var(--petro-primary-dark); }
    /* —— Cards —— */
    .dash-card {
        background: var(--petro-white);
        border-radius: var(--dash-radius);
        box-shadow: var(--card-shadow);
        padding: 1.5rem 1.75rem;
        margin-bottom: 1.75rem;
        border: 1px solid rgba(30, 58, 95, 0.06);
    }
    .dash-card h3 { margin: 0 0 1rem; font-size: 1.05rem; font-weight: 700; color: var(--petro-primary); }
    /* —— Employees —— */
    .employees-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 1rem;
    }
    .employee-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem 1.25rem;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 14px;
        border: 1px solid rgba(30, 58, 95, 0.06);
    }
    .employee-item .emp-avatar {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg, var(--petro-primary) 0%, var(--petro-primary-dark) 100%);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .employee-item .emp-name { font-family: var(--dash-font); font-weight: 700; color: var(--petro-text); margin: 0 0 0.2rem; }
    .employee-item .emp-role { font-family: var(--dash-font); font-size: 0.85rem; color: var(--petro-muted); margin: 0; }
    /* —— Tables —— */
    .dash-table { width: 100%; border-collapse: collapse; }
    .dash-table th, .dash-table td { padding: 0.85rem 1rem; text-align: start; border-bottom: 1px solid #f1f5f9; }
    .dash-table th {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--petro-muted);
    }
    .dash-table tbody tr:hover { background: rgba(30, 58, 95, 0.02); }
    .dash-table tbody tr:last-child td { border-bottom: none; }
    .dash-table .amount { font-weight: 700; color: var(--petro-primary); }
    .dash-table .badge-open { background: #d1fae5; color: #065f46; padding: 0.2rem 0.6rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600; }
    .dash-table .badge-closed { background: #e2e8f0; color: #475569; padding: 0.2rem 0.6rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600; }
    .dash-table .badge-pending { background: #fef3c7; color: #92400e; }
    .dash-table .badge-approved { background: #d1fae5; color: #065f46; }
    .dash-table .badge-paid { background: #dbeafe; color: #1e40af; }
    .dash-table .badge-rejected { background: #fee2e2; color: #991b1b; }
    .empty-state {
        font-family: var(--dash-font);
        text-align: center;
        padding: 2rem 1rem;
        color: var(--petro-muted);
        font-size: 1rem;
    }
    .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 1.75rem; }
    @media (max-width: 992px) { .two-col { grid-template-columns: 1fr; } }
    @media (max-width: 576px) {
        .hero-slide { padding: 1.5rem 1.25rem; }
        .hero-slide h2 { font-size: 1.35rem; }
        .hero-slide .hero-big { font-size: 1.65rem; }
        .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 1rem; }
        .stat-card .stat-value { font-size: 1.15rem; }
    }
</style>
@endsection

@section('page-title', ($station = auth()->user()->station) ? (($station->name ?? __('Station Dashboard')) . ($station->station_code ? ' (' . $station->station_code . ')' : '')) : __('Station Dashboard'))

@section('station-banner')
    {{-- Static banner: wallet balance (fueling value in wallet) --}}
    <div class="station-hero">
        <div class="hero-inner">
            @if(auth()->user()->station && auth()->user()->station->station_code)
                <p class="hero-station-code">{{ __('Station code') }}: <strong>{{ auth()->user()->station->station_code }}</strong></p>
            @endif
            <p class="hero-title">{{ __('Wallet balance') }} — {{ __('Fueling revenue in your station wallet') }}</p>
            <p class="hero-balance"><span>{{ number_format($stats['balance'] / 100) }} SDG</span></p>
        </div>
    </div>
@endsection

@section('content')
<div class="station-dash">
    {{-- Stats --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon balance">💰</div>
            <div class="stat-label">{{ __('Balance') }}</div>
            <div class="stat-value accent">{{ number_format($stats['balance'] / 100) }} SDG</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon today">⛽</div>
            <div class="stat-label">{{ __('Today') }}</div>
            <div class="stat-value">{{ number_format($stats['todayAmount'] / 100) }} SDG</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon month">📅</div>
            <div class="stat-label">{{ __('This month') }}</div>
            <div class="stat-value">{{ number_format($stats['monthAmount'] / 100) }} SDG</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon shifts">🕐</div>
            <div class="stat-label">{{ __('Open shifts') }}</div>
            <div class="stat-value">{{ $stats['openShiftsCount'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon attendants">👥</div>
            <div class="stat-label">{{ __('Employees') }}</div>
            <div class="stat-value">{{ $stats['attendantsCount'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon settlements">📋</div>
            <div class="stat-label">{{ __('Pending settlements') }}</div>
            <div class="stat-value">{{ $stats['settlementsPendingCount'] }} ({{ number_format($stats['settlementsPendingAmount'] / 100) }} SDG)</div>
        </div>
    </div>

    {{-- Employees --}}
    <div class="dash-card">
        <div class="section-title">
            <h3>👥 {{ __('Employees') }}</h3>
        </div>
        @if($attendants->isNotEmpty())
            <div class="employees-grid">
                @foreach($attendants as $att)
                    <div class="employee-item">
                        <div class="emp-avatar">{{ strtoupper(mb_substr($att->user->name ?? '?', 0, 1)) }}</div>
                        <div>
                            <p class="emp-name">{{ $att->user->name ?? __('Attendant') }}</p>
                            <p class="emp-role">{{ $att->user->email ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="empty-state">{{ __('No attendants yet.') }}</p>
        @endif
    </div>

    <div class="two-col">
        {{-- Recent fueling (transactions) --}}
        <div class="dash-card">
            <div class="section-title">
                <h3>⛽ {{ __('Recent fueling') }}</h3>
                <a href="{{ route('station.transactions.index') }}" class="btn-link">{{ __('View all') }} →</a>
            </div>
            @if($recentTransactions->isNotEmpty())
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>{{ __('Vehicle') }}</th>
                            <th>{{ __('Amount') }}</th>
                            <th>{{ __('Date') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentTransactions as $t)
                            <tr>
                                <td>{{ $t->vehicle->plate ?? '-' }}</td>
                                <td class="amount">{{ number_format($t->amount / 100) }} SDG</td>
                                <td>{{ $t->created_at->format('Y-m-d H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="empty-state">{{ __('No fuel transactions yet.') }}</p>
            @endif
        </div>

        {{-- Recent shifts --}}
        <div class="dash-card">
            <div class="section-title">
                <h3>🕐 {{ __('Recent shifts') }}</h3>
                <a href="{{ route('station.shifts.index') }}" class="btn-link">{{ __('View all') }} →</a>
            </div>
            @if($recentShifts->isNotEmpty())
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>{{ __('Attendant') }}</th>
                            <th>{{ __('Opened') }}</th>
                            <th>{{ __('Amount') }}</th>
                            <th>{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentShifts as $s)
                            <tr>
                                <td>{{ $s->attendant->user->name ?? '-' }}</td>
                                <td>{{ $s->opened_at->format('m/d H:i') }}</td>
                                <td class="amount">{{ number_format($s->total_amount / 100) }} SDG</td>
                                <td>
                                    @if($s->closed_at)
                                        <span class="badge-closed">{{ __('Closed') }}</span>
                                    @else
                                        <span class="badge-open">{{ __('Open') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="empty-state">{{ __('No shifts yet.') }}</p>
            @endif
        </div>
    </div>

    {{-- Recent settlements --}}
    <div class="dash-card">
        <div class="section-title">
            <h3>💰 {{ __('Settlements') }}</h3>
            <a href="{{ route('station.settlements.index') }}" class="btn-link">{{ __('View all') }} →</a>
        </div>
        @if($recentSettlements->isNotEmpty())
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Amount') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Date') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentSettlements as $st)
                        <tr>
                            <td>{{ $st->id }}</td>
                            <td class="amount">{{ number_format($st->amount / 100) }} SDG</td>
                            <td>
                                @if($st->status === 'pending')
                                    <span class="badge badge-pending">{{ __('Pending') }}</span>
                                @elseif($st->status === 'approved' || $st->status === 'paid')
                                    <span class="badge badge-approved">{{ __(ucfirst($st->status)) }}</span>
                                @else
                                    <span class="badge badge-rejected">{{ __('Rejected') }}</span>
                                @endif
                            </td>
                            <td>{{ $st->created_at->format('Y-m-d H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="empty-state">{{ __('No settlement requests yet.') }}</p>
        @endif
    </div>
</div>

@endsection
