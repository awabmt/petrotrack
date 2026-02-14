@extends('layouts.dashboard')

@section('title', __('Deposit') . ' #' . $deposit->id)
@section('page-title', __('Deposit') . ' #' . $deposit->id)
@php $dashboardHomeRoute = 'admin.dashboard'; @endphp

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('styles')
<style>
    .dep-show-page { max-width: 720px; margin: 0 auto; }
    .dep-show-back {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        margin-bottom: 1.25rem;
        color: var(--petro-muted);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: color 0.2s;
    }
    .dep-show-back:hover { color: var(--petro-primary); }

    .dep-show-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid rgba(30, 58, 95, 0.08);
    }
    .dep-show-header .dep-id { font-size: 1.5rem; font-weight: 800; color: var(--petro-primary); letter-spacing: -0.02em; }
    .dep-show-header .dep-id span { color: var(--petro-muted); font-weight: 600; font-size: 0.9rem; }
    .dep-show-status {
        padding: 0.5rem 1rem;
        border-radius: 999px;
        font-size: 0.9rem;
        font-weight: 700;
    }
    .dep-show-status.pending { background: #fef3c7; color: #92400e; }
    .dep-show-status.approved { background: #d1fae5; color: #065f46; }
    .dep-show-status.rejected { background: #fee2e2; color: #991b1b; }

    .dep-show-section {
        background: var(--petro-white);
        border-radius: 20px;
        padding: 1.75rem 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
    }
    .dep-show-section-title {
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
    .dep-show-section-title .icon { font-size: 1.2rem; opacity: 0.9; }
    .dep-show-row {
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        gap: 0.5rem;
        padding: 0.65rem 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .dep-show-row:last-child { border-bottom: none; }
    .dep-show-row .label { font-weight: 600; color: var(--petro-muted); min-width: 140px; font-size: 0.9rem; }
    .dep-show-row .value { color: var(--petro-text); font-size: 0.95rem; }
    .dep-show-row .value.amount { font-weight: 700; font-size: 1.15rem; color: var(--petro-primary); }
    .dep-show-row .value.reason { color: #991b1b; }

    .dep-show-proof-card {
        background: linear-gradient(145deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 16px;
        padding: 1.5rem;
        border: 1px solid rgba(30, 58, 95, 0.08);
        margin-top: 1rem;
    }
    .dep-show-proof-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.85rem 1.5rem;
        border-radius: 12px;
        background: var(--petro-primary);
        color: #fff;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.95rem;
        margin-top: 0.75rem;
        transition: transform 0.15s, box-shadow 0.2s;
    }
    .dep-show-proof-btn:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 8px 24px rgba(30, 58, 95, 0.25); }
    .dep-show-proof-btn .icon { font-size: 1.1rem; }
    .dep-show-no-proof { font-size: 0.9rem; color: var(--petro-muted); margin-top: 0.75rem; }

    .dep-show-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 1rem;
        margin-top: 1rem;
        padding-top: 1.5rem;
        border-top: 2px solid rgba(30, 58, 95, 0.08);
    }
    .dep-show-actions form { display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem; }
    .dep-show-actions .btn-approve {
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
    .dep-show-actions .btn-approve:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(5, 150, 105, 0.3); }
    .dep-show-actions .btn-reject {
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
    .dep-show-actions .btn-reject:hover { border-color: #dc2626; background: #fef2f2; color: #991b1b; }
    .dep-show-actions .reject-input {
        padding: 0.65rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.9rem;
        min-width: 220px;
        font-family: inherit;
    }
    .dep-show-actions .reject-input:focus { outline: none; border-color: var(--petro-accent); }
</style>
@endsection

@section('content')
<div class="dep-show-page">
    <a href="{{ route('admin.deposits.index') }}" class="dep-show-back">← {{ __('Back to deposits') }}</a>

    <div class="dep-show-header">
        <div class="dep-id"><span>{{ __('Deposit request') }} #</span>{{ $deposit->id }}</div>
        <span class="dep-show-status {{ $deposit->status }}">
            {{ $deposit->status === 'pending' ? __('Pending') : ($deposit->status === 'approved' ? __('Approved') : __('Rejected')) }}
        </span>
    </div>

    <div class="dep-show-section">
        <h2 class="dep-show-section-title"><span class="icon">📋</span> {{ __('Request details') }}</h2>
        <div class="dep-show-row">
            <span class="label">{{ __('Organization') }}</span>
            <span class="value">{{ $deposit->organization->name ?? '-' }} @if($deposit->organization->name_ar)<span style="font-size:0.85rem;color:var(--petro-muted);">({{ $deposit->organization->name_ar }})</span>@endif</span>
        </div>
        <div class="dep-show-row">
            <span class="label">{{ __('Amount') }}</span>
            <span class="value amount">{{ number_format($deposit->amount / 100) }} SDG</span>
        </div>
        <div class="dep-show-row">
            <span class="label">{{ __('Bank reference') }}</span>
            <span class="value">{{ $deposit->bank_reference ?? '-' }}</span>
        </div>
        @if($deposit->notes)
        <div class="dep-show-row">
            <span class="label">{{ __('Notes') }}</span>
            <span class="value">{{ $deposit->notes }}</span>
        </div>
        @endif
        <div class="dep-show-row">
            <span class="label">{{ __('Date') }}</span>
            <span class="value">{{ $deposit->created_at->format('Y-m-d H:i') }}</span>
        </div>
        @if($deposit->rejection_reason)
        <div class="dep-show-row">
            <span class="label">{{ __('Rejection reason') }}</span>
            <span class="value reason">{{ $deposit->rejection_reason }}</span>
        </div>
        @endif
        @if($deposit->approved_at)
        <div class="dep-show-row">
            <span class="label">{{ __('Processed at') }}</span>
            <span class="value">{{ $deposit->approved_at->format('Y-m-d H:i') }}</span>
        </div>
        @endif
    </div>

    <div class="dep-show-section">
        <h2 class="dep-show-section-title"><span class="icon">💳</span> {{ __('View transfer proof') }}</h2>
        <div class="dep-show-proof-card">
            @if($deposit->proof_path)
            <a href="{{ route('admin.deposits.proof', $deposit) }}" target="_blank" rel="noopener" class="dep-show-proof-btn"><span class="icon">📄</span> {{ __('View payment proof') }}</a>
            @else
            <p class="dep-show-no-proof">{{ __('Payment proof not uploaded.') }}</p>
            @endif
        </div>
    </div>

    @if($deposit->status === 'pending')
    <div class="dep-show-section">
        <h2 class="dep-show-section-title"><span class="icon">✅</span> {{ __('Approve or reject') }}</h2>
        <div class="dep-show-actions">
            <form action="{{ route('admin.deposits.approve', $deposit) }}" method="POST">
                @csrf
                <button type="submit" class="btn-approve">{{ __('Approve') }}</button>
            </form>
            <form action="{{ route('admin.deposits.reject', $deposit) }}" method="POST">
                @csrf
                <input type="text" name="rejection_reason" class="reject-input" placeholder="{{ __('Rejection reason') }}" maxlength="500">
                <button type="submit" class="btn-reject">{{ __('Reject') }}</button>
            </form>
        </div>
    </div>
    @endif
</div>
@endsection
