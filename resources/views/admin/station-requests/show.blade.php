@extends('layouts.dashboard')

@section('title', __('Station request') . ' ' . $request->order_number)
@section('page-title', __('Station request') . ' #' . $request->id)
@php $dashboardHomeRoute = 'admin.dashboard'; @endphp

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('styles')
<style>
    .req-page { max-width: 720px; margin: 0 auto; }
    .req-back { display: inline-block; margin-bottom: 1.25rem; color: var(--petro-muted); text-decoration: none; font-weight: 600; font-size: 0.9rem; transition: color 0.2s; }
    .req-back:hover { color: var(--petro-primary); }
    .req-header { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 2px solid rgba(30, 58, 95, 0.08); }
    .req-header .req-order { font-size: 1.5rem; font-weight: 800; color: var(--petro-primary); letter-spacing: -0.02em; }
    .req-header .req-order span { color: var(--petro-muted); font-weight: 600; font-size: 0.9rem; }
    .req-status { padding: 0.5rem 1rem; border-radius: 999px; font-size: 0.9rem; font-weight: 700; }
    .req-status.pending { background: #fef3c7; color: #92400e; }
    .req-status.approved { background: #d1fae5; color: #065f46; }
    .req-status.rejected { background: #fee2e2; color: #991b1b; }
    .req-section { background: var(--petro-white); border-radius: 20px; padding: 1.75rem 2rem; margin-bottom: 1.5rem; box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06); border: 1px solid rgba(30, 58, 95, 0.06); }
    .req-section-title { font-size: 1rem; font-weight: 700; color: var(--petro-primary); margin: 0 0 1.25rem; padding-bottom: 0.75rem; border-bottom: 2px solid rgba(30, 58, 95, 0.08); display: flex; align-items: center; gap: 0.5rem; }
    .req-section-title .icon { font-size: 1.2rem; opacity: 0.9; }
    .req-row { display: flex; flex-wrap: wrap; align-items: baseline; gap: 0.5rem; padding: 0.6rem 0; border-bottom: 1px solid #f1f5f9; }
    .req-row:last-child { border-bottom: none; }
    .req-row .label { font-weight: 600; color: var(--petro-muted); min-width: 140px; font-size: 0.9rem; }
    .req-row .value { color: var(--petro-text); font-size: 0.95rem; }
    .req-code-box { background: linear-gradient(135deg, var(--petro-primary-dark) 0%, var(--petro-primary) 100%); color: #fff; padding: 1.25rem 1.5rem; border-radius: 16px; margin-top: 1rem; text-align: center; }
    .req-code-box .code-label { font-size: 0.8rem; opacity: 0.9; margin-bottom: 0.35rem; }
    .req-code-box .code-value { font-size: 1.75rem; font-weight: 800; letter-spacing: 0.15em; font-family: ui-monospace, monospace; }
    .req-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 2px solid rgba(30, 58, 95, 0.08); }
    .req-actions form { display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem; }
    .req-actions .btn-approve { padding: 0.75rem 1.5rem; border-radius: 12px; font-weight: 700; font-size: 0.95rem; border: none; cursor: pointer; background: #059669; color: #fff; transition: transform 0.15s, box-shadow 0.2s; }
    .req-actions .btn-approve:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(5, 150, 105, 0.3); }
    .req-actions .btn-reject { padding: 0.75rem 1.5rem; border-radius: 12px; font-weight: 700; font-size: 0.95rem; border: 2px solid #e2e8f0; cursor: pointer; background: #fff; color: var(--petro-text); transition: border-color 0.2s, background 0.2s; }
    .req-actions .btn-reject:hover { border-color: #dc2626; background: #fef2f2; color: #991b1b; }
    .req-actions .reject-input { padding: 0.6rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.9rem; min-width: 220px; font-family: inherit; }
    .req-actions .reject-input:focus { outline: none; border-color: var(--petro-accent); }
    .alert-success { padding: 1rem 1.25rem; border-radius: 12px; margin-bottom: 1.25rem; background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .alert-danger { padding: 1rem 1.25rem; border-radius: 12px; margin-bottom: 1.25rem; background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
</style>
@endsection

@section('content')
<div class="req-page">
    <a href="{{ route('admin.station-requests.index') }}" class="req-back">← {{ __('Station requests') }}</a>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-danger">{{ session('error') }}</div>
    @endif

    <div class="req-header">
        <div class="req-order"><span>{{ __('Order number') }}:</span> {{ $request->order_number }}</div>
        <span class="req-status {{ $request->status }}">{{ __(ucfirst($request->status)) }}</span>
    </div>

    <div class="req-section">
        <h2 class="req-section-title"><span class="icon">⛽</span> {{ __('Station details') }}</h2>
        <div class="req-row">
            <span class="label">{{ __('Station name') }}</span>
            <span class="value">{{ $request->station_name }}{{ $request->station_name_ar ? ' / ' . $request->station_name_ar : '' }}</span>
        </div>
        <div class="req-row">
            <span class="label">{{ __('Address') }}</span>
            <span class="value">{{ $request->address ?? '-' }}</span>
        </div>
        @if($request->city)
        <div class="req-row">
            <span class="label">{{ __('City') }}</span>
            <span class="value">{{ app()->getLocale() === 'ar' && isset(config('sudan_cities.cities')[$request->city]) ? config('sudan_cities.cities')[$request->city] : $request->city }}</span>
        </div>
        @endif
    </div>

    <div class="req-section">
        <h2 class="req-section-title"><span class="icon">👤</span> {{ __('Contact person') }}</h2>
        <div class="req-row">
            <span class="label">{{ __('Name') }}</span>
            <span class="value">{{ $request->contact_name }}{{ $request->contact_name_ar ? ' / ' . $request->contact_name_ar : '' }}</span>
        </div>
        <div class="req-row">
            <span class="label">{{ __('Email') }}</span>
            <span class="value"><a href="mailto:{{ $request->email }}" style="color: var(--petro-primary);">{{ $request->email }}</a></span>
        </div>
        <div class="req-row">
            <span class="label">{{ __('Phone') }}</span>
            <span class="value">{{ $request->phone ?? '-' }}</span>
        </div>
        <div class="req-row">
            <span class="label">{{ __('Date') }}</span>
            <span class="value">{{ $request->created_at->format('Y-m-d H:i') }}</span>
        </div>
        @if($request->rejection_reason)
        <div class="req-row">
            <span class="label">{{ __('Rejection reason') }}</span>
            <span class="value" style="color: #991b1b;">{{ $request->rejection_reason }}</span>
        </div>
        @endif
    </div>

    @if($request->status === 'approved' && $request->station)
    <div class="req-section">
        <h2 class="req-section-title"><span class="icon">🔑</span> {{ __('Station code') }}</h2>
        <div class="req-code-box">
            <div class="code-label">{{ __('Station code') }} — {{ __('Use this code to log in as station') }}</div>
            <div class="code-value">{{ $request->station->station_code }}</div>
        </div>
        <p style="margin: 1rem 0 0; font-size: 0.9rem; color: var(--petro-muted);">{{ __('Inform the station of this code so they can log in with their email and password.') }}</p>
    </div>
    @endif

    @if($request->status === 'pending')
    <div class="req-section">
        <h2 class="req-section-title"><span class="icon">✅</span> {{ __('Approve or reject') }}</h2>
        <div class="req-actions">
            <form action="{{ route('admin.station-requests.approve', $request) }}" method="POST">
                @csrf
                <button type="submit" class="btn-approve">{{ __('Approve') }}</button>
            </form>
            <form action="{{ route('admin.station-requests.reject', $request) }}" method="POST">
                @csrf
                <input type="text" name="rejection_reason" class="reject-input" placeholder="{{ __('Rejection reason') }}" maxlength="500">
                <button type="submit" class="btn-reject">{{ __('Reject') }}</button>
            </form>
        </div>
    </div>
    @endif
</div>
@endsection
