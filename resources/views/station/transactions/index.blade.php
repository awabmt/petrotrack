@extends('layouts.dashboard')
@section('title', __('Transactions'))
@php $dashboardHomeRoute = 'station.dashboard'; @endphp
@section('sidebar')
    <a href="{{ route('station.dashboard') }}"><span class="icon">📊</span>{{ __('Dashboard') }}</a>
    <a href="{{ route('station.shifts.index') }}"><span class="icon">🕐</span>{{ __('Shifts') }}</a>
    <a href="{{ route('station.transactions.index') }}" class="active"><span class="icon">⛽</span>{{ __('Transactions') }}</a>
    <a href="{{ route('station.settlements.index') }}"><span class="icon">💰</span>{{ __('Settlements') }}</a>
    <a href="{{ route('station.attendants.index') }}"><span class="icon">👥</span>{{ __('Employees') }}</a>
    <a href="{{ route('station.reports.index') }}"><span class="icon">📈</span>{{ __('Reports') }}</a>
@endsection
@section('station-banner')
    @include('station.partials.page-banner', ['title' => __('Transactions')])
@endsection
@section('content')
<div class="card">
    <table>
        <thead><tr><th>{{ __('ID') }}</th><th>{{ __('Vehicle') }}</th><th>{{ __('Amount') }}</th><th>{{ __('Date') }}</th></tr></thead>
        <tbody>
            @foreach($transactions as $t)
            <tr>
                <td>{{ $t->id }}</td>
                <td>{{ $t->vehicle->plate ?? '-' }}</td>
                <td>{{ number_format($t->amount/100) }} SDG</td>
                <td>{{ $t->created_at->format('Y-m-d H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $transactions->links() }}
</div>
@endsection
