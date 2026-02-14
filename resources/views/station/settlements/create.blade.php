@extends('layouts.dashboard')
@section('title', __('Request settlement'))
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
    @include('station.partials.page-banner', ['title' => __('Request settlement')])
@endsection
@section('content')
@if($wallet->balance < 100)
    <div class="card" style="border-color: #fde68a; background: #fffbeb;">
        <p style="margin: 0; color: #92400e;">{{ __('Your wallet balance is zero or too low to request a settlement.') }}</p>
        <a href="{{ route('station.settlements.index') }}" class="btn btn-secondary" style="margin-top: 1rem;">{{ __('Back to settlements') }}</a>
    </div>
@else
    <div class="card">
        <p style="margin: 0 0 1rem;">{{ __('Available balance') }}: <strong>{{ number_format($wallet->balance / 100) }} SDG</strong></p>
        <form action="{{ route('station.settlements.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="amount_sdg">{{ __('Amount (SDG)') }} *</label>
                <input type="number" id="amount_sdg" name="amount_sdg" class="form-control" min="1" max="{{ (int)($wallet->balance / 100) }}" step="1" value="{{ old('amount_sdg') }}" required>
                <span class="text-muted" style="font-size: 0.85rem;">{{ __('Max') }}: {{ number_format($wallet->balance / 100) }} SDG</span>
                @error('amount_sdg')<span class="error-text" style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
            </div>
            <button type="submit" class="btn btn-primary">{{ __('Submit settlement request') }}</button>
            <a href="{{ route('station.settlements.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
        </form>
    </div>
@endif
@endsection
