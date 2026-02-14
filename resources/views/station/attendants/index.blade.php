@extends('layouts.dashboard')
@section('title', __('Station employees'))
@php $dashboardHomeRoute = 'station.dashboard'; @endphp
@section('sidebar')
    <a href="{{ route('station.dashboard') }}"><span class="icon">📊</span>{{ __('Dashboard') }}</a>
    <a href="{{ route('station.shifts.index') }}"><span class="icon">🕐</span>{{ __('Shifts') }}</a>
    <a href="{{ route('station.transactions.index') }}"><span class="icon">⛽</span>{{ __('Transactions') }}</a>
    <a href="{{ route('station.settlements.index') }}"><span class="icon">💰</span>{{ __('Settlements') }}</a>
    <a href="{{ route('station.attendants.index') }}" class="active"><span class="icon">👥</span>{{ __('Employees') }}</a>
    <a href="{{ route('station.reports.index') }}"><span class="icon">📈</span>{{ __('Reports') }}</a>
@endsection
@section('station-banner')
    @include('station.partials.page-banner', [
        'title' => __('Employees'),
        'subtitle' => __('Workers who can use the mobile app to identify vehicles and perform fueling.'),
    ])
@endsection
@section('styles')
<style>
    .attendants-page { --card-radius: 16px; --card-shadow: 0 10px 40px rgba(30, 58, 95, 0.08); }
    .attendants-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.75rem;
    }
    .attendants-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
    }
    .attendant-card {
        background: var(--petro-white);
        border-radius: var(--card-radius);
        box-shadow: var(--card-shadow);
        border: 1px solid rgba(30, 58, 95, 0.06);
        padding: 1.5rem 1.5rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    .attendant-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 48px rgba(30, 58, 95, 0.12);
    }
    .attendant-card.disabled { opacity: 0.85; }
    .attendant-card .card-avatar {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--petro-primary) 0%, var(--petro-primary-dark) 100%);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        font-weight: 800;
        margin-bottom: 1rem;
        flex-shrink: 0;
    }
    .attendant-card .card-name {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--petro-primary);
        margin: 0 0 0.35rem;
        word-break: break-word;
    }
    .attendant-card .card-email {
        font-size: 0.9rem;
        color: var(--petro-muted);
        margin: 0 0 1rem;
        word-break: break-all;
    }
    .attendant-card .card-status {
        display: inline-block;
        padding: 0.35rem 0.9rem;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 1rem;
    }
    .attendant-card .card-status.active {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
    }
    .attendant-card .card-status.inactive {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #991b1b;
    }
    .attendant-card .card-actions {
        margin-top: auto;
        width: 100%;
    }
    .attendant-card .card-actions form { margin: 0; }
    .attendant-card .card-actions .btn {
        width: 100%;
        justify-content: center;
        padding: 0.6rem 1rem;
        font-size: 0.9rem;
        border-radius: 12px;
    }
    .attendants-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 3rem 2rem;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: var(--card-radius);
        border: 2px dashed rgba(30, 58, 95, 0.15);
    }
    .attendants-empty p { margin: 0 0 1rem; color: var(--petro-muted); font-size: 1rem; }
    .attendants-empty .btn { margin-top: 0.5rem; }
    .attendants-pagination { margin-top: 2rem; display: flex; justify-content: center; }
    @media (max-width: 400px) {
        .attendants-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection
@section('content')
<div class="attendants-page">
    <div class="attendants-header">
        <h2 style="margin: 0; font-size: 1.25rem; font-weight: 700; color: var(--petro-primary);">{{ __('Employees list') }}</h2>
        <a href="{{ route('station.attendants.create') }}" class="btn btn-primary">{{ __('Add employee') }}</a>
    </div>

    <div class="attendants-grid">
        @forelse($attendants as $att)
            <div class="attendant-card {{ $att->is_active ? '' : 'disabled' }}">
                <div class="card-avatar">{{ strtoupper(mb_substr($att->user->name ?? '?', 0, 1)) }}</div>
                <h3 class="card-name">{{ $att->user->name ?? __('Attendant') }}</h3>
                <p class="card-email">{{ $att->user->email ?? '—' }}</p>
                <span class="card-status {{ $att->is_active ? 'active' : 'inactive' }}">
                    {{ $att->is_active ? __('Active') : __('Disabled') }}
                </span>
                <div class="card-actions">
                    <form action="{{ route('station.attendants.toggle', $att) }}" method="POST">
                        @csrf
                        @if($att->is_active)
                            <button type="submit" class="btn btn-secondary" onclick="return confirm('{{ __('Disable this employee? They will not be able to use the app.') }}');">{{ __('Disable') }}</button>
                        @else
                            <button type="submit" class="btn btn-primary">{{ __('Enable') }}</button>
                        @endif
                    </form>
                </div>
            </div>
        @empty
            <div class="attendants-empty">
                <p>{{ __('No employees yet.') }}</p>
                <a href="{{ route('station.attendants.create') }}" class="btn btn-primary">{{ __('Add employee') }}</a>
            </div>
        @endforelse
    </div>

    @if($attendants->hasPages())
        <div class="attendants-pagination">{{ $attendants->links() }}</div>
    @endif
</div>
@endsection
