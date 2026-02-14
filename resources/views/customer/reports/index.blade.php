@extends('layouts.customer-dashboard')

@section('title', __('Reports'))
@section('page-title', __('Reports'))
@php $dashboardHomeRoute = 'customer.dashboard'; @endphp

@section('sidebar')
    @include('customer.partials.sidebar')
@endsection

@section('page-styles')
<style>
    :root { --petrotrack-blue: #2E3489; --petrotrack-teal: #445058; }
    .reports-page { max-width: 1000px; margin: 0 auto; }
    .reports-hero {
        background: linear-gradient(135deg, var(--petrotrack-blue) 0%, var(--petrotrack-teal) 100%);
        border-radius: 24px;
        padding: 2rem;
        margin-bottom: 2rem;
        color: #fff;
        box-shadow: 0 20px 50px rgba(46, 52, 137, 0.35);
    }
    .reports-hero h1 { font-size: 1.6rem; font-weight: 800; margin: 0 0 0.5rem; }
    .reports-hero .subtitle { font-size: 0.95rem; opacity: 0.9; margin: 0; }
    .reports-period { display: flex; gap: 0.5rem; margin-top: 1rem; flex-wrap: wrap; }
    .reports-period a, .reports-period span {
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        background: rgba(255,255,255,0.2);
        color: #fff;
    }
    .reports-period a:hover { background: rgba(255,255,255,0.3); }
    .reports-period span { background: rgba(255,255,255,0.35); }
    .report-section {
        background: var(--petro-white);
        border-radius: 20px;
        padding: 1.75rem 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
    }
    .report-section-title { font-size: 1.15rem; font-weight: 700; color: var(--petrotrack-blue); margin: 0 0 1.25rem; display: flex; align-items: center; gap: 0.5rem; }
    .report-stat { font-size: 2rem; font-weight: 800; color: var(--petrotrack-blue); }
    .report-stat-label { font-size: 0.9rem; color: var(--petro-muted); margin-top: 0.25rem; }
    .report-table { width: 100%; border-collapse: collapse; }
    .report-table th, .report-table td { padding: 0.85rem 1rem; text-align: start; border-bottom: 1px solid #e9ecef; }
    .report-table th { font-size: 0.75rem; font-weight: 700; color: var(--petro-muted); text-transform: uppercase; }
    .report-table tbody tr:hover { background: rgba(46, 52, 137, 0.03); }
    .report-empty { text-align: center; padding: 2rem; color: var(--petro-muted); }
</style>
@endsection

@section('content')
<div class="reports-page">
    <header class="reports-hero">
        <h1>{{ __('Reports') }}</h1>
        <p class="subtitle">{{ __('Spending and fueling statistics for your company vehicles.') }}</p>
        <div class="reports-period">
            <a href="{{ route('customer.reports.index', ['period' => 'week']) }}" class="{{ $period === 'week' ? 'active' : '' }}" style="{{ $period === 'week' ? 'background:rgba(255,255,255,0.35)' : '' }}">{{ __('This week') }}</a>
            <a href="{{ route('customer.reports.index', ['period' => 'month']) }}" class="{{ $period === 'month' ? 'active' : '' }}" style="{{ $period === 'month' ? 'background:rgba(255,255,255,0.35)' : '' }}">{{ __('This month') }}</a>
            <a href="{{ route('customer.reports.index', ['period' => 'year']) }}" class="{{ $period === 'year' ? 'active' : '' }}" style="{{ $period === 'year' ? 'background:rgba(255,255,255,0.35)' : '' }}">{{ __('This year') }}</a>
        </div>
    </header>

    <section class="report-section">
        <h2 class="report-section-title"><span>📊</span> {{ __('Spending summary') }}</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
            <div>
                <div class="report-stat">{{ number_format($totalSpending / 100) }} SDG</div>
                <div class="report-stat-label">{{ __('Total spending') }}</div>
            </div>
            <div>
                <div class="report-stat">{{ $transactionCount }}</div>
                <div class="report-stat-label">{{ __('Transactions') }}</div>
            </div>
        </div>
    </section>

    <section class="report-section">
        <h2 class="report-section-title"><span>🚗</span> {{ __('Spending by vehicle') }}</h2>
        @if($spendingByVehicle->isEmpty())
        <div class="report-empty">{{ __('No fueling data for this period.') }}</div>
        @else
        <table class="report-table">
            <thead>
                <tr>
                    <th>{{ __('Vehicle') }}</th>
                    <th>{{ __('Amount') }}</th>
                    <th>{{ __('Transactions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($spendingByVehicle as $row)
                <tr>
                    <td><strong>{{ $row->vehicle->plate ?? '–' }}</strong></td>
                    <td>{{ number_format($row->total / 100) }} SDG</td>
                    <td>{{ $row->count }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </section>

    <section class="report-section">
        <h2 class="report-section-title"><span>⛽</span> {{ __('Top fueling stations') }}</h2>
        <p style="font-size: 0.9rem; color: var(--petro-muted); margin: 0 0 1rem;">{{ __('Stations where your company vehicles fuel the most.') }}</p>
        @if($topStations->isEmpty())
        <div class="report-empty">{{ __('No fueling data for this period.') }}</div>
        @else
        <table class="report-table">
            <thead>
                <tr>
                    <th>{{ __('Station') }}</th>
                    <th>{{ __('Amount') }}</th>
                    <th>{{ __('Transactions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topStations as $i => $row)
                <tr>
                    <td><strong>{{ $row->station->name ?? $row->station->station_code ?? '–' }}</strong> @if($row->station && $row->station->city)<span style="font-size:0.85rem;color:var(--petro-muted);">({{ $row->station->city }})</span>@endif</td>
                    <td>{{ number_format($row->total / 100) }} SDG</td>
                    <td>{{ $row->count }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </section>
</div>
@endsection
