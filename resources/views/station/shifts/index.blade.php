@extends('layouts.dashboard')
@section('title', __('Shifts'))
@php $dashboardHomeRoute = 'station.dashboard'; @endphp
@section('sidebar')
    <a href="{{ route('station.dashboard') }}"><span class="icon">📊</span>{{ __('Dashboard') }}</a>
    <a href="{{ route('station.shifts.index') }}" class="active"><span class="icon">🕐</span>{{ __('Shifts') }}</a>
    <a href="{{ route('station.transactions.index') }}"><span class="icon">⛽</span>{{ __('Transactions') }}</a>
    <a href="{{ route('station.settlements.index') }}"><span class="icon">💰</span>{{ __('Settlements') }}</a>
    <a href="{{ route('station.attendants.index') }}"><span class="icon">👥</span>{{ __('Employees') }}</a>
    <a href="{{ route('station.reports.index') }}"><span class="icon">📈</span>{{ __('Reports') }}</a>
@endsection
@section('station-banner')
    @include('station.partials.page-banner', ['title' => __('Shifts')])
@endsection
@section('content')
<div class="card">
    <table>
        <thead><tr><th>{{ __('ID') }}</th><th>{{ __('Attendant') }}</th><th>{{ __('Opened') }}</th><th>{{ __('Closed') }}</th><th>{{ __('Amount') }}</th></tr></thead>
        <tbody>
            @foreach($shifts as $s)
            <tr>
                <td>{{ $s->id }}</td>
                <td>{{ $s->attendant->user->name ?? '-' }}</td>
                <td>{{ $s->opened_at->format('Y-m-d H:i') }}</td>
                <td>{{ $s->closed_at ? $s->closed_at->format('Y-m-d H:i') : '-' }}</td>
                <td>{{ number_format($s->total_amount/100) }} SDG</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $shifts->links() }}
</div>
@endsection
