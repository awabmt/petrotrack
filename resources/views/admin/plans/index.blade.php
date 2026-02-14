@extends('layouts.dashboard')

@section('title', __('Plans'))
@section('page-title', __('Plans'))
@php $dashboardHomeRoute = 'admin.dashboard'; @endphp

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('styles')
<style>
    .plans-page { max-width: 960px; margin: 0 auto; }
    .plans-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.75rem;
        padding-bottom: 1.25rem;
        border-bottom: 2px solid rgba(30, 58, 95, 0.08);
    }
    .plans-header h1 { font-size: 1.5rem; font-weight: 800; color: var(--petro-primary); margin: 0; }
    .plans-header .subtitle { font-size: 0.9rem; color: var(--petro-muted); margin-top: 0.25rem; }
    .plans-header .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.25rem;
        border-radius: 12px;
        font-size: 0.95rem;
        font-weight: 600;
        text-decoration: none;
        background: var(--petro-accent);
        color: #fff;
        border: none;
        transition: transform 0.15s, box-shadow 0.2s;
    }
    .plans-header .btn-add:hover { color: #fff; transform: translateY(-1px); box-shadow: 0 4px 14px rgba(212, 175, 55, 0.35); }
    .plans-card {
        background: var(--petro-white);
        border-radius: 20px;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
        overflow: hidden;
    }
    .plans-table {
        width: 100%;
        border-collapse: collapse;
    }
    .plans-table th {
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
    .plans-table td {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.95rem;
        color: var(--petro-text);
    }
    .plans-table tbody tr:hover { background: #fafbfc; }
    .plans-table tbody tr:last-child td { border-bottom: none; }
    .plans-table .col-name { font-weight: 600; color: var(--petro-primary); }
    .plans-table .col-name .name-ar { font-size: 0.85rem; color: var(--petro-muted); font-weight: normal; }
    .plans-table .col-price { font-weight: 700; color: var(--petro-primary); }
    .plans-table .col-duration { color: var(--petro-text); }
    .plan-status {
        display: inline-block;
        padding: 0.35rem 0.75rem;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    .plan-status.active { background: #d1fae5; color: #065f46; }
    .plan-status.inactive { background: #f1f5f9; color: #64748b; }
    .plans-table .btn-edit {
        display: inline-flex;
        align-items: center;
        padding: 0.45rem 0.9rem;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        background: var(--petro-primary);
        color: #fff;
        transition: transform 0.15s, box-shadow 0.2s;
    }
    .plans-table .btn-edit:hover { color: #fff; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(30, 58, 95, 0.2); }
    .plans-empty {
        text-align: center;
        padding: 3rem 2rem;
        color: var(--petro-muted);
        font-size: 1rem;
    }
    .plans-empty .icon { font-size: 3rem; margin-bottom: 0.75rem; opacity: 0.5; }
    .pagination-wrap { padding: 1rem 1.25rem; border-top: 1px solid #f1f5f9; }
    @media (max-width: 640px) {
        .plans-table th, .plans-table td { padding: 0.75rem 1rem; font-size: 0.85rem; }
        .plans-table .hide-mobile { display: none; }
    }
</style>
@endsection

@section('content')
<div class="plans-page">
    <div class="plans-header">
        <div>
            <h1>{{ __('Plans') }}</h1>
            <p class="subtitle">{{ __('Subscription plans. Add or edit plans and their limits.') }}</p>
        </div>
        <a href="{{ route('admin.plans.create') }}" class="btn-add">+ {{ __('Add plan') }}</a>
    </div>

    <div class="plans-card">
        @if($plans->isEmpty())
        <div class="plans-empty">
            <div class="icon">📦</div>
            <p>{{ __('No plans yet.') }}</p>
            <a href="{{ route('admin.plans.create') }}" class="btn-add" style="margin-top:1rem;">{{ __('Add plan') }}</a>
        </div>
        @else
        <table class="plans-table">
            <thead>
                <tr>
                    <th>{{ __('Name') }}</th>
                    <th class="hide-mobile">{{ __('Slug') }}</th>
                    <th>{{ __('Duration') }}</th>
                    <th>{{ __('Price SDG') }}</th>
                    <th>{{ __('Vehicle limit') }}</th>
                    <th class="hide-mobile">{{ __('User limit') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($plans as $p)
                <tr>
                    <td class="col-name">
                        <div>{{ $p->name }}</div>
                        @if($p->name_ar)<div class="name-ar">{{ $p->name_ar }}</div>@endif
                    </td>
                    <td class="hide-mobile" style="font-size:0.85rem;color:var(--petro-muted);">{{ $p->slug }}</td>
                    <td class="col-duration">{{ $p->duration_days }} {{ __('days') }}</td>
                    <td class="col-price">{{ number_format($p->price_sdg / 100) }} SDG</td>
                    <td>{{ $p->vehicle_limit === null ? __('Unlimited') : $p->vehicle_limit }}</td>
                    <td class="hide-mobile">{{ $p->user_limit === null ? '–' : $p->user_limit }}</td>
                    <td><span class="plan-status {{ $p->is_active ? 'active' : 'inactive' }}">{{ $p->is_active ? __('Active') : __('Inactive') }}</span></td>
                    <td><a href="{{ route('admin.plans.edit', $p) }}" class="btn-edit">{{ __('Edit') }}</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="pagination-wrap">{{ $plans->links() }}</div>
        @endif
    </div>
</div>
@endsection
