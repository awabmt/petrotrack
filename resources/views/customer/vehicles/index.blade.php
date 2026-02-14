@extends('layouts.customer-dashboard')
@section('title', __('Vehicles'))
@section('page-title', __('Vehicles'))
@php $dashboardHomeRoute = 'customer.dashboard'; @endphp
@section('sidebar')
    @include('customer.partials.sidebar')
@endsection

@section('page-styles')
<style>
    .vehicles-page { max-width: 1100px; margin: 0 auto; }
    .vehicles-hero {
        background: linear-gradient(135deg, var(--petro-primary-dark) 0%, var(--petro-primary) 50%, #2a4a6f 100%);
        border-radius: 24px;
        padding: 2rem 2.25rem;
        margin-bottom: 2rem;
        color: #fff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(30, 58, 95, 0.25);
    }
    .vehicles-hero::before {
        content: '';
        position: absolute;
        top: -50%; right: -20%;
        width: 60%; height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
        pointer-events: none;
    }
    .vehicles-hero h1 { font-size: 1.6rem; font-weight: 800; margin: 0 0 0.25rem; position: relative; z-index: 1; }
    .vehicles-hero .subtitle { font-size: 0.95rem; opacity: 0.9; margin: 0; position: relative; z-index: 1; }
    .vehicles-hero .plan-badge {
        display: inline-flex;
        align-items: center;
        margin-top: 1rem;
        padding: 0.5rem 1rem;
        background: rgba(255,255,255,0.2);
        border-radius: 12px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    .vehicles-list { display: grid; gap: 1.25rem; }
    .vehicle-card {
        background: var(--petro-white);
        border-radius: 20px;
        padding: 1.5rem 2rem;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
        display: grid;
        grid-template-columns: 1fr auto auto;
        align-items: center;
        gap: 1.5rem;
        transition: box-shadow 0.25s ease, transform 0.2s ease;
    }
    @media (max-width: 768px) { .vehicle-card { grid-template-columns: 1fr; } }
    .vehicle-card:hover {
        box-shadow: 0 12px 40px rgba(30, 58, 95, 0.1);
        transform: translateY(-2px);
    }
    .vehicle-card .vh-plate { font-size: 1.4rem; font-weight: 800; color: var(--petro-primary); letter-spacing: 0.05em; font-family: ui-monospace, monospace; }
    .vehicle-card .vh-meta { font-size: 0.9rem; color: var(--petro-muted); margin-top: 0.35rem; }
    .vehicle-card .vh-balance { font-size: 1.25rem; font-weight: 800; color: #059669; }
    .vehicle-card .vh-status {
        padding: 0.35rem 0.85rem;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    .vehicle-card .vh-status.active { background: #d1fae5; color: #065f46; }
    .vehicle-card .vh-status.suspended { background: #fee2e2; color: #991b1b; }
    .vehicle-card .vh-actions { display: flex; flex-wrap: wrap; gap: 0.5rem; }
    .vehicle-card .vh-actions .btn {
        padding: 0.5rem 1rem;
        border-radius: 12px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        transition: transform 0.15s, box-shadow 0.2s;
    }
    .vehicle-card .vh-actions .btn:hover { transform: translateY(-1px); }
    .vehicle-card .vh-actions .btn-statement { background: var(--petro-accent); color: var(--petro-primary-dark); }
    .vehicle-card .vh-actions .btn-view { background: var(--petro-primary); color: #fff; }
    .vehicles-empty {
        text-align: center;
        padding: 3rem 2rem;
        background: var(--petro-white);
        border-radius: 20px;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
    }
    .vehicles-empty .icon { font-size: 4rem; opacity: 0.4; margin-bottom: 1rem; }
    .vehicles-empty p { color: var(--petro-muted); margin: 0 0 1.25rem; }
    .btn-add-vehicle {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        border-radius: 14px;
        font-weight: 700;
        font-size: 1rem;
        text-decoration: none;
        background: linear-gradient(135deg, #e8952e 0%, #f0a94a 100%);
        color: var(--petro-primary-dark);
        box-shadow: 0 4px 16px rgba(232, 149, 46, 0.35);
    }
    .btn-add-vehicle:hover { box-shadow: 0 6px 24px rgba(232, 149, 46, 0.45); transform: translateY(-2px); }
    .vehicles-footer { margin-top: 1.5rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; }
    .vehicles-footer .btn-add { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.6rem 1.25rem; border-radius: 12px; font-weight: 600; text-decoration: none; background: var(--petro-primary); color: #fff; }
    .vehicles-footer .btn-add:hover { opacity: 0.95; }
    .limit-msg { font-size: 0.9rem; color: var(--petro-muted); }
</style>
@endsection

@section('content')
<div class="vehicles-page">
    <header class="vehicles-hero">
        <h1>{{ __('Vehicles') }}</h1>
        <p class="subtitle">{{ __('Manage your vehicles and their fueling limits.') }}</p>
        @if($plan)
        <div class="plan-badge">
            {{ __('Your plan') }}: {{ app()->getLocale() === 'ar' && $plan->name_ar ? $plan->name_ar : $plan->name }}
            — {{ __('Vehicles') }}: {{ $vehiclesCount }}
            @if($vehicleLimit !== null)/ {{ $vehicleLimit }}@else ({{ __('Unlimited') }})@endif
        </div>
        @endif
    </header>

    @if($vehicles->isEmpty())
    <div class="vehicles-empty">
        <div class="icon">🚗</div>
        <p>{{ __('No vehicles yet.') }}</p>
        @if($canAddVehicle)
        <a href="{{ route('customer.vehicles.create') }}" class="btn-add-vehicle">+ {{ __('Add vehicle') }}</a>
        @else
        <p class="limit-msg">{{ __('Vehicle limit reached. Upgrade your plan to add more vehicles.') }}</p>
        @endif
    </div>
    @else
    <div class="vehicles-list">
        @foreach($vehicles as $v)
        <div class="vehicle-card">
            <div>
                <div class="vh-plate">{{ $v->plate }}</div>
                <div class="vh-meta">{{ $v->type ?? '-' }} @if($v->brand || $v->model)— {{ trim(($v->brand ?? '') . ' ' . ($v->model ?? '')) }}@endif</div>
            </div>
            <div style="text-align: center;">
                <div class="vh-balance">{{ number_format(($v->wallet->balance ?? 0)/100) }} SDG</div>
                <div class="vh-status {{ $v->status }}">{{ $v->status }}</div>
            </div>
            <div class="vh-actions">
                <a href="{{ route('customer.vehicles.statement', $v) }}" class="btn btn-statement">{{ __('Account statement') }}</a>
                <a href="{{ route('customer.vehicles.show', $v) }}" class="btn btn-view">{{ __('View') }}</a>
            </div>
        </div>
        @endforeach
    </div>

    <div class="vehicles-footer">
        @if($canAddVehicle)
        <a href="{{ route('customer.vehicles.create') }}" class="btn-add">+ {{ __('Add vehicle') }}</a>
        @else
        <span class="limit-msg">{{ __('Vehicle limit reached. Upgrade your plan to add more vehicles.') }}</span>
        @endif
        {{ $vehicles->links() }}
    </div>
    @endif
</div>
@endsection
