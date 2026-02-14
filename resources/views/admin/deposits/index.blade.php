@extends('layouts.dashboard')

@section('title', __('Deposits'))
@section('page-title', __('Deposits'))
@php $dashboardHomeRoute = 'admin.dashboard'; @endphp

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('styles')
<style>
    .deposits-page { max-width: 960px; margin: 0 auto; }
    .deposits-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.75rem;
        padding-bottom: 1.25rem;
        border-bottom: 2px solid rgba(30, 58, 95, 0.08);
    }
    .deposits-header h1 { font-size: 1.5rem; font-weight: 800; color: var(--petro-primary); margin: 0; }
    .deposits-header .subtitle { font-size: 0.9rem; color: var(--petro-muted); margin-top: 0.25rem; }
    .deposits-stats {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    .deposits-stat {
        padding: 0.5rem 1rem;
        border-radius: 12px;
        font-size: 0.85rem;
        font-weight: 700;
        background: var(--petro-light);
        color: var(--petro-primary);
    }
    .deposits-stat.pending { background: #fef3c7; color: #92400e; }
    .deposits-stat.approved { background: #d1fae5; color: #065f46; }
    .deposits-stat.rejected { background: #fee2e2; color: #991b1b; }

    .deposits-card {
        background: var(--petro-white);
        border-radius: 20px;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
        overflow: hidden;
    }
    .deposits-table {
        width: 100%;
        border-collapse: collapse;
    }
    .deposits-table th {
        text-align: start;
        padding: 1rem 1.25rem;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--petro-muted);
        background: #f8fafc;
        border-bottom: 2px solid #eee;
    }
    .deposits-table td {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.95rem;
        color: var(--petro-text);
    }
    .deposits-table tbody tr:hover { background: #fafbfc; }
    .deposits-table tbody tr:last-child td { border-bottom: none; }
    .deposits-table .col-org { font-weight: 600; color: var(--petro-primary); }
    .deposits-table .col-amount { font-weight: 700; color: var(--petro-primary); }
    .deposits-table .col-date { font-size: 0.9rem; color: var(--petro-muted); }
    .dep-status {
        display: inline-block;
        padding: 0.35rem 0.75rem;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    .dep-status.pending { background: #fef3c7; color: #92400e; }
    .dep-status.approved { background: #d1fae5; color: #065f46; }
    .dep-status.rejected { background: #fee2e2; color: #991b1b; }
    .deposits-table .btn-view {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        background: var(--petro-primary);
        color: #fff;
        transition: transform 0.15s, box-shadow 0.2s;
    }
    .deposits-table .btn-view:hover { color: #fff; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(30, 58, 95, 0.2); }
    .deposits-empty {
        text-align: center;
        padding: 3rem 2rem;
        color: var(--petro-muted);
        font-size: 1rem;
    }
    .deposits-empty .icon { font-size: 3rem; margin-bottom: 0.75rem; opacity: 0.5; }
    .pagination-wrap { padding: 1rem 1.25rem; border-top: 1px solid #f1f5f9; }
    @media (max-width: 640px) {
        .deposits-table th, .deposits-table td { padding: 0.75rem 1rem; font-size: 0.85rem; }
        .deposits-table .hide-mobile { display: none; }
    }
</style>
@endsection

@section('content')
<div class="deposits-page">
    <div class="deposits-header">
        <div>
            <h1>{{ __('Deposits') }}</h1>
            <p class="subtitle">{{ __('Wallet top-up requests from customers. Review and approve or reject.') }}</p>
        </div>
        <div class="deposits-stats">
            @if($pendingCount > 0)<span class="deposits-stat pending">{{ $pendingCount }} {{ __('Pending') }}</span>@endif
            @if($approvedCount > 0)<span class="deposits-stat approved">{{ $approvedCount }} {{ __('Approved') }}</span>@endif
            @if($rejectedCount > 0)<span class="deposits-stat rejected">{{ $rejectedCount }} {{ __('Rejected') }}</span>@endif
        </div>
    </div>

    <div class="deposits-card">
        @if($deposits->isEmpty())
        <div class="deposits-empty">
            <div class="icon">💳</div>
            <p>{{ __('No deposit requests yet.') }}</p>
        </div>
        @else
        <table class="deposits-table">
            <thead>
                <tr>
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('Organization') }}</th>
                    <th>{{ __('Amount') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th class="hide-mobile">{{ __('Date') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($deposits as $d)
                <tr>
                    <td><span style="color: var(--petro-muted);">#</span>{{ $d->id }}</td>
                    <td class="col-org">{{ $d->organization->name ?? '-' }} @if($d->organization->name_ar)<span style="font-size:0.85rem;color:var(--petro-muted);">({{ $d->organization->name_ar }})</span>@endif</td>
                    <td class="col-amount">{{ number_format($d->amount / 100) }} SDG</td>
                    <td><span class="dep-status {{ $d->status }}">{{ $d->status === 'pending' ? __('Pending') : ($d->status === 'approved' ? __('Approved') : __('Rejected')) }}</span></td>
                    <td class="col-date hide-mobile">{{ $d->created_at->format('Y-m-d H:i') }}</td>
                    <td><a href="{{ route('admin.deposits.show', $d) }}" class="btn-view">{{ __('View') }}</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="pagination-wrap">{{ $deposits->links() }}</div>
        @endif
    </div>
</div>
@endsection
