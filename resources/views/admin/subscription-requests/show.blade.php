@extends('layouts.dashboard')

@section('title', __('Request') . ' ' . $request->order_number)
@section('page-title', __('Request') . ' #' . $request->id)
@php $dashboardHomeRoute = 'admin.dashboard'; @endphp

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('styles')
<style>
    .req-page { max-width: 720px; margin: 0 auto; }
    .req-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid rgba(30, 58, 95, 0.08);
    }
    .req-header .req-order { font-size: 1.5rem; font-weight: 800; color: var(--petro-primary); letter-spacing: -0.02em; }
    .req-header .req-order span { color: var(--petro-muted); font-weight: 600; font-size: 0.9rem; }
    .req-status {
        padding: 0.5rem 1rem;
        border-radius: 999px;
        font-size: 0.9rem;
        font-weight: 700;
    }
    .req-status.pending { background: #fef3c7; color: #92400e; }
    .req-status.approved { background: #d1fae5; color: #065f46; }
    .req-status.rejected { background: #fee2e2; color: #991b1b; }

    .req-section {
        background: var(--petro-white);
        border-radius: 20px;
        padding: 1.75rem 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
    }
    .req-section-title {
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
    .req-section-title .icon { font-size: 1.2rem; opacity: 0.9; }
    .req-row {
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        gap: 0.5rem;
        padding: 0.6rem 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .req-row:last-child { border-bottom: none; }
    .req-row .label { font-weight: 600; color: var(--petro-muted); min-width: 140px; font-size: 0.9rem; }
    .req-row .value { color: var(--petro-text); font-size: 0.95rem; }

    .req-code-box {
        background: linear-gradient(135deg, var(--petro-primary-dark) 0%, var(--petro-primary) 100%);
        color: #fff;
        padding: 1.25rem 1.5rem;
        border-radius: 16px;
        margin-top: 1rem;
        text-align: center;
    }
    .req-code-box .code-label { font-size: 0.8rem; opacity: 0.9; margin-bottom: 0.35rem; }
    .req-code-box .code-value { font-size: 1.75rem; font-weight: 800; letter-spacing: 0.15em; font-family: ui-monospace, monospace; }

    .req-transfer-card {
        background: linear-gradient(145deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 16px;
        padding: 1.25rem 1.5rem;
        border: 1px solid rgba(30, 58, 95, 0.08);
        margin-top: 1rem;
    }
    .req-proof-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        border-radius: 12px;
        background: var(--petro-primary);
        color: #fff;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.95rem;
        margin-top: 0.75rem;
        transition: transform 0.15s, box-shadow 0.2s;
    }
    .req-proof-btn:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 8px 24px rgba(30, 58, 95, 0.25); }
    .req-proof-btn .icon { font-size: 1.1rem; }
    .req-no-proof { font-size: 0.9rem; color: var(--petro-muted); margin-top: 0.75rem; }

    .req-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 1rem;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 2px solid rgba(30, 58, 95, 0.08);
    }
    .req-actions form { display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem; }
    .req-actions .btn-approve {
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.95rem;
        border: none;
        cursor: pointer;
        background: #059669;
        color: #fff;
        transition: transform 0.15s, box-shadow 0.2s;
    }
    .req-actions .btn-approve:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(5, 150, 105, 0.3); }
    .req-actions .btn-reject {
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.95rem;
        border: 2px solid #e2e8f0;
        cursor: pointer;
        background: #fff;
        color: var(--petro-text);
        transition: border-color 0.2s, background 0.2s;
    }
    .req-actions .btn-reject:hover { border-color: #dc2626; background: #fef2f2; color: #991b1b; }
    .req-actions .reject-input {
        padding: 0.6rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.9rem;
        min-width: 220px;
        font-family: inherit;
    }
    .req-actions .reject-input:focus { outline: none; border-color: var(--petro-accent); }
    .req-back { display: inline-block; margin-bottom: 1.25rem; color: var(--petro-muted); text-decoration: none; font-weight: 600; font-size: 0.9rem; transition: color 0.2s; }
    .req-back:hover { color: var(--petro-primary); }
</style>
@endsection

@section('content')
<div class="req-page">
    <a href="{{ route('admin.subscription-requests.index') }}" class="req-back">← {{ __('Subscription requests') }}</a>

    <div class="req-header">
        <div class="req-order"><span>{{ __('Order') }}:</span> {{ $request->order_number }}</div>
        <span class="req-status {{ $request->status }}">{{ __('messages.' . $request->status) }}</span>
    </div>

    <div class="req-section">
        <h2 class="req-section-title"><span class="icon">👤</span> {{ __('Requester & contact') }}</h2>
        <div class="req-row">
            <span class="label">{{ __('Requester') }}</span>
            <span class="value">{{ $request->requester_name }} @if($request->requester_name_ar)({{ $request->requester_name_ar }})@endif</span>
        </div>
        <div class="req-row">
            <span class="label">{{ __('Email') }}</span>
            <span class="value"><a href="mailto:{{ $request->email }}" style="color: var(--petro-primary);">{{ $request->email }}</a></span>
        </div>
        <div class="req-row">
            <span class="label">{{ __('Phone') }}</span>
            <span class="value">{{ $request->phone ?? '-' }}</span>
        </div>
        @if($request->rejection_reason)
        <div class="req-row">
            <span class="label">{{ __('Rejection reason') }}</span>
            <span class="value" style="color: #991b1b;">{{ $request->rejection_reason }}</span>
        </div>
        @endif
    </div>

    <div class="req-section">
        <h2 class="req-section-title"><span class="icon">📦</span> {{ __('Plan & type') }}</h2>
        <div class="req-row">
            <span class="label">{{ __('Plan') }}</span>
            <span class="value">{{ app()->getLocale() === 'ar' && $request->plan && $request->plan->name_ar ? $request->plan->name_ar : ($request->plan->name ?? '-') }}</span>
        </div>
        <div class="req-row">
            <span class="label">{{ __('Requester type') }}</span>
            <span class="value">{{ $request->requester_type ? __(''.ucfirst($request->requester_type)) : '-' }}</span>
        </div>
        @if($request->status === 'approved' && $request->organization)
        <div class="req-code-box">
            <div class="code-label">{{ __('Company code') }} — {{ __('Use this code to log in with your email and password.') }}</div>
            <div class="code-value">{{ $request->organization->company_code }}</div>
        </div>
        @endif
    </div>

    <div class="req-section">
        <h2 class="req-section-title"><span class="icon">💳</span> {{ __('View transfer') }}</h2>
        <div class="req-transfer-card">
            <div class="req-row">
                <span class="label">{{ __('Amount paid') }}</span>
                <span class="value" style="font-weight: 700;">{{ $request->amount_paid_sdg ? number_format($request->amount_paid_sdg / 100) . ' SDG' : '-' }}</span>
            </div>
            <div class="req-row">
                <span class="label">{{ __('Bank reference') }}</span>
                <span class="value">{{ $request->bank_reference ?? '-' }}</span>
            </div>
            @if($request->transfer_notes)
            <div class="req-row">
                <span class="label">{{ __('Transfer notes') }}</span>
                <span class="value">{{ $request->transfer_notes }}</span>
            </div>
            @endif
            @if($request->proof_path)
            <a href="{{ route('admin.subscription-requests.proof', $request) }}" target="_blank" rel="noopener" class="req-proof-btn"><span class="icon">📄</span> {{ __('View payment proof') }}</a>
            @else
            <p class="req-no-proof">{{ __('Payment proof not uploaded.') }}</p>
            @endif
        </div>
    </div>

    @if($request->status === 'pending')
    <div class="req-section">
        <h2 class="req-section-title"><span class="icon">✅</span> {{ __('Approve or reject') }}</h2>
        <div class="req-actions">
            <form action="{{ route('admin.subscription-requests.approve', $request) }}" method="POST">
                @csrf
                <button type="submit" class="btn-approve">{{ __('Approve') }}</button>
            </form>
            <form action="{{ route('admin.subscription-requests.reject', $request) }}" method="POST">
                @csrf
                <input type="text" name="rejection_reason" class="reject-input" placeholder="{{ __('Rejection reason') }}" maxlength="500">
                <button type="submit" class="btn-reject">{{ __('Reject') }}</button>
            </form>
        </div>
    </div>
    @endif
</div>
@endsection
