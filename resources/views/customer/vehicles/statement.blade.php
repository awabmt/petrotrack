@extends('layouts.customer-dashboard')

@section('title', __('Account statement') . ' — ' . $vehicle->plate)
@section('page-title', __('Account statement'))
@php $dashboardHomeRoute = 'customer.dashboard'; @endphp

@section('sidebar')
    @include('customer.partials.sidebar')
@endsection

@section('page-styles')
<style>
    .stmt-page { max-width: 960px; margin: 0 auto; }
    .stmt-hero {
        background: linear-gradient(135deg, var(--petro-primary) 0%, #2a4a6f 100%);
        border-radius: 20px;
        padding: 1.5rem 2rem;
        margin-bottom: 1.5rem;
        color: #fff;
        box-shadow: 0 10px 40px rgba(30, 58, 95, 0.2);
    }
    .stmt-hero h1 { font-size: 1.4rem; font-weight: 800; margin: 0 0 0.25rem; }
    .stmt-hero .plate { font-family: ui-monospace, monospace; letter-spacing: 0.08em; }
    .stmt-hero .subtitle { font-size: 0.9rem; opacity: 0.9; }
    .stmt-summary {
        display: flex;
        flex-wrap: wrap;
        gap: 1.5rem;
        margin-top: 1rem;
    }
    .stmt-summary .item { font-size: 0.95rem; }
    .stmt-summary .item strong { display: block; font-size: 1.25rem; margin-top: 0.2rem; }
    .stmt-card {
        background: var(--petro-white);
        border-radius: 20px;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
        overflow: hidden;
        margin-bottom: 1.5rem;
    }
    .stmt-card .card-head {
        padding: 1rem 1.5rem;
        background: #f8fafc;
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }
    .stmt-card .card-head h2 { font-size: 1.1rem; font-weight: 700; color: var(--petro-primary); margin: 0; }
    .stmt-card .card-head .btn-back {
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        background: var(--petro-primary);
        color: #fff;
    }
    .stmt-card .card-head .btn-back:hover { color: #fff; opacity: 0.95; }
    .stmt-table-wrap { overflow-x: auto; }
    .stmt-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
    }
    .stmt-table th {
        padding: 0.85rem 1.25rem;
        text-align: start;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--petro-muted);
        background: #f8fafc;
        border-bottom: 2px solid #e2e8f0;
    }
    .stmt-table td {
        padding: 0.85rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .stmt-table tbody tr:hover { background: #fafbfc; }
    .stmt-table .col-credit { color: #059669; font-weight: 600; text-align: end; }
    .stmt-table .col-debit { color: #dc2626; font-weight: 600; text-align: end; }
    .stmt-table .col-balance { font-weight: 600; text-align: end; color: var(--petro-text); }
    .stmt-empty { text-align: center; padding: 3rem 2rem; color: var(--petro-muted); }
    .stmt-pagination { padding: 1rem 1.5rem; border-top: 1px solid #f1f5f9; }
</style>
@endsection

@section('content')
<div class="stmt-page">
    <header class="stmt-hero">
        <h1>{{ __('Account statement') }} — <span class="plate">{{ $vehicle->plate }}</span></h1>
        <p class="subtitle">{{ $vehicle->organization->name ?? '' }} · {{ __('All movements on this vehicle wallet') }}</p>
        <div class="stmt-summary">
            <div class="item">{{ __('Current balance') }} <strong>{{ number_format($wallet->balance / 100) }} SDG</strong></div>
            <div class="item">{{ __('Transactions') }} <strong>{{ $transactions->total() }}</strong></div>
        </div>
    </header>

    <div class="stmt-card">
        <div class="card-head">
            <h2>{{ __('Transactions') }}</h2>
            <a href="{{ route('customer.vehicles.show', $vehicle) }}" class="btn-back">← {{ __('Back to vehicle') }}</a>
        </div>
        <div class="stmt-table-wrap">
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
            @if($transactions->isEmpty())
            <div class="stmt-empty">{{ __('No transactions yet.') }}</div>
            @else
            <table class="stmt-table">
                <thead>
                    <tr>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Type') }}</th>
                        <th>{{ __('Description') }}</th>
                        <th style="text-align:end;">{{ __('Credit') }}</th>
                        <th style="text-align:end;">{{ __('Debit') }}</th>
                        <th style="text-align:end;">{{ __('Balance') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $tx)
                    @php
                        $fuelTx = ($tx->reference_type === \App\Models\FuelTransaction::class && $tx->reference_id) ? ($fuelTransactionsMap[$tx->reference_id] ?? null) : null;
                        $desc = $tx->description;
                        if ($fuelTx && $fuelTx->station) {
                            $desc = ($desc ? $desc . ' · ' : '') . ($fuelTx->station->name ?? $fuelTx->station->station_code ?? '');
                        }
                    @endphp
                    <tr>
                        <td>{{ $tx->created_at->format('Y-m-d H:i') }}</td>
                        <td>{{ $typeLabels[$tx->type] ?? $tx->type }}</td>
                        <td>{{ Str::limit($desc ?? '–', 50) }}</td>
                        <td class="col-credit">{{ $tx->direction === 'credit' ? number_format($tx->amount / 100) . ' SDG' : '–' }}</td>
                        <td class="col-debit">{{ $tx->direction === 'debit' ? number_format($tx->amount / 100) . ' SDG' : '–' }}</td>
                        <td class="col-balance">{{ $tx->balance_after !== null ? number_format($tx->balance_after / 100) . ' SDG' : '–' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
        @if($transactions->hasPages())
        <div class="stmt-pagination">{{ $transactions->withQueryString()->links() }}</div>
        @endif
    </div>
</div>
@endsection
