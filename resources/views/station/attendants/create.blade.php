@extends('layouts.dashboard')
@section('title', __('Add employee'))
@php $dashboardHomeRoute = 'station.dashboard'; @endphp
@section('sidebar')
    <a href="{{ route('station.dashboard') }}"><span class="icon">📊</span>{{ __('Dashboard') }}</a>
    <a href="{{ route('station.shifts.index') }}"><span class="icon">🕐</span>{{ __('Shifts') }}</a>
    <a href="{{ route('station.transactions.index') }}"><span class="icon">⛽</span>{{ __('Transactions') }}</a>
    <a href="{{ route('station.settlements.index') }}"><span class="icon">💰</span>{{ __('Settlements') }}</a>
    <a href="{{ route('station.attendants.index') }}" class="active"><span class="icon">👥</span>{{ __('Employees') }}</a>
    <a href="{{ route('station.reports.index') }}"><span class="icon">📈</span>{{ __('Reports') }}</a>
@endsection
@section('station-banner')
    @include('station.partials.page-banner', ['title' => __('Add employee')])
@endsection
@section('content')
<div class="card">
    <p style="margin: 0 0 1.25rem; color: var(--petro-muted);">{{ __('Create an account for a station worker. They will use this email and password to log in to the mobile app for fueling.') }}</p>
    <form action="{{ route('station.attendants.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">{{ __('Name') }} *</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required maxlength="255">
            @error('name')<span class="error-text" style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label for="email">{{ __('Email') }} *</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
            @error('email')<span class="error-text" style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label for="password">{{ __('Password') }} *</label>
            <input type="password" id="password" name="password" class="form-control" required minlength="8" autocomplete="new-password">
            <span class="text-muted" style="font-size: 0.85rem;">{{ __('At least 8 characters, letters and numbers.') }}</span>
            @error('password')<span class="error-text" style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label for="password_confirmation">{{ __('Confirm password') }} *</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required autocomplete="new-password">
        </div>
        <button type="submit" class="btn btn-primary">{{ __('Create employee') }}</button>
        <a href="{{ route('station.attendants.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
    </form>
</div>
@endsection
