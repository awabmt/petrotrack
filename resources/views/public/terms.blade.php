@extends('layouts.app')

@section('title', __('Terms of Service') . ' – ' . __('messages.app_name'))

@section('styles')
<style>
    .page-hero {
        background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%);
        padding: 3.5rem 1.5rem;
        text-align: center;
        margin: 0 1.5rem 2rem;
        border-radius: 24px;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
    }
    .page-hero h1 { font-size: 2rem; font-weight: 800; color: var(--petro-primary); margin: 0; letter-spacing: -0.02em; }
    .legal-section { padding: 0 1.5rem 4rem; max-width: 720px; margin: 0 auto; }
    .legal-section .card { border-radius: 24px; padding: 2rem 2.25rem; box-shadow: 0 8px 32px rgba(30, 58, 95, 0.08); }
    .legal-section .card p { margin: 0; line-height: 1.75; color: var(--petro-text); }
</style>
@endsection

@section('content')
<section class="page-hero">
    <div class="container"><h1>{{ __('Terms of Service') }}</h1></div>
</section>
<section class="legal-section">
    <div class="card">
        <p>{{ __('By using PETRO TRACK you agree to these terms. The service is for Sudan only. Currency is SDG. Use of the system must comply with local laws.') }}</p>
    </div>
</section>
@endsection
