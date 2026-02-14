@extends('layouts.auth')

@section('title', __('Register') . ' – ' . __('messages.app_name'))

@section('auth-content')
<h1>{{ __('Register') }}</h1>
<p class="subtitle">{{ __('Register subtitle') }}</p>
<form action="{{ route('register') }}" method="POST" id="register-form">
    @csrf
    <div class="form-group">
        <label for="name">{{ __('Name') }} *</label>
        <input id="name" type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="{{ __('Your name') }}">
    </div>
    <div class="form-group">
        <label for="email">{{ __('Email') }} *</label>
        <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="name@example.com">
    </div>
    <div class="form-group">
        <label for="password">{{ __('Password') }} *</label>
        <input id="password" type="password" name="password" class="form-control" required placeholder="••••••••" minlength="8">
        <p class="password-requirements">{{ __('At least 8 characters, letters and numbers.') }}</p>
    </div>
    <div class="form-group">
        <label for="password_confirmation">{{ __('Confirm password') }} *</label>
        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required placeholder="••••••••">
    </div>
    <button type="submit" class="btn-auth">{{ __('Register') }}</button>
</form>
@endsection

@section('auth-footer')
{{ __('Already have an account?') }}
<a href="{{ route('login') }}">{{ __('Login') }}</a>
<span class="sep">·</span>
<a href="{{ url('/') }}">{{ __('Home') }}</a>
@endsection
