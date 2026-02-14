@extends('layouts.dashboard')

@section('title', __('Settlement') . ' #' . $settlement->id)
@section('page-title', __('Settlement') . ' #' . $settlement->id)
@php $dashboardHomeRoute = 'admin.dashboard'; @endphp

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('styles')
<style>
    .sett-show-page { max-width: 720px; margin: 0 auto; }
    .sett-show-back {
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
    .sett-show-back:hover { color: var(--petro-primary); }

    .sett-show-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid rgba(30, 58, 95, 0.08);
    }
    .sett-show-header .sett-id { font-size: 1.5rem; font-weight: 800; color: var(--petro-primary); letter-spacing: -0.02em; }
    .sett-show-header .sett-id span { color: var(--petro-muted); font-weight: 600; font-size: 0.9rem; }
    .sett-show-status {
        padding: 0.5rem 1rem;
        border-radius: 999px;
        font-size: 0.9rem;
        font-weight: 700;
    }
    .sett-show-status.pending { background: #fef3c7; color: #92400e; }
    .sett-show-status.approved { background: #d1fae5; color: #065f46; }
    .sett-show-status.paid { background: #dbeafe; color: #1e40af; }
    .sett-show-status.rejected { background: #fee2e2; color: #991b1b; }

    .sett-show-section {
        background: var(--petro-white);
        border-radius: 20px;
        padding: 1.75rem 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
    }
    .sett-show-section-title {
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
    .sett-show-section-title .icon { font-size: 1.2rem; opacity: 0.9; }
    .sett-show-row {
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        gap: 0.5rem;
        padding: 0.65rem 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .sett-show-row:last-child { border-bottom: none; }
    .sett-show-row .label { font-weight: 600; color: var(--petro-muted); min-width: 140px; font-size: 0.9rem; }
    .sett-show-row .value { color: var(--petro-text); font-size: 0.95rem; }
    .sett-show-row .value.amount { font-weight: 700; font-size: 1.15rem; color: var(--petro-primary); }
    .sett-show-row .value.reason { color: #991b1b; }

    .sett-show-receipt-card {
        background: linear-gradient(145deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 16px;
        padding: 1.5rem;
        border: 1px solid rgba(30, 58, 95, 0.08);
        margin-top: 1rem;
    }
    .sett-show-receipt-btn {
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
    .sett-show-receipt-btn:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 8px 24px rgba(30, 58, 95, 0.25); }
    .sett-show-no-receipt { font-size: 0.9rem; color: var(--petro-muted); margin-top: 0.75rem; }

    .sett-show-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        gap: 1rem;
        margin-top: 1rem;
        padding-top: 1.5rem;
        border-top: 2px solid rgba(30, 58, 95, 0.08);
    }
    .sett-show-actions form { display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem; }
    .sett-show-actions .btn-approve {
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
    .sett-show-actions .btn-approve:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(5, 150, 105, 0.3); }
    .sett-show-actions .btn-reject {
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
    .sett-show-actions .btn-reject:hover { border-color: #dc2626; background: #fef2f2; color: #991b1b; }
    .sett-show-actions .reject-input {
        padding: 0.65rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.9rem;
        min-width: 220px;
        font-family: inherit;
    }
    .sett-show-actions .reject-input:focus { outline: none; border-color: var(--petro-accent); }
    .sett-show-actions .file-input {
        padding: 0.5rem;
        font-size: 0.9rem;
        border: 2px dashed #e2e8f0;
        border-radius: 10px;
        background: #f8fafc;
        cursor: pointer;
    }
    .sett-show-actions .file-input:focus { outline: none; border-color: var(--petro-accent); }
</style>
@endsection

@section('content')
<div class="sett-show-page">
    <a href="{{ route('admin.settlements.index') }}" class="sett-show-back">← {{ __('Back to settlements') }}</a>

    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom: 1.5rem;">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger" style="margin-bottom: 1.5rem;">{{ session('error') }}</div>
    @endif

    <div class="sett-show-header">
        <div class="sett-id"><span>{{ __('Settlement request') }} #</span>{{ $settlement->id }}</div>
        @php
            $statusClass = match($settlement->status) {
                'pending' => 'pending',
                'approved', 'paid' => $settlement->status,
                default => 'rejected',
            };
        @endphp
        <span class="sett-show-status {{ $statusClass }}">
            @if($settlement->status === 'pending') {{ __('Pending') }}
            @elseif($settlement->status === 'approved') {{ __('Approved') }}
            @elseif($settlement->status === 'paid') {{ __('Paid') }}
            @else {{ __('Rejected') }}
            @endif
        </span>
    </div>

    <div class="sett-show-section">
        <h2 class="sett-show-section-title"><span class="icon">📋</span> {{ __('Request details') }}</h2>
        <div class="sett-show-row">
            <span class="label">{{ __('Station') }}</span>
            <span class="value">{{ $settlement->station->name ?? '-' }} @if($settlement->station->name_ar ?? null)<span style="font-size:0.85rem;color:var(--petro-muted);">({{ $settlement->station->name_ar }})</span>@endif</span>
        </div>
        <div class="sett-show-row">
            <span class="label">{{ __('Amount') }}</span>
            <span class="value amount">{{ number_format($settlement->amount / 100) }} SDG</span>
        </div>
        @if($settlement->bank_details_snapshot && is_array($settlement->bank_details_snapshot))
        <div class="sett-show-row">
            <span class="label">{{ __('Bank details') }}</span>
            <span class="value">
                @foreach($settlement->bank_details_snapshot as $acc)
                    @if(is_array($acc))
                        {{ $acc['bank_name'] ?? '' }} - {{ $acc['account_number'] ?? '' }} ({{ $acc['account_name'] ?? '' }})<br>
                    @endif
                @endforeach
            </span>
        </div>
        @elseif(($settlement->station->bank_accounts ?? null) && is_array($settlement->station->bank_accounts))
        <div class="sett-show-row">
            <span class="label">{{ __('Bank details') }}</span>
            <span class="value">
                @foreach($settlement->station->bank_accounts as $acc)
                    @if(is_array($acc))
                        {{ $acc['bank_name'] ?? '' }} - {{ $acc['account_number'] ?? '' }} ({{ $acc['account_name'] ?? '' }})<br>
                    @endif
                @endforeach
            </span>
        </div>
        @endif
        <div class="sett-show-row">
            <span class="label">{{ __('Date') }}</span>
            <span class="value">{{ $settlement->created_at->format('Y-m-d H:i') }}</span>
        </div>
        @if($settlement->rejection_reason)
        <div class="sett-show-row">
            <span class="label">{{ __('Rejection reason') }}</span>
            <span class="value reason">{{ $settlement->rejection_reason }}</span>
        </div>
        @endif
        @if($settlement->approved_at)
        <div class="sett-show-row">
            <span class="label">{{ __('Processed at') }}</span>
            <span class="value">{{ $settlement->approved_at->format('Y-m-d H:i') }}</span>
        </div>
        @endif
    </div>

    <div class="sett-show-section">
        <h2 class="sett-show-section-title"><span class="icon">💳</span> {{ __('Transfer receipt') }}</h2>
        <div class="sett-show-receipt-card">
            @if($settlement->receipt_path)
            <a href="{{ route('admin.settlements.receipt', $settlement) }}" target="_blank" rel="noopener" class="sett-show-receipt-btn"><span class="icon">📄</span> {{ __('View transfer receipt') }}</a>
            @else
            <p class="sett-show-no-receipt">
                @if($settlement->status === 'pending')
                    {{ __('Attach transfer receipt when approving.') }}
                @else
                    {{ __('Transfer receipt not uploaded.') }}
                @endif
            </p>
            @endif
        </div>
    </div>

    @if($settlement->status === 'pending')
    <div class="sett-show-section">
        <h2 class="sett-show-section-title"><span class="icon">✅</span> {{ __('Approve or reject') }}</h2>
        <div class="sett-show-actions">
            <form action="{{ route('admin.settlements.approve', $settlement) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <label for="receipt" style="font-weight: 600; font-size: 0.9rem;">{{ __('Transfer receipt') }} (PDF, JPG, PNG) *</label>
                    <input type="file" id="receipt" name="receipt" class="file-input" accept=".pdf,.jpg,.jpeg,.png" required>
                    @error('receipt')<span class="error-text" style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn-approve">{{ __('Approve') }}</button>
            </form>
            <form action="{{ route('admin.settlements.reject', $settlement) }}" method="POST">
                @csrf
                <input type="text" name="rejection_reason" class="reject-input" placeholder="{{ __('Rejection reason') }}" maxlength="500">
                <button type="submit" class="btn-reject">{{ __('Reject') }}</button>
            </form>
        </div>
    </div>
    @endif
</div>
@endsection
