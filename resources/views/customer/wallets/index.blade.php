@extends('layouts.customer-dashboard')
@section('title', __('Wallets'))
@section('page-title', __('Wallets'))
@php $dashboardHomeRoute = 'customer.dashboard'; @endphp
@section('sidebar')
    @include('customer.partials.sidebar')
@endsection

@section('page-styles')
<style>
    .wallet-page { max-width: 900px; margin: 0 auto; }
    .wallet-hero {
        background: linear-gradient(135deg, var(--petro-primary-dark) 0%, var(--petro-primary) 50%, #2a4a6f 100%);
        border-radius: 24px;
        padding: 2rem 2.25rem;
        margin-bottom: 2rem;
        color: #fff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(30, 58, 95, 0.25);
    }
    .wallet-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 60%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
        pointer-events: none;
    }
    .wallet-hero .hero-label { font-size: 0.85rem; opacity: 0.9; margin-bottom: 0.5rem; letter-spacing: 0.05em; }
    .wallet-hero .hero-balance { font-size: 2.5rem; font-weight: 800; letter-spacing: -0.02em; line-height: 1.2; }
    .wallet-hero .hero-currency { font-size: 1.1rem; opacity: 0.9; margin-top: 0.35rem; }
    .wallet-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 0.75rem;
        margin-top: 1.5rem;
    }
    .wallet-actions .w-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.75rem 1rem;
        border-radius: 14px;
        background: rgba(255,255,255,0.15);
        color: #fff;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        border: 1px solid rgba(255,255,255,0.2);
        transition: background 0.2s, transform 0.15s;
        cursor: pointer;
    }
    .wallet-actions .w-btn:hover { background: rgba(255,255,255,0.25); transform: translateY(-2px); color: #fff; }
    .wallet-actions .w-btn .w-btn-icon { font-size: 1.25rem; }

    .wallet-section {
        background: var(--petro-white);
        border-radius: 20px;
        padding: 1.75rem 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
    }
    .wallet-section-title {
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--petro-primary);
        margin: 0 0 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .wallet-section-title .icon { font-size: 1.35rem; opacity: 0.9; }
    .wallet-section-desc { font-size: 0.9rem; color: var(--petro-muted); margin: 0 0 1.25rem; line-height: 1.5; }

    .bank-cards { display: flex; flex-direction: column; gap: 1rem; }
    .bank-card {
        background: linear-gradient(145deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 16px;
        padding: 1.25rem 1.5rem;
        border: 1px solid rgba(30, 58, 95, 0.08);
    }
    .bank-card .bank-name { font-weight: 700; color: var(--petro-primary); font-size: 1rem; margin-bottom: 0.75rem; }
    .bank-card .bank-row { display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.4rem; font-size: 0.9rem; }
    .bank-card .bank-row:last-child { margin-bottom: 0; }
    .bank-card .bank-row strong { min-width: 110px; color: var(--petro-muted); font-weight: 600; }
    .bank-card .bank-row .copy-num { font-family: ui-monospace, monospace; font-weight: 600; color: var(--petro-text); }

    .wallet-form .form-group { margin-bottom: 1.25rem; }
    .wallet-form .form-group label { display: block; margin-bottom: 0.45rem; font-weight: 600; font-size: 0.9rem; color: var(--petro-text); }
    .wallet-form .form-control { width: 100%; padding: 0.75rem 1rem; border: 2px solid #e2e8f0; border-radius: 12px; font-family: inherit; font-size: 0.95rem; transition: border-color 0.2s; }
    .wallet-form .form-control:focus { outline: none; border-color: var(--petro-accent); }
    .wallet-form .form-hint { font-size: 0.8rem; color: var(--petro-muted); margin-top: 0.35rem; }
    .wallet-form .btn-submit { padding: 0.85rem 1.75rem; border-radius: 12px; font-weight: 700; font-size: 1rem; border: none; cursor: pointer; background: var(--petro-primary); color: #fff; transition: transform 0.15s, box-shadow 0.2s; }
    .wallet-form .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(30, 58, 95, 0.2); }

    .transfer-inline {
        display: grid;
        grid-template-columns: 1fr 1fr auto;
        gap: 1rem;
        align-items: end;
    }
    @media (max-width: 640px) { .transfer-inline { grid-template-columns: 1fr; } }
    .transfer-inline .form-group { margin-bottom: 0; }

    .deposit-list { list-style: none; margin: 0; padding: 0; }
    .deposit-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        padding: 1rem 0;
        border-bottom: 1px solid #eee;
    }
    .deposit-item:last-child { border-bottom: none; padding-bottom: 0; }
    .deposit-item .deposit-amount { font-weight: 700; font-size: 1.1rem; color: var(--petro-primary); }
    .deposit-item .deposit-meta { font-size: 0.85rem; color: var(--petro-muted); }
    .deposit-item .deposit-status {
        padding: 0.35rem 0.75rem;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    .deposit-item .deposit-status.pending { background: #fef3c7; color: #92400e; }
    .deposit-item .deposit-status.approved { background: #d1fae5; color: #065f46; }
    .deposit-item .deposit-status.rejected { background: #fee2e2; color: #991b1b; }
    .wallet-empty { text-align: center; padding: 2rem; color: var(--petro-muted); font-size: 0.95rem; }
    .pagination-wrap { margin-top: 1.25rem; }
</style>
@endsection

@section('content')
<div class="wallet-page">
    <div class="wallet-hero">
        <div class="hero-label">{{ __('Main balance') }}</div>
        <div class="hero-balance">{{ number_format($mainWallet->balance / 100) }}</div>
        <div class="hero-currency">SDG</div>
        <div class="wallet-actions">
            <a href="#top-up" class="w-btn"><span class="w-btn-icon">↑</span> {{ __('Request wallet top-up') }}</a>
            @if($vehicles->isNotEmpty())
            <a href="#transfer" class="w-btn"><span class="w-btn-icon">→</span> {{ __('Transfer to vehicle') }}</a>
            @endif
        </div>
    </div>

    @if(count($bankAccounts) > 0)
    <div class="wallet-section" id="accounts">
        <h2 class="wallet-section-title"><span class="icon">🏦</span> {{ __('Company accounts for transfer') }}</h2>
        <p class="wallet-section-desc">{{ __('Transfer the amount to one of the accounts below, then submit a deposit request with the transfer proof.') }}</p>
        <div class="bank-cards">
            @foreach($bankAccounts as $acc)
            <div class="bank-card">
                <div class="bank-name">{{ $acc['bank_name'] ?? '' }}</div>
                <div class="bank-row"><strong>{{ __('Account name') }}</strong> <span>{{ $acc['account_name'] ?? '-' }}</span></div>
                <div class="bank-row"><strong>{{ __('Account number') }}</strong> <span class="copy-num">{{ $acc['account_number'] ?? '-' }}</span></div>
                <div class="bank-row"><strong>{{ __('Currency') }}</strong> <span>{{ $acc['currency'] ?? 'SDG' }}</span></div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="wallet-section" id="top-up">
        <h2 class="wallet-section-title"><span class="icon">💳</span> {{ __('Request wallet top-up') }}</h2>
        <p class="wallet-section-desc">{{ __('After transferring to the company account, submit the amount and attach the transfer proof. Admin will approve and credit your main wallet.') }}</p>
        <form action="{{ route('customer.wallets.deposit-request') }}" method="POST" enctype="multipart/form-data" class="wallet-form">
            @csrf
            <div class="form-group">
                <label>{{ __('Amount (SDG)') }}</label>
                <input type="number" name="amount" class="form-control" min="1" value="{{ old('amount') }}" required placeholder="0">
            </div>
            <div class="form-group">
                <label>{{ __('Bank reference') }}</label>
                <input type="text" name="bank_reference" class="form-control" value="{{ old('bank_reference') }}" placeholder="{{ __('Transfer reference from bank') }}">
            </div>
            <div class="form-group">
                <label>{{ __('Notes') }}</label>
                <textarea name="notes" class="form-control" rows="2" placeholder="{{ __('Optional notes') }}">{{ old('notes') }}</textarea>
            </div>
            <div class="form-group">
                <label>{{ __('Transfer proof') }}</label>
                <input type="file" name="proof" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                <p class="form-hint">{{ __('Image or PDF, max 5MB') }}</p>
            </div>
            <button type="submit" class="btn-submit">{{ __('Submit deposit request') }}</button>
        </form>
    </div>

    @if($vehicles->isNotEmpty())
    <div class="wallet-section" id="transfer">
        <h2 class="wallet-section-title"><span class="icon">🚗</span> {{ __('Transfer to vehicle') }}</h2>
        <p class="wallet-section-desc">{{ __('Transfer from your main wallet to a vehicle wallet.') }}</p>
        <form action="{{ route('customer.wallets.transfer') }}" method="POST" class="wallet-form">
            @csrf
            <div class="transfer-inline">
                <div class="form-group">
                    <label>{{ __('Vehicle') }}</label>
                    <select name="vehicle_id" class="form-control" required>
                        @foreach($vehicles as $v)
                        <option value="{{ $v->id }}">{{ $v->plate }} @if($v->wallet) ({{ number_format($v->wallet->balance / 100) }} SDG) @endif</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>{{ __('Amount (SDG)') }}</label>
                    <input type="number" name="amount" class="form-control" min="1" required placeholder="0">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn-submit">{{ __('Transfer') }}</button>
                </div>
            </div>
        </form>
    </div>
    @endif

    <div class="wallet-section" id="deposits">
        <h2 class="wallet-section-title"><span class="icon">📋</span> {{ __('My deposit requests') }}</h2>
        <p class="wallet-section-desc">{{ __('History of your top-up requests and their status.') }}</p>
        @if($deposits->isEmpty())
        <div class="wallet-empty">{{ __('No deposit requests yet.') }}</div>
        @else
        <ul class="deposit-list">
            @foreach($deposits as $d)
            <li class="deposit-item">
                <div>
                    <span class="deposit-amount">{{ number_format($d->amount / 100) }} SDG</span>
                    <div class="deposit-meta">#{{ $d->id }} · {{ $d->bank_reference ?: '-' }} · {{ $d->created_at->format('Y-m-d H:i') }}</div>
                </div>
                <span class="deposit-status {{ $d->status }}">{{ $d->status === 'pending' ? __('Pending') : ($d->status === 'approved' ? __('Approved') : __('Rejected')) }}</span>
            </li>
            @endforeach
        </ul>
        <div class="pagination-wrap">{{ $deposits->links() }}</div>
        @endif
    </div>
</div>
@endsection
