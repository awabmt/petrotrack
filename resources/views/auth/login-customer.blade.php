@extends('layouts.auth')

@section('title', __('Customer login') . ' – ' . __('messages.app_name'))

@section('auth-content')
<h1>{{ __('Customer login') }}</h1>
<p class="subtitle">{{ __('Customer login subtitle') }}</p>
<form action="{{ route('login') }}" method="POST">
    @csrf
    <div class="form-group">
        <label for="company_code">{{ __('Company code') }}</label>
        <input id="company_code" type="text" name="company_code" class="form-control" value="{{ old('company_code') }}" required placeholder="1234" autocomplete="organization-title" style="font-family: 'Cairo', ui-monospace, monospace;">
        <span class="form-hint">{{ __('Your 4-digit company code from your approval email.') }}</span>
    </div>
    <div class="form-group">
        <label for="email">{{ __('Email') }}</label>
        <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="name@example.com">
    </div>
    <div class="form-group">
        <label for="password">{{ __('Password') }}</label>
        <input id="password" type="password" name="password" class="form-control" required placeholder="••••••••">
    </div>
    <div class="form-group">
        <label class="checkbox-wrap">
            <input type="checkbox" name="remember">
            <span>{{ __('Remember me') }}</span>
        </label>
    </div>
    <button type="submit" class="btn-auth">{{ __('Login') }}</button>
</form>
@endsection

@section('auth-footer')
<a href="{{ route('login.station') }}">⛽ {{ __('Station login') }}</a>
<span class="sep">·</span>
<a href="{{ route('login') }}">{{ __('Choose login type') }}</a>
<span class="sep">·</span>
<a href="{{ url('/') }}">{{ __('Home') }}</a>
<span class="sep">·</span>
<a href="{{ route('register') }}">{{ __('Register') }}</a>
@endsection
