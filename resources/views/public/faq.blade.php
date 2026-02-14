@extends('layouts.app')

@section('title', __('FAQ') . ' – ' . __('messages.app_name'))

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
    .page-hero h1 {
        font-size: 2rem;
        font-weight: 800;
        color: var(--petro-primary);
        margin: 0 0 0.5rem;
        letter-spacing: -0.02em;
    }
    .page-hero p { color: var(--petro-muted); font-size: 1.05rem; margin: 0; }
    .faq-section { padding: 0 1.5rem 4rem; max-width: 720px; margin: 0 auto; }
    .faq-item {
        background: var(--petro-white);
        border-radius: 20px;
        padding: 1.75rem 2rem;
        margin-bottom: 1rem;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
        transition: box-shadow 0.25s, border-color 0.25s, transform 0.2s;
    }
    .faq-item:hover {
        box-shadow: 0 8px 32px rgba(30, 58, 95, 0.08);
        border-color: rgba(232, 149, 46, 0.2);
        transform: translateY(-2px);
    }
    .faq-item h3 {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--petro-primary);
        margin: 0 0 0.6rem;
    }
    .faq-item p {
        font-size: 0.95rem;
        color: var(--petro-muted);
        margin: 0;
        line-height: 1.65;
    }
</style>
@endsection

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>{{ __('FAQ') }}</h1>
        <p>{{ __('Frequently asked questions about the service.') }}</p>
    </div>
</section>

<section class="faq-section">
    @for($i = 1; $i <= 10; $i++)
    <div class="faq-item">
        <h3>{{ __('faq_q' . $i) }}</h3>
        <p>{{ __('faq_a' . $i) }}</p>
    </div>
    @endfor
</section>
@endsection
