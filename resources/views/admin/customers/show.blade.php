@extends('layouts.dashboard')

@section('title', ($customer->name ?? '') . ' – ' . __('Customers'))
@section('page-title', $customer->company_code ?? $customer->name)
@php $dashboardHomeRoute = 'admin.dashboard'; @endphp

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('styles')
<style>
    .cust-page { max-width: 1280px; margin: 0 auto; padding-bottom: 2rem; }
    .cust-back {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1.25rem;
        color: var(--petro-muted);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: color 0.2s, transform 0.2s;
    }
    .cust-back:hover { color: var(--petro-primary); transform: translateX({{ app()->getLocale() === 'ar' ? '4px' : '-4px' }}); }
    html[dir="rtl"] .cust-back:hover { transform: translateX(-4px); }
    .cust-back .arr { font-size: 1.1em; }

    /* —— Hero: full-width card —— */
    .cust-hero {
        border-radius: 24px;
        overflow: hidden;
        margin-bottom: 2rem;
        position: relative;
        box-shadow: 0 24px 48px rgba(30, 58, 95, 0.12);
        min-height: 180px;
    }
    .cust-hero-bg {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 40%, #1e40af 100%);
    }
    .cust-hero-bg::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse 80% 60% at 70% 20%, rgba(232, 149, 46, 0.15) 0%, transparent 50%);
        pointer-events: none;
    }
    .cust-hero-inner {
        position: relative;
        z-index: 1;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        padding: 2rem 2.5rem;
    }
    .cust-hero-left {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        flex-wrap: wrap;
    }
    .cust-hero-avatar {
        width: 72px;
        height: 72px;
        border-radius: 20px;
        background: rgba(255,255,255,0.15);
        border: 2px solid rgba(255,255,255,0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        font-weight: 800;
        color: #fff;
        flex-shrink: 0;
    }
    .cust-hero-info h1 {
        margin: 0 0 0.25rem;
        font-size: 1.65rem;
        font-weight: 800;
        color: #fff;
        letter-spacing: -0.02em;
    }
    .cust-hero-info .name-ar { font-size: 1rem; color: rgba(255,255,255,0.85); margin-bottom: 0.5rem; }
    .cust-hero-info .code-pill {
        display: inline-block;
        background: rgba(255,255,255,0.2);
        color: #fff;
        padding: 0.35rem 0.85rem;
        border-radius: 999px;
        font-family: ui-monospace, monospace;
        font-size: 0.9rem;
        font-weight: 700;
        letter-spacing: 0.05em;
    }
    .cust-hero-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        margin-top: 0.75rem;
        font-size: 0.9rem;
        color: rgba(255,255,255,0.9);
    }
    .cust-hero-meta span { display: inline-flex; align-items: center; gap: 0.35rem; }
    .cust-hero-status {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        margin-top: 0.5rem;
        font-size: 0.85rem;
        font-weight: 600;
    }
    .cust-hero-status .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #4ade80;
    }
    .cust-hero-status.inactive .dot { background: #94a3b8; }
    .cust-hero-status span:last-child { color: rgba(255,255,255,0.95); }

    .cust-hero-balance {
        text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};
        padding: 1rem 1.5rem;
        background: rgba(255,255,255,0.08);
        border-radius: 16px;
        border: 1px solid rgba(255,255,255,0.12);
    }
    .cust-hero-balance .lbl { font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: rgba(255,255,255,0.7); margin-bottom: 0.35rem; }
    .cust-hero-balance .val { font-size: 2rem; font-weight: 800; color: #fff; line-height: 1.2; }
    .cust-hero-balance .cur { font-size: 0.95rem; color: rgba(255,255,255,0.8); margin-top: 0.2rem; }

    /* —— KPI row —— */
    .cust-kpis {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        margin-bottom: 2rem;
    }
    @media (max-width: 900px) { .cust-kpis { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 480px) { .cust-kpis { grid-template-columns: 1fr; } }
    .cust-kpi {
        background: var(--petro-white);
        border-radius: 16px;
        padding: 1.25rem 1.5rem;
        box-shadow: 0 4px 20px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .cust-kpi:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(30, 58, 95, 0.1); }
    .cust-kpi .ico { font-size: 1.5rem; margin-bottom: 0.5rem; display: block; }
    .cust-kpi .val { font-size: 1.4rem; font-weight: 800; color: var(--petro-text); line-height: 1.2; }
    .cust-kpi .lbl { font-size: 0.75rem; color: var(--petro-muted); text-transform: uppercase; letter-spacing: 0.04em; margin-top: 0.25rem; }
    .cust-kpi.primary .val { color: var(--petro-primary); }
    .cust-kpi.gold .val { color: #b45309; }
    .cust-kpi.green .val { color: #047857; }
    .cust-kpi.teal .val { color: #0d9488; }

    /* —— Layout: sidebar + main —— */
    .cust-layout {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 1.75rem;
    }
    @media (max-width: 960px) { .cust-layout { grid-template-columns: 1fr; } }
    .cust-side { display: flex; flex-direction: column; gap: 1.25rem; }
    .cust-card {
        background: var(--petro-white);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
    }
    .cust-card-head {
        padding: 1rem 1.35rem;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--petro-muted);
        border-bottom: 2px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .cust-card-head .bar { width: 4px; height: 1.2em; border-radius: 2px; background: var(--petro-primary); }
    .cust-card-body { padding: 1.25rem 1.35rem; }
    .cust-card-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.6rem 0;
        font-size: 0.9rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .cust-card-row:last-child { border-bottom: none; }
    .cust-card-row .k { color: var(--petro-muted); }
    .cust-card-row .v { font-weight: 600; color: var(--petro-text); }
    .cust-card-row .v.code { font-family: ui-monospace, monospace; color: var(--petro-primary); }
    .cust-pill {
        display: inline-block;
        padding: 0.25rem 0.65rem;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
    }
    .cust-pill.green { background: #d1fae5; color: #065f46; }
    .cust-pill.gray { background: #f1f5f9; color: #64748b; }
    .cust-user-row {
        padding: 0.65rem 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.9rem;
    }
    .cust-user-row:last-child { border-bottom: none; }
    .cust-user-row .email { font-size: 0.85rem; color: var(--petro-muted); }

    .cust-main { display: flex; flex-direction: column; gap: 1.75rem; }
    .cust-section {
        background: var(--petro-white);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
    }
    .cust-section-head {
        padding: 1rem 1.5rem;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--petro-primary);
        background: linear-gradient(180deg, #fafbfc 0%, #f8fafc 100%);
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }
    .cust-section-head .ico { font-size: 1.15rem; opacity: 0.9; }
    .cust-section-body { padding: 0; }
    .cust-section-body .table-wrap { overflow-x: auto; }
    .cust-section-body table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
    .cust-section-body th {
        padding: 0.85rem 1.25rem;
        text-align: start;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--petro-muted);
        background: #fafbfc;
        border-bottom: 1px solid #e2e8f0;
    }
    .cust-section-body td { padding: 0.85rem 1.25rem; border-bottom: 1px solid #f1f5f9; }
    .cust-section-body tbody tr:hover { background: #fafbfc; }
    .cust-section-body tbody tr:last-child td { border-bottom: none; }
    .cust-section-body .amt-in { color: #059669; font-weight: 700; }
    .cust-section-body .amt-out { color: #dc2626; font-weight: 700; }
    .cust-section-body .type-tag {
        display: inline-block;
        padding: 0.25rem 0.6rem;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .cust-section-body .type-tag.deposit { background: #d1fae5; color: #065f46; }
    .cust-section-body .type-tag.fueling { background: #fef3c7; color: #92400e; }
    .cust-section-body .type-tag.transfer_in { background: #dbeafe; color: #1d4ed8; }
    .cust-section-body .type-tag.transfer_out { background: #e0e7ff; color: #4338ca; }
    .cust-section-body .type-tag.allocation { background: #e0e7ff; color: #4338ca; }
    .cust-section-body .type-tag.refund { background: #d1fae5; color: #065f46; }
    .cust-section-body .type-tag.adjustment { background: #f3e8ff; color: #6b21a8; }
    .cust-section-body .empty {
        text-align: center;
        padding: 2.5rem 1.5rem;
        color: var(--petro-muted);
        font-size: 0.95rem;
    }

    /* —— Balances grid in main —— */
    .cust-balance-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 1rem;
        padding: 1.5rem;
    }
    .cust-balance-item {
        background: linear-gradient(145deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 14px;
        padding: 1rem 1.25rem;
        border: 1px solid #e2e8f0;
        transition: transform 0.2s;
    }
    .cust-balance-item:hover { transform: translateY(-2px); }
    .cust-balance-item .wallet-name { font-size: 0.8rem; color: var(--petro-muted); font-weight: 600; margin-bottom: 0.35rem; }
    .cust-balance-item .wallet-amt { font-size: 1.2rem; font-weight: 800; color: #059669; }
    .cust-balance-item.total {
        background: linear-gradient(145deg, #ecfdf5 0%, #d1fae5 100%);
        border-color: #a7f3d0;
    }
    .cust-balance-item.total .wallet-amt { font-size: 1.35rem; color: #047857; }
    .cust-reset-pin-form { margin-top: 0.6rem; }
    .cust-reset-pin-btn {
        font-size: 0.7rem;
        font-weight: 600;
        padding: 0.35rem 0.65rem;
        background: var(--petro-primary);
        color: #fff;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: opacity 0.2s, transform 0.2s;
    }
    .cust-reset-pin-btn:hover { opacity: 0.9; transform: translateY(-1px); }
</style>
@endsection

@section('content')
<div class="cust-page">
    <a href="{{ route('admin.customers.index') }}" class="cust-back">
        <span class="arr">{{ app()->getLocale() === 'ar' ? '→' : '←' }}</span>
        {{ __('Customers') }}
    </a>

    <div class="cust-hero">
        <div class="cust-hero-bg"></div>
        <div class="cust-hero-inner">
            <div class="cust-hero-left">
                <div class="cust-hero-avatar">{{ mb_substr($customer->name ?? 'O', 0, 1) }}</div>
                <div class="cust-hero-info">
                    <span class="code-pill">{{ $customer->company_code ?? '–' }}</span>
                    <h1>{{ $customer->name ?? '–' }}</h1>
                    @if($customer->name_ar)<div class="name-ar">{{ $customer->name_ar }}</div>@endif
                    <div class="cust-hero-meta">
                        @if($customer->email)<span>✉ {{ $customer->email }}</span>@endif
                        @if($customer->phone)<span>📞 {{ $customer->phone }}</span>@endif
                        <span>🚗 {{ $vehicles->count() }} {{ __('Vehicles') }}</span>
                    </div>
                    <div class="cust-hero-status {{ $customer->is_active ? '' : 'inactive' }}">
                        <span class="dot"></span>
                        <span>{{ $customer->is_active ? __('Active') : __('Inactive') }}</span>
                    </div>
                </div>
            </div>
            <div class="cust-hero-balance">
                <div class="lbl">{{ __('Total balance') }}</div>
                <div class="val">{{ number_format($totalBalance / 100) }}</div>
                <div class="cur">SDG</div>
            </div>
        </div>
    </div>

    <div class="cust-kpis">
        <div class="cust-kpi primary">
            <span class="ico">💰</span>
            <div class="val">{{ number_format(($mainWallet->balance ?? 0) / 100) }}</div>
            <div class="lbl">{{ __('Main balance') }} (SDG)</div>
        </div>
        <div class="cust-kpi teal">
            <span class="ico">🚗</span>
            <div class="val">{{ $vehicles->count() }}</div>
            <div class="lbl">{{ __('Vehicles') }}</div>
        </div>
        @if($customer->activeSubscription && $customer->activeSubscription->plan)
        <div class="cust-kpi gold">
            <span class="ico">📋</span>
            <div class="val" style="font-size: 1rem;">{{ app()->getLocale() === 'ar' && $customer->activeSubscription->plan->name_ar ? $customer->activeSubscription->plan->name_ar : $customer->activeSubscription->plan->name }}</div>
            <div class="lbl">{{ __('Plan') }}</div>
        </div>
        @else
        <div class="cust-kpi">
            <span class="ico">📋</span>
            <div class="val" style="font-size: 0.95rem;">–</div>
            <div class="lbl">{{ __('Plan') }}</div>
        </div>
        @endif
        @if(isset($pendingDepositsCount) && $pendingDepositsCount > 0)
        <div class="cust-kpi gold">
            <span class="ico">📥</span>
            <div class="val">{{ $pendingDepositsCount }}</div>
            <div class="lbl">{{ __('Pending') }} {{ __('Deposits') }}</div>
        </div>
        @else
        <div class="cust-kpi">
            <span class="ico">📥</span>
            <div class="val">0</div>
            <div class="lbl">{{ __('Pending') }} {{ __('Deposits') }}</div>
        </div>
        @endif
    </div>

    <div class="cust-layout">
        <aside class="cust-side">
            <div class="cust-card">
                <div class="cust-card-head"><span class="bar"></span> {{ __('Details') }}</div>
                <div class="cust-card-body">
                    <div class="cust-card-row"><span class="k">{{ __('Company code') }}</span><span class="v code">{{ $customer->company_code ?? '–' }}</span></div>
                    <div class="cust-card-row"><span class="k">{{ __('Type') }}</span><span class="v">{{ $customer->type ? __(ucfirst($customer->type)) : '–' }}</span></div>
                    <div class="cust-card-row"><span class="k">{{ __('Email') }}</span><span class="v">{{ $customer->email ?? '–' }}</span></div>
                    <div class="cust-card-row"><span class="k">{{ __('Phone') }}</span><span class="v">{{ $customer->phone ?? '–' }}</span></div>
                    @if($customer->address)<div class="cust-card-row"><span class="k">{{ __('Address') }}</span><span class="v">{{ Str::limit($customer->address, 28) }}</span></div>@endif
                    @if($customer->tax_id)<div class="cust-card-row"><span class="k">{{ __('Tax ID') }}</span><span class="v">{{ $customer->tax_id }}</span></div>@endif
                </div>
            </div>
            <div class="cust-card">
                <div class="cust-card-head"><span class="bar"></span> {{ __('Subscription') }}</div>
                <div class="cust-card-body">
                    @if($customer->activeSubscription && $customer->activeSubscription->plan)
                    <div class="cust-card-row"><span class="k">{{ __('Plan') }}</span><span class="v">{{ app()->getLocale() === 'ar' && $customer->activeSubscription->plan->name_ar ? $customer->activeSubscription->plan->name_ar : $customer->activeSubscription->plan->name }}</span></div>
                    <div class="cust-card-row"><span class="k">{{ __('Ends') }}</span><span class="v">{{ $customer->activeSubscription->ends_at->format('Y-m-d') }}</span></div>
                    <div class="cust-card-row"><span class="k">{{ __('Vehicles') }}</span><span class="v">{{ $vehicles->count() }} / {{ $customer->vehicleLimit() === null ? __('Unlimited') : $customer->vehicleLimit() }}</span></div>
                    @else
                    <p style="margin: 0; font-size: 0.9rem; color: var(--petro-muted);">{{ __('No active subscription.') }}</p>
                    @endif
                </div>
            </div>
            <div class="cust-card">
                <div class="cust-card-head"><span class="bar"></span> {{ __('Users') }}</div>
                <div class="cust-card-body">
                    @if($customer->users->isEmpty())
                    <p style="margin: 0; font-size: 0.9rem; color: var(--petro-muted);">{{ __('No users.') }}</p>
                    @else
                    @foreach($customer->users as $u)
                    <div class="cust-user-row">{{ $u->name }} @if($u->name_ar)({{ $u->name_ar }})@endif<br><span class="email">{{ $u->email }}</span></div>
                    @endforeach
                    @endif
                </div>
            </div>
        </aside>

        <main class="cust-main">
            <section class="cust-section">
                <div class="cust-section-head"><span class="ico">💰</span> {{ __('Balances') }}</div>
                <div class="cust-balance-grid">
                    <div class="cust-balance-item">
                        <div class="wallet-name">{{ __('Main') }}</div>
                        <div class="wallet-amt">{{ number_format(($mainWallet->balance ?? 0) / 100) }} SDG</div>
                    </div>
                    @foreach($vehicles as $v)
                    <div class="cust-balance-item">
                        <div class="wallet-name">{{ $v->plate }} @if($v->brand || $v->model)<span style="font-weight:400;">— {{ trim(($v->brand ?? '') . ' ' . ($v->model ?? '')) }}</span>@endif</div>
                        <div class="wallet-amt">{{ number_format(($v->wallet->balance ?? 0) / 100) }} SDG</div>
                        <form method="post" action="{{ route('admin.customers.vehicles.reset-pin', [$customer, $v]) }}" class="cust-reset-pin-form" onsubmit="return confirm({{ json_encode(__('Reset PIN for :plate? A new PIN will be shown once.', ['plate' => $v->plate])) }});">
                            @csrf
                            <button type="submit" class="cust-reset-pin-btn">{{ __('Reset PIN') }}</button>
                        </form>
                    </div>
                    @endforeach
                    <div class="cust-balance-item total">
                        <div class="wallet-name">{{ __('Total balance') }}</div>
                        <div class="wallet-amt">{{ number_format($totalBalance / 100) }} SDG</div>
                    </div>
                </div>
            </section>

            <section class="cust-section">
                <div class="cust-section-head"><span class="ico">📋</span> {{ __('Recent operations') }}</div>
                <div class="cust-section-body">
                    @php
                        $typeLabels = [
                            'transfer_in' => __('Transfer in'),
                            'transfer_out' => __('Transfer out'),
                            'fueling' => __('Fueling'),
                            'deposit' => __('Deposit'),
                            'allocation' => __('Allocation'),
                            'refund' => __('Refund'),
                            'adjustment' => __('Adjustment'),
                        ];
                    @endphp
                    @if($recentTransactions->isEmpty())
                    <div class="empty">{{ __('No transactions yet.') }}</div>
                    @else
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>{{ __('Date') }}</th>
                                    <th>{{ __('Type') }}</th>
                                    <th>{{ __('Wallet') }}</th>
                                    <th>{{ __('Amount') }}</th>
                                    <th>{{ __('Description') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentTransactions as $tx)
                                @php
                                    $walletable = $tx->wallet->walletable ?? null;
                                    $walletLabel = $walletable ? (\App\Models\Organization::class === get_class($walletable) ? __('Main') : ($walletable->plate ?? __('Vehicle'))) : __('Wallet');
                                    $typeClass = isset($tx->type) && in_array($tx->type, ['deposit','fueling','transfer_in','transfer_out','allocation','refund','adjustment']) ? $tx->type : '';
                                @endphp
                                <tr>
                                    <td>{{ $tx->created_at->format('Y-m-d H:i') }}</td>
                                    <td><span class="type-tag {{ $typeClass }}">{{ $typeLabels[$tx->type] ?? $tx->type }}</span></td>
                                    <td>{{ $walletLabel }}</td>
                                    <td class="{{ $tx->direction === 'credit' ? 'amt-in' : 'amt-out' }}">{{ $tx->direction === 'credit' ? '+' : '−' }}{{ number_format($tx->amount / 100) }} SDG</td>
                                    <td>{{ Str::limit($tx->description ?? '–', 35) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </section>

            <section class="cust-section">
                <div class="cust-section-head"><span class="ico">⛽</span> {{ __('Tracking') }} — {{ __('Recent fuelings') }}</div>
                <div class="cust-section-body">
                    @if($recentFuel->isEmpty())
                    <div class="empty">{{ __('No fuel transactions yet.') }}</div>
                    @else
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>{{ __('Date') }}</th>
                                    <th>{{ __('Vehicle') }}</th>
                                    <th>{{ __('Station') }}</th>
                                    <th>{{ __('Amount') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentFuel as $f)
                                <tr>
                                    <td>{{ $f->created_at->format('Y-m-d H:i') }}</td>
                                    <td>{{ $f->vehicle->plate ?? '–' }}</td>
                                    <td>{{ $f->station->name ?? $f->station->station_code ?? '–' }}</td>
                                    <td style="font-weight: 700;">{{ number_format($f->amount / 100) }} SDG</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </section>

            @if(isset($deposits) && $deposits->isNotEmpty())
            <section class="cust-section">
                <div class="cust-section-head">
                    <span class="ico">📥</span> {{ __('My deposit requests') }}
                    @if($pendingDepositsCount > 0)<span style="background:#fef3c7;color:#92400e;padding:0.25rem 0.65rem;border-radius:999px;font-size:0.7rem;margin-inline-start:0.5rem;">{{ $pendingDepositsCount }} {{ __('Pending') }}</span>@endif
                </div>
                <div class="cust-section-body">
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>{{ __('ID') }}</th>
                                    <th>{{ __('Amount') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Date') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($deposits as $d)
                                <tr>
                                    <td>#{{ $d->id }}</td>
                                    <td>{{ number_format($d->amount / 100) }} SDG</td>
                                    <td><span class="cust-pill {{ $d->status === 'approved' ? 'green' : 'gray' }}">{{ $d->status === 'pending' ? __('Pending') : ($d->status === 'approved' ? __('Approved') : __('Rejected')) }}</span></td>
                                    <td>{{ $d->created_at->format('Y-m-d H:i') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
            @endif
        </main>
    </div>
</div>
@endsection
