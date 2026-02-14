@extends('layouts.dashboard')

@section('title', __('Reports'))
@section('page-title', __('Reports'))
@php $dashboardHomeRoute = 'admin.dashboard'; @endphp

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="card" style="margin-bottom: 1.5rem;">
    <div class="card-header">{{ __('Filter by period') }}</div>
    <form method="GET" action="{{ route('admin.reports.index') }}" style="display: flex; flex-wrap: wrap; gap: 1rem; align-items: flex-end;">
        <div>
            <label for="from" style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--petro-muted); margin-bottom: 0.25rem;">{{ __('From date') }}</label>
            <input type="date" id="from" name="from" value="{{ $from->format('Y-m-d') }}" class="form-control" style="padding: 0.5rem 0.75rem;">
        </div>
        <div>
            <label for="to" style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--petro-muted); margin-bottom: 0.25rem;">{{ __('To date') }}</label>
            <input type="date" id="to" name="to" value="{{ $to->format('Y-m-d') }}" class="form-control" style="padding: 0.5rem 0.75rem;">
        </div>
        <button type="submit" class="btn btn-primary">{{ __('Apply') }}</button>
    </form>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
    <div class="card" style="padding: 1.25rem;">
        <div style="font-size: 0.9rem; color: var(--petro-muted); font-weight: 600;">{{ __('Total fueling') }}</div>
        <div style="font-size: 1.75rem; font-weight: 800; color: var(--petro-primary);">{{ number_format($totalFueling / 100) }} SDG</div>
        <div style="font-size: 0.85rem; color: var(--petro-muted);">{{ $fuelingCount }} {{ __('Transactions') }}</div>
    </div>
    <div class="card" style="padding: 1.25rem;">
        <div style="font-size: 0.9rem; color: var(--petro-muted); font-weight: 600;">{{ __('Pending settlements') }}</div>
        <div style="font-size: 1.75rem; font-weight: 800; color: #92400e;">{{ number_format($pendingSettlementsAmount / 100) }} SDG</div>
        <div style="font-size: 0.85rem; color: var(--petro-muted);">{{ $pendingSettlementsCount }} {{ __('Requests') }}</div>
    </div>
    <div class="card" style="padding: 1.25rem;">
        <div style="font-size: 0.9rem; color: var(--petro-muted); font-weight: 600;">{{ __('Approved settlements') }}</div>
        <div style="font-size: 1.75rem; font-weight: 800; color: #065f46;">{{ number_format($approvedSettlementsAmount / 100) }} SDG</div>
        <div style="font-size: 0.85rem; color: var(--petro-muted);">{{ __('In period') }}</div>
    </div>
    <div class="card" style="padding: 1.25rem;">
        <div style="font-size: 0.9rem; color: var(--petro-muted); font-weight: 600;">{{ __('Active stations') }}</div>
        <div style="font-size: 1.75rem; font-weight: 800; color: var(--petro-primary);">{{ $stationsCount }}</div>
    </div>
    <div class="card" style="padding: 1.25rem;">
        <div style="font-size: 0.9rem; color: var(--petro-muted); font-weight: 600;">{{ __('Active customers') }}</div>
        <div style="font-size: 1.75rem; font-weight: 800; color: var(--petro-primary);">{{ $customersCount }}</div>
    </div>
</div>

<div class="card">
    <div class="card-header">{{ __('Fueling by station') }}</div>
    <table>
        <thead>
            <tr>
                <th>{{ __('Station') }}</th>
                <th>{{ __('Transactions') }}</th>
                <th>{{ __('Amount') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($byStation as $row)
            <tr>
                <td>
                    @if($row->station)
                    <a href="{{ route('admin.reports.station', $row->station) }}">{{ $row->station->name ?? $row->station->name_ar ?? '#' . $row->station_id }}</a>
                    @else
                    #{{ $row->station_id }}
                    @endif
                </td>
                <td>{{ $row->cnt }}</td>
                <td style="font-weight: 700;">{{ number_format($row->total / 100) }} SDG</td>
            </tr>
            @empty
            <tr><td colspan="3" style="text-align: center; padding: 2rem; color: var(--petro-muted);">{{ __('No data for this period.') }}</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="display: flex; flex-wrap: wrap; gap: 1rem; margin-top: 1.5rem;">
    <a href="{{ route('admin.reports.stations') }}" class="btn btn-primary">{{ __('Stations statement') }}</a>
    <a href="{{ route('admin.reports.customers') }}" class="btn btn-secondary">{{ __('Customers statement') }}</a>
</div>
@endsection
