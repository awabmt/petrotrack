@extends('layouts.auth')

@section('title', __('Admin login') . ' – ' . __('messages.app_name'))

@section('auth-content')
<h1>{{ __('Admin login') }}</h1>
<p class="subtitle">{{ __('Admin login subtitle') }}</p>
<form action="{{ route('login') }}" method="POST">
    @csrf
    <div class="form-group">
        <label for="email">{{ __('Email') }}</label>
        <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="admin@example.com">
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
<a href="{{ route('login') }}">{{ __('Choose login type') }}</a>
<span class="sep">·</span>
<a href="{{ url('/') }}">{{ __('Home') }}</a>
@endsection
