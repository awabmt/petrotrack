@extends('layouts.customer-dashboard')
@section('title', $vehicle->plate)
@section('page-title', $vehicle->plate)
@php $dashboardHomeRoute = 'customer.dashboard'; @endphp
@section('sidebar')
    @include('customer.partials.sidebar')
@endsection

@section('page-styles')
<style>
    .vh-page { max-width: 820px; margin: 0 auto; }
    .vh-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.75rem;
        padding-bottom: 1.25rem;
        border-bottom: 2px solid rgba(30, 58, 95, 0.08);
    }
    .vh-header .vh-plate { font-size: 1.5rem; font-weight: 800; color: var(--petro-primary); letter-spacing: 0.05em; }
    .vh-header .vh-actions { display: flex; flex-wrap: wrap; gap: 0.5rem; }
    .vh-header .vh-actions .btn {
        padding: 0.55rem 1rem;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.2s;
    }
    .vh-header .vh-actions .btn-edit { background: var(--petro-primary); color: #fff; }
    .vh-header .vh-actions .btn-edit:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(30, 58, 95, 0.25); }
    .vh-header .vh-actions .btn-print { background: var(--petro-primary); color: #fff; }
    .vh-header .vh-actions .btn-card { background: #64748b; color: #fff; }
    .vh-header .vh-actions .btn:hover { color: #fff; }

    .vh-section {
        background: var(--petro-white);
        border-radius: 20px;
        padding: 1.75rem 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
    }
    .vh-section-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--petro-primary);
        margin: 0 0 1.25rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid rgba(30, 58, 95, 0.08);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .vh-section-title .icon { font-size: 1.2rem; opacity: 0.9; }
    .vh-row {
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        gap: 0.5rem;
        padding: 0.65rem 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .vh-row:last-child { border-bottom: none; }
    .vh-row .label { font-weight: 600; color: var(--petro-muted); min-width: 120px; font-size: 0.9rem; }
    .vh-row .value { color: var(--petro-text); font-size: 0.95rem; }
    .vh-row .value.balance { font-weight: 700; font-size: 1.25rem; color: var(--petro-primary); }
    .vh-row .value.status { padding: 0.25rem 0.6rem; border-radius: 999px; font-size: 0.8rem; font-weight: 600; }
    .vh-row .value.status.active { background: #d1fae5; color: #065f46; }
    .vh-row .value.status.suspended { background: #fee2e2; color: #991b1b; }
    .vh-row .value.status.locked { background: #fef3c7; color: #92400e; }
    .vh-reset-pin-form { display: inline-block; margin-inline-start: 0.75rem; vertical-align: middle; }
    .vh-reset-pin-btn {
        font-size: 0.8rem;
        font-weight: 600;
        padding: 0.4rem 0.85rem;
        background: var(--petro-primary);
        color: #fff;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: opacity 0.2s, transform 0.15s;
    }
    .vh-reset-pin-btn:hover { opacity: 0.9; transform: translateY(-1px); }
    .vh-pin-display { font-size: 1.25rem; letter-spacing: 0.2em; color: var(--petro-primary); }
    .vh-pin-hint { font-size: 0.85rem; color: var(--petro-muted); margin-inline-start: 0.35rem; }

    .vh-card-wrap {
        background: var(--petro-white);
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
    }
    .vh-card-inner {
        border: 3px solid var(--petro-primary);
        border-radius: 16px;
        padding: 2rem;
        max-width: 400px;
        margin: 0 auto;
        text-align: center;
        background: #fff;
    }
    .vh-card-inner .card-logo { max-width: 160px; height: auto; margin: 0 auto 1rem; display: block; }
    .vh-card-inner .org-name { font-weight: 600; color: var(--petro-primary); font-size: 0.95rem; margin: 0.25rem 0; }
    .vh-card-inner .vh-plate-display { font-size: 1.75rem; font-weight: 700; color: var(--petro-primary); letter-spacing: 0.1em; margin: 0.75rem 0; }
    .vh-card-inner .vh-meta { font-size: 0.9rem; color: #64748b; margin: 0.5rem 0; }
    .vh-card-inner .qr-only-wrap {
        margin: 1.25rem auto;
        padding: 1rem;
        background: #fff;
        display: inline-block;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        min-width: 200px;
    }
    .vh-card-inner .qr-only-wrap svg { display: block; width: 200px; height: auto; }
    .vh-card-inner .qr-hint { font-size: 0.75rem; color: var(--petro-muted); margin-top: 0.5rem; }
    .vh-card-inner .card-foot { font-size: 0.75rem; color: var(--petro-muted); margin-top: 1rem; }
    .vh-card-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        justify-content: center;
        margin-top: 1.25rem;
        padding-top: 1.25rem;
        border-top: 1px solid #f1f5f9;
    }
    .vh-card-actions .btn { padding: 0.5rem 1rem; border-radius: 10px; font-size: 0.85rem; font-weight: 600; text-decoration: none; }
    .vh-card-actions .btn-print { background: var(--petro-primary); color: #fff; border: none; cursor: pointer; }
    .vh-card-actions .btn-window { background: #64748b; color: #fff; }
    @media print {
        body * { visibility: hidden; }
        .print-card-area, .print-card-area * { visibility: visible; }
        .print-card-area { position: absolute; left: 0; top: 0; width: 100%; }
        .no-print { display: none !important; }
    }
</style>
@endsection

@section('content')
<div class="vh-page">
    <div class="vh-header no-print">
        <div class="vh-plate">{{ $vehicle->plate }}</div>
        <div class="vh-actions">
            <a href="{{ route('customer.vehicles.statement', $vehicle) }}" class="btn btn-card">{{ __('Account statement') }}</a>
            <a href="{{ route('customer.vehicles.edit', $vehicle) }}" class="btn btn-edit">{{ __('Edit') }}</a>
            <button type="button" onclick="window.print();" class="btn btn-print">{{ __('Print card') }}</button>
            <a href="{{ route('customer.vehicles.card', $vehicle) }}" target="_blank" rel="noopener" class="btn btn-card">{{ __('Print card') }} ({{ __('new window') }})</a>
        </div>
    </div>

    <div class="vh-section no-print">
        <h2 class="vh-section-title"><span class="icon">🚗</span> {{ __('Vehicle details') }}</h2>
        <div class="vh-row">
            <span class="label">{{ __('messages.balance') }}</span>
            <span class="value balance">{{ number_format(($vehicle->wallet->balance ?? 0) / 100) }} SDG</span>
        </div>
        <div class="vh-row">
            <span class="label">{{ __('Status') }}</span>
            <span class="value status {{ $vehicle->status }}">{{ $vehicle->status }}</span>
        </div>
        <div class="vh-row">
            <span class="label">{{ __('PIN') }}</span>
            <span class="value">
                @if(isset($pinDisplay) && $pinDisplay !== null)
                    <strong class="vh-pin-display">{{ $pinDisplay }}</strong>
                    <span class="vh-pin-hint">({{ __('Used at refuel – 4 digits') }})</span>
                @else
                    {{ __('PIN not stored. Reset to generate and display a new PIN.') }}
                @endif
                <form method="post" action="{{ route('customer.vehicles.reset-pin', $vehicle) }}" class="vh-reset-pin-form" onsubmit="return confirm({{ json_encode(__('Reset PIN? A new 4-digit PIN will be generated and displayed.')) }});">
                    @csrf
                    <button type="submit" class="vh-reset-pin-btn">{{ __('Reset PIN') }}</button>
                </form>
            </span>
        </div>
        @if($vehicle->brand)
        <div class="vh-row">
            <span class="label">{{ __('Brand') }}</span>
            <span class="value">{{ $vehicle->brand }}</span>
        </div>
        @endif
        @if($vehicle->model)
        <div class="vh-row">
            <span class="label">{{ __('Model') }}</span>
            <span class="value">{{ $vehicle->model }}</span>
        </div>
        @endif
        @if($vehicle->fuel_type)
        <div class="vh-row">
            <span class="label">{{ __('Fuel type') }}</span>
            <span class="value">{{ $vehicle->fuel_type === 'diesel' ? __('Diesel') : __('Petrol') }}</span>
        </div>
        @endif
    </div>

    <div class="vh-card-wrap print-card-area">
        <h2 class="vh-section-title no-print" style="margin-bottom: 1rem;"><span class="icon">💳</span> {{ __('Vehicle card') }}</h2>
        <div class="vh-card-inner">
            <img src="{{ asset('images/Asset 9-8.png') }}" alt="{{ __('messages.app_name') }}" class="card-logo" />
            @if($vehicle->organization)
                <div class="org-name">{{ $vehicle->organization->name }}</div>
                @if($vehicle->organization->name_ar)
                    <div class="org-name" style="font-size: 0.85rem;">{{ $vehicle->organization->name_ar }}</div>
                @endif
            @endif
            <div class="vh-plate-display">{{ $vehicle->plate }}</div>
            @if($vehicle->brand || $vehicle->model || $vehicle->fuel_type)
                <div class="vh-meta">
                    @if($vehicle->brand){{ __('Brand') }}: <strong>{{ $vehicle->brand }}</strong>@endif
                    @if($vehicle->model) &nbsp;|&nbsp; {{ __('Model') }}: <strong>{{ $vehicle->model }}</strong>@endif
                    @if($vehicle->fuel_type) &nbsp;|&nbsp; {{ __('Fuel type') }}: <strong>{{ $vehicle->fuel_type === 'diesel' ? __('Diesel') : __('Petrol') }}</strong>@endif
                </div>
            @endif
            <div class="qr-only-wrap" title="{{ __('QR contains vehicle ID for app to look up vehicle') }}">
                {!! $qrSvg !!}
            </div>
            <div class="qr-hint">{{ __('Enter PIN when completing refuel') }}</div>
            <div class="card-foot">{{ config('app.name') }} · {{ __('Vehicle card') }}</div>
        </div>
        <div class="vh-card-actions no-print">
            <button type="button" onclick="window.print();" class="btn btn-print">{{ __('Print card') }}</button>
            <a href="{{ route('customer.vehicles.card', $vehicle) }}" target="_blank" rel="noopener" class="btn btn-window">{{ __('Print card') }} ({{ __('new window') }})</a>
        </div>
    </div>
</div>
@endsection
