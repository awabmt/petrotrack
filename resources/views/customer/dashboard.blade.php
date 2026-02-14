@extends('layouts.customer-dashboard')

@section('title', __('Customer Dashboard'))
@section('page-title', __('Customer Dashboard'))
@php $dashboardHomeRoute = 'customer.dashboard'; @endphp

@section('sidebar')
    @include('customer.partials.sidebar')
@endsection

@section('page-styles')
<style>
    .customer-dash { }
    .dash-welcome { margin-bottom: 1.75rem; }
    .dash-welcome h2 { font-size: 1.5rem; font-weight: 800; color: var(--petro-primary); margin: 0 0 0.35rem; }
    .dash-welcome .subtitle { font-size: 0.95rem; color: var(--petro-muted); margin: 0; }
    .dash-stats {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 1rem;
        margin-bottom: 1.75rem;
    }
    .dash-stat {
        background: var(--petro-white);
        border-radius: 16px;
        padding: 1.15rem 1.25rem;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
    }
    .dash-stat .stat-value { font-size: 1.5rem; font-weight: 800; color: var(--petro-primary); line-height: 1.2; }
    .dash-stat .stat-label { font-size: 0.8rem; color: var(--petro-muted); margin-top: 0.3rem; }
    .dash-stat.stat-balance .stat-value { color: #059669; }
    .dash-stat.stat-total .stat-value { color: var(--petro-primary); }
    .dash-cards { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem; }
    .dash-card {
        background: var(--petro-white);
        border-radius: 20px;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.08);
        border: 1px solid rgba(30, 58, 95, 0.06);
        padding: 1.5rem 1.75rem;
    }
    .dash-card.full-width { grid-column: 1 / -1; }
    .dash-card .card-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--petro-primary);
        margin: 0 0 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid rgba(30, 58, 95, 0.08);
    }
    .dash-card .card-title .link { font-size: 0.85rem; font-weight: 600; float: inline-end; }
    .dash-card .plan-name { font-size: 1.1rem; font-weight: 700; color: var(--petro-text); margin-bottom: 0.5rem; }
    .dash-card .plan-meta { font-size: 0.9rem; color: var(--petro-muted); }
    .dash-card .balance-value { font-size: 1.75rem; font-weight: 800; color: #059669; }
    .dash-card .balance-label { font-size: 0.85rem; color: var(--petro-muted); margin-top: 0.25rem; }
    .dash-card .form-group { margin-bottom: 1rem; }
    .dash-card .form-group label { display: block; font-size: 0.9rem; font-weight: 600; margin-bottom: 0.4rem; }
    .dash-card .form-control { width: 100%; padding: 0.6rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; }
    .dash-card .form-control:focus { outline: none; border-color: var(--petro-accent); }
    .dash-card .btn-submit {
        padding: 0.65rem 1.25rem;
        border-radius: 12px;
        font-weight: 700;
        border: none;
        background: var(--petro-primary);
        color: var(--petro-white);
        cursor: pointer;
        font-size: 0.9rem;
    }
    .dash-card .btn-submit:hover { opacity: 0.95; }
    .dash-card .ops-table, .dash-card .track-table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
    .dash-card .ops-table th, .dash-card .track-table th {
        padding: 0.6rem 0.75rem;
        text-align: start;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--petro-muted);
        border-bottom: 2px solid rgba(30, 58, 95, 0.08);
    }
    .dash-card .ops-table td, .dash-card .track-table td {
        padding: 0.65rem 0.75rem;
        border-bottom: 1px solid rgba(30, 58, 95, 0.06);
    }
    .dash-card .ops-table tbody tr:hover, .dash-card .track-table tbody tr:hover { background: rgba(30, 58, 95, 0.02); }
    .dash-card .ops-table .amount-in { color: #059669; font-weight: 600; }
    .dash-card .ops-table .amount-out { color: #dc2626; font-weight: 600; }
    .dash-card .vehicles-table-wrap { overflow-x: auto; }
    .dash-card .vehicles-table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
    .dash-card .vehicles-table th {
        padding: 0.6rem 0.75rem;
        text-align: start;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--petro-muted);
        border-bottom: 2px solid rgba(30, 58, 95, 0.08);
    }
    .dash-card .vehicles-table td { padding: 0.65rem 0.75rem; border-bottom: 1px solid rgba(30, 58, 95, 0.06); }
    .dash-card .vehicles-table .col-balance { font-weight: 700; color: #059669; }
    .dash-card .vehicles-table .btn-view {
        padding: 0.35rem 0.75rem;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        background: var(--petro-primary);
        color: var(--petro-white);
    }
    .dash-card .vehicles-table .btn-statement {
        padding: 0.35rem 0.75rem;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        background: var(--petro-accent);
        color: var(--petro-primary-dark);
        margin-inline-end: 0.35rem;
    }
    .dash-card .vehicles-table .btn-statement:hover { opacity: 0.95; }
    .dash-card .btn-add-vehicle {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.6rem 1.15rem;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.9rem;
        text-decoration: none;
        background: var(--petro-accent);
        color: var(--petro-primary-dark);
        margin-top: 0.75rem;
    }
    .dash-card .btn-add-vehicle:hover { box-shadow: 0 4px 16px rgba(232, 149, 46, 0.3); }
    .dash-card .empty-msg { text-align: center; padding: 1.25rem; color: var(--petro-muted); font-size: 0.9rem; }
    .dash-card .settings-row { display: flex; align-items: center; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px solid rgba(30, 58, 95, 0.06); }
    .dash-card .settings-row:last-child { border-bottom: none; }
    .dash-card .settings-row .code { font-family: ui-monospace; font-weight: 700; color: var(--petro-primary); }
    .dash-card .btn-settings { padding: 0.5rem 1rem; border-radius: 10px; font-size: 0.85rem; font-weight: 600; text-decoration: none; background: var(--petro-light); color: var(--petro-primary); border: 1px solid rgba(30, 58, 95, 0.12); }
    .dash-card .btn-settings:hover { background: rgba(30, 58, 95, 0.08); }
</style>
@endsection

@section('content')
<div class="customer-dash">
    <header class="dash-welcome">
        <h2>{{ __('Welcome back') }}, {{ auth()->user()->name }}</h2>
        <p class="subtitle">{{ __('Customer Dashboard') }} — {{ auth()->user()->organization->name ?? '' }}</p>
    </header>

    {{-- تنبيه إيداعات معلقة --}}
    @if(isset($pendingDepositsCount) && $pendingDepositsCount > 0)
    <div class="dash-alert" style="margin-bottom: 1.25rem; padding: 1rem 1.25rem; background: #fef3c7; border: 1px solid #f59e0b; border-radius: 12px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.75rem;">
        <span>{{ __('You have :n pending deposit request(s).', ['n' => $pendingDepositsCount]) }}</span>
        <a href="{{ route('customer.wallets.index') }}" style="padding: 0.5rem 1rem; border-radius: 10px; font-weight: 600; font-size: 0.9rem; background: #f59e0b; color: #fff; text-decoration: none;">{{ __('View wallets') }}</a>
    </div>
    @endif

    {{-- ملخص مالي --}}
    <div class="dash-section-title" style="font-size: 0.85rem; font-weight: 700; color: var(--petro-muted); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 0.75rem;">{{ __('Financial overview') }}</div>
    <div class="dash-stats">
        <div class="dash-stat stat-total">
            <div class="stat-value">{{ number_format($totalBalance / 100) }} SDG</div>
            <div class="stat-label">{{ __('Total balance') }}</div>
        </div>
        <div class="dash-stat stat-balance">
            <div class="stat-value">{{ number_format($mainWallet->balance / 100) }} SDG</div>
            <div class="stat-label">{{ __('Main balance') }}</div>
        </div>
        <div class="dash-stat">
            <div class="stat-value">{{ number_format(($vehicles->sum(fn($v) => $v->wallet->balance ?? 0)) / 100) }} SDG</div>
            <div class="stat-label">{{ __('In vehicles') }}</div>
        </div>
        <div class="dash-stat">
            <div class="stat-value">{{ $transactionsThisMonth }}</div>
            <div class="stat-label">{{ __('Transactions this month') }}</div>
        </div>
        <div class="dash-stat">
            <div class="stat-value">{{ number_format($fuelAmountThisMonth / 100) }} SDG</div>
            <div class="stat-label">{{ __('Fuel this month') }}</div>
        </div>
        @if(isset($fuelCountThisMonth))
        <div class="dash-stat">
            <div class="stat-value">{{ $fuelCountThisMonth }}</div>
            <div class="stat-label">{{ __('Refuels this month') }}</div>
        </div>
        @endif
        @if($plan)
        <div class="dash-stat">
            <div class="stat-value" style="font-size: 1.1rem;">{{ app()->getLocale() === 'ar' && $plan->name_ar ? $plan->name_ar : $plan->name }}</div>
            <div class="stat-label">{{ __('Your plan') }}</div>
        </div>
        @endif
    </div>

    {{-- تنبيه انتهاء الاشتراك --}}
    @if($activeSubscription && $activeSubscription->ends_at && $activeSubscription->ends_at->isFuture() && now()->diffInDays($activeSubscription->ends_at, false) <= 30)
    <div class="dash-alert" style="margin-bottom: 1.25rem; padding: 1rem 1.25rem; background: #fee2e2; border: 1px solid #ef4444; border-radius: 12px;">
        {{ __('Your subscription ends on :date. Renew to avoid service interruption.', ['date' => $activeSubscription->ends_at->format('Y-m-d')]) }}
    </div>
    @endif

    <div class="dash-section-title" style="font-size: 0.85rem; font-weight: 700; color: var(--petro-muted); text-transform: uppercase; letter-spacing: 0.06em; margin: 1.5rem 0 0.75rem;">{{ __('Administrative') }}</div>
    <div class="dash-cards">
        {{-- الإعدادات --}}
        <div class="dash-card">
            <div class="card-title">{{ __('Settings') }}</div>
            <div class="settings-row">
                <span class="text-muted">{{ __('Company code') }}</span>
                <span class="code">{{ auth()->user()->organization->company_code ?? '–' }}</span>
            </div>
            <div style="margin-top: 1rem;">
                <a href="{{ route('customer.settings.index') }}" class="btn-settings">{{ __('View all settings') }} →</a>
            </div>
        </div>

        {{-- الباقة --}}
        @if($plan)
        <div class="dash-card">
            <div class="card-title">{{ __('Your plan') }}</div>
            <div class="plan-name">{{ app()->getLocale() === 'ar' && $plan->name_ar ? $plan->name_ar : $plan->name }}</div>
            <div class="plan-meta">{{ __('Vehicles') }}: {{ $vehiclesCount }} @if($vehicleLimit !== null)/ {{ $vehicleLimit }}@else ({{ __('Unlimited') }})@endif</div>
            @if($activeSubscription && $activeSubscription->ends_at)
            <div class="plan-meta" style="margin-top: 0.5rem;">{{ __('Subscription ends') }}: {{ $activeSubscription->ends_at->format('Y-m-d') }}</div>
            @endif
        </div>
        @else
        <div class="dash-card">
            <div class="card-title">{{ __('Your plan') }}</div>
            <p class="empty-msg">{{ __('No active subscription. Contact support to activate your plan.') }}</p>
        </div>
        @endif

        {{-- تحويل سريع --}}
        <div class="dash-card">
            <div class="card-title">{{ __('Quick transfer') }}</div>
            <p class="balance-label" style="margin-bottom: 1rem;">{{ __('Transfer from main wallet to a vehicle.') }}</p>
            @if($vehicles->isNotEmpty())
            <form action="{{ route('customer.wallets.transfer') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="vehicle_id">{{ __('Vehicle') }}</label>
                    <select id="vehicle_id" name="vehicle_id" class="form-control" required>
                        <option value="">{{ __('Select vehicle') }}</option>
                        @foreach($vehicles as $v)
                        <option value="{{ $v->id }}">{{ $v->plate }} ({{ number_format(($v->wallet->balance ?? 0) / 100) }} SDG)</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="amount">{{ __('Amount (SDG)') }}</label>
                    <input id="amount" type="number" name="amount" class="form-control" min="1" required placeholder="0">
                </div>
                <button type="submit" class="btn-submit">{{ __('Transfer') }}</button>
            </form>
            @else
            <p class="empty-msg">{{ __('Add a vehicle first to transfer.') }}</p>
            @endif
        </div>

        <div class="dash-section-title" style="font-size: 0.85rem; font-weight: 700; color: var(--petro-muted); text-transform: uppercase; letter-spacing: 0.06em; margin: 1.5rem 0 0.75rem;">{{ __('Monitoring') }}</div>
        {{-- آخر العمليات --}}
        <div class="dash-card full-width">
            <div class="card-title">{{ __('Recent operations') }} <a href="{{ route('customer.wallets.index') }}" class="link">{{ __('Wallets') }} →</a></div>
            @if($recentTransactions->isEmpty())
            <p class="empty-msg">{{ __('No transactions yet.') }}</p>
            @else
            <table class="ops-table">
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
                    @foreach($recentTransactions as $tx)
                    @php
                    $walletable = $tx->wallet->walletable ?? null;
                    $walletLabel = $walletable ? (\App\Models\Organization::class === get_class($walletable) ? __('Main') : $walletable->plate ?? __('Vehicle')) : __('Wallet');
                    @endphp
                    <tr>
                        <td>{{ $tx->created_at->format('Y-m-d H:i') }}</td>
                        <td>{{ $typeLabels[$tx->type] ?? $tx->type }}</td>
                        <td>{{ $walletLabel }}</td>
                        <td class="{{ $tx->direction === 'credit' ? 'amount-in' : 'amount-out' }}">
                            {{ $tx->direction === 'credit' ? '+' : '−' }}{{ number_format($tx->amount / 100) }} SDG
                        </td>
                        <td>{{ Str::limit($tx->description ?? '–', 30) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>

        {{-- التتبع - آخر التزودات --}}
        <div class="dash-card full-width">
            <div class="card-title">{{ __('Tracking') }} — {{ __('Recent fuelings') }}</div>
            @if($recentFuel->isEmpty())
            <p class="empty-msg">{{ __('No fuel transactions yet.') }}</p>
            @else
            <table class="track-table">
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
                        <td style="font-weight: 600;">{{ number_format($f->amount / 100) }} SDG</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>

        {{-- المركبات --}}
        <div class="dash-card full-width">
            <div class="card-title">{{ __('Vehicles') }} <a href="{{ route('customer.vehicles.index') }}" class="link">{{ __('View all') }} →</a></div>
            @if($vehicles->isEmpty())
            <p class="empty-msg">{{ __('No vehicles yet.') }} @if($canAddVehicle)<a href="{{ route('customer.vehicles.create') }}" class="btn-add-vehicle">{{ __('Add vehicle') }}</a>@endif</p>
            @else
            <div class="vehicles-table-wrap">
                <table class="vehicles-table">
                    <thead>
                        <tr>
                            <th>{{ __('Plate') }}</th>
                            <th>{{ __('Balance') }}</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vehicles as $v)
                        <tr>
                            <td><strong>{{ $v->plate }}</strong></td>
                            <td class="col-balance">{{ number_format(($v->wallet->balance ?? 0) / 100) }} SDG</td>
                            <td><a href="{{ route('customer.vehicles.statement', $v) }}" class="btn-statement">{{ __('Account statement') }}</a></td>
                            <td><a href="{{ route('customer.vehicles.show', $v) }}" class="btn-view">{{ __('View') }}</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($canAddVehicle)
            <a href="{{ route('customer.vehicles.create') }}" class="btn-add-vehicle">+ {{ __('Add vehicle') }}</a>
            @else
            <p class="empty-msg" style="margin-top: 0.75rem;">{{ __('Vehicle limit reached. Upgrade your plan to add more vehicles.') }}</p>
            @endif
            @endif
        </div>
    </div>
</div>
@endsection
