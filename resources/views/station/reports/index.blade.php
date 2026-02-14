@extends('layouts.dashboard')
@section('title', __('Reports'))
@php $dashboardHomeRoute = 'station.dashboard'; @endphp
@section('sidebar')
    <a href="{{ route('station.dashboard') }}"><span class="icon">📊</span>{{ __('Dashboard') }}</a>
    <a href="{{ route('station.shifts.index') }}"><span class="icon">🕐</span>{{ __('Shifts') }}</a>
    <a href="{{ route('station.transactions.index') }}"><span class="icon">⛽</span>{{ __('Transactions') }}</a>
    <a href="{{ route('station.settlements.index') }}"><span class="icon">💰</span>{{ __('Settlements') }}</a>
    <a href="{{ route('station.attendants.index') }}"><span class="icon">👥</span>{{ __('Employees') }}</a>
    <a href="{{ route('station.reports.index') }}" class="active"><span class="icon">📈</span>{{ __('Reports') }}</a>
@endsection
@section('station-banner')
    @include('station.partials.page-banner', ['title' => __('Reports')])
@endsection
@section('content')
<form method="GET" action="{{ route('station.reports.index') }}" class="card" style="margin-bottom: 1.5rem; display: flex; flex-wrap: wrap; align-items: flex-end; gap: 1rem;">
    <div class="form-group" style="margin-bottom: 0;">
        <label for="from">{{ __('From date') }}</label>
        <input type="date" id="from" name="from" class="form-control" value="{{ $from->format('Y-m-d') }}">
    </div>
    <div class="form-group" style="margin-bottom: 0;">
        <label for="to">{{ __('To date') }}</label>
        <input type="date" id="to" name="to" class="form-control" value="{{ $to->format('Y-m-d') }}">
    </div>
    <button type="submit" class="btn btn-primary">{{ __('Apply') }}</button>
</form>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem; margin-bottom: 1.5rem;">
    <div class="card" style="margin-bottom: 0;">
        <div style="font-size: 0.8rem; font-weight: 600; color: var(--petro-muted); text-transform: uppercase;">{{ __('Total fueling') }}</div>
        <div style="font-size: 1.5rem; font-weight: 800; color: var(--petro-primary);">{{ number_format($totalAmount / 100) }} SDG</div>
    </div>
    <div class="card" style="margin-bottom: 0;">
        <div style="font-size: 0.8rem; font-weight: 600; color: var(--petro-muted); text-transform: uppercase;">{{ __('Transaction count') }}</div>
        <div style="font-size: 1.5rem; font-weight: 800; color: var(--petro-primary);">{{ $transactionCount }}</div>
    </div>
    <div class="card" style="margin-bottom: 0;">
        <div style="font-size: 0.8rem; font-weight: 600; color: var(--petro-muted); text-transform: uppercase;">{{ __('Shifts count') }}</div>
        <div style="font-size: 1.5rem; font-weight: 800; color: var(--petro-primary);">{{ $shiftsCount }}</div>
    </div>
    <div class="card" style="margin-bottom: 0;">
        <div style="font-size: 0.8rem; font-weight: 600; color: var(--petro-muted); text-transform: uppercase;">{{ __('Shifts total') }}</div>
        <div style="font-size: 1.5rem; font-weight: 800; color: var(--petro-primary);">{{ number_format($shiftsTotalAmount / 100) }} SDG</div>
    </div>
</div>

<div class="card">
    <h3 style="margin: 0 0 1rem; font-size: 1.05rem; color: var(--petro-primary);">{{ __('By employee') }}</h3>
    @if($byAttendant->isNotEmpty())
        <table class="dash-table" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="padding: 0.75rem; text-align: start;">{{ __('Employee') }}</th>
                    <th style="padding: 0.75rem; text-align: start;">{{ __('Transactions') }}</th>
                    <th style="padding: 0.75rem; text-align: start;">{{ __('Total amount') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($byAttendant as $row)
                    <tr>
                        <td style="padding: 0.75rem;">{{ $row->name }}</td>
                        <td style="padding: 0.75rem;">{{ $row->cnt }}</td>
                        <td style="padding: 0.75rem; font-weight: 700;">{{ number_format($row->total / 100) }} SDG</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="margin: 0; color: var(--petro-muted);">{{ __('No data for this period.') }}</p>
    @endif
</div>
@endsection
