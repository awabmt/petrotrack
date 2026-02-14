@extends('layouts.dashboard')
@section('title', __('Settlements'))
@php $dashboardHomeRoute = 'station.dashboard'; @endphp
@section('sidebar')
    <a href="{{ route('station.dashboard') }}"><span class="icon">📊</span>{{ __('Dashboard') }}</a>
    <a href="{{ route('station.shifts.index') }}"><span class="icon">🕐</span>{{ __('Shifts') }}</a>
    <a href="{{ route('station.transactions.index') }}"><span class="icon">⛽</span>{{ __('Transactions') }}</a>
    <a href="{{ route('station.settlements.index') }}" class="active"><span class="icon">💰</span>{{ __('Settlements') }}</a>
    <a href="{{ route('station.attendants.index') }}"><span class="icon">👥</span>{{ __('Employees') }}</a>
    <a href="{{ route('station.reports.index') }}"><span class="icon">📈</span>{{ __('Reports') }}</a>
@endsection
@section('station-banner')
    @include('station.partials.page-banner', ['title' => __('Settlements')])
@endsection
@section('content')
<div class="card" style="margin-bottom: 1.5rem;">
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
        <div>
            <strong>{{ __('Wallet balance') }}:</strong> <span style="font-size: 1.25rem; color: var(--petro-primary); font-weight: 700;">{{ number_format($wallet->balance / 100) }} SDG</span>
        </div>
        @if($wallet->balance >= 100)
            <a href="{{ route('station.settlements.create') }}" class="btn btn-primary">{{ __('Request settlement') }}</a>
        @endif
    </div>
</div>
<div class="card">
    <table>
        <thead><tr><th>{{ __('ID') }}</th><th>{{ __('Amount') }}</th><th>{{ __('Status') }}</th><th>{{ __('Date') }}</th></tr></thead>
        <tbody>
            @foreach($settlements as $s)
            <tr>
                <td>{{ $s->id }}</td>
                <td>{{ number_format($s->amount/100) }} SDG</td>
                <td>
                    @if($s->status === 'pending')<span class="badge badge-pending">{{ __('Pending') }}</span>
                    @elseif($s->status === 'approved' || $s->status === 'paid')<span class="badge badge-approved">{{ __(ucfirst($s->status)) }}</span>
                    @else<span class="badge badge-rejected">{{ __('Rejected') }}</span>@endif
                </td>
                <td>{{ $s->created_at->format('Y-m-d H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $settlements->links() }}
</div>
@endsection
