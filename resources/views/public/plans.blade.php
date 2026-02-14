@extends('layouts.app')

@section('title', __('Plans') . ' – ' . __('messages.app_name'))

@section('styles')
<style>
    .plans-page {
        --plans-radius: 20px;
        --plans-shadow: 0 8px 32px rgba(30, 58, 95, 0.08);
        --plans-shadow-hover: 0 20px 50px rgba(30, 58, 95, 0.14);
        background: #f1f5f9;
        padding: 1.5rem 0 4rem;
    }
    .page-hero {
        position: relative;
        background: linear-gradient(160deg, #0d1929 0%, var(--petro-primary-dark) 45%, var(--petro-primary) 100%);
        padding: 4rem 1.5rem 4.5rem;
        text-align: center;
        color: var(--petro-white);
        margin: 0 auto 3rem;
        max-width: 1100px;
        border-radius: var(--plans-radius);
        box-shadow: var(--plans-shadow), 0 0 0 1px rgba(255,255,255,0.04) inset;
        overflow: hidden;
    }
    .page-hero::before {
        content: '';
        position: absolute;
        top: -40%; inset-inline-start: -20%;
        width: 60%; height: 100%;
        background: radial-gradient(ellipse, rgba(232, 149, 46, 0.08) 0%, transparent 55%);
        pointer-events: none;
    }
    .page-hero .container { position: relative; z-index: 1; }
    .page-hero h1 {
        font-size: 1.85rem;
        font-weight: 800;
        color: var(--petro-white);
        margin: 0 0 0.6rem;
        letter-spacing: -0.02em;
    }
    .page-hero p {
        color: rgba(255,255,255,0.88);
        font-size: 1.05rem;
        max-width: 540px;
        margin: 0 auto;
        line-height: 1.6;
    }
    .plans-section {
        padding: 0 1.5rem 2rem;
    }
    .plans-section .container {
        max-width: 1100px;
        margin: 0 auto;
    }
    .plans-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.75rem;
        align-items: stretch;
    }
    .plan-card {
        position: relative;
        background: var(--petro-white);
        border-radius: var(--plans-radius);
        padding: 0;
        box-shadow: var(--plans-shadow);
        border: 1px solid rgba(30, 58, 95, 0.06);
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .plan-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--plans-shadow-hover);
        border-color: rgba(232, 149, 46, 0.25);
    }
    .plan-card.plan-featured {
        border: 2px solid var(--petro-accent);
        box-shadow: var(--plans-shadow), 0 0 0 1px rgba(232, 149, 46, 0.2);
    }
    .plan-card.plan-featured:hover {
        box-shadow: var(--plans-shadow-hover), 0 0 0 1px rgba(232, 149, 46, 0.3);
    }
    .plan-card .plan-accent-bar {
        height: 4px;
        background: linear-gradient(90deg, var(--petro-accent) 0%, var(--petro-accent-light) 100%);
        flex-shrink: 0;
    }
    .plan-card.plan-featured .plan-accent-bar {
        height: 5px;
        background: var(--petro-accent);
    }
    .plan-card .plan-body {
        padding: 1.75rem 1.75rem 1.5rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .plan-card .plan-badge {
        position: absolute;
        top: 1rem;
        inset-inline-end: 1rem;
        background: var(--petro-accent);
        color: var(--petro-primary-dark);
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.35rem 0.75rem;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }
    .plan-card h3 {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--petro-primary);
        margin: 0 0 0.25rem;
        padding-inline-end: 5rem;
    }
    .plan-card .name-alt {
        font-size: 0.9rem;
        color: var(--petro-muted);
        margin-bottom: 1.25rem;
    }
    .plan-card .price-wrap {
        background: linear-gradient(135deg, rgba(232, 149, 46, 0.1) 0%, rgba(232, 149, 46, 0.04) 100%);
        border-radius: 14px;
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
        border: 1px solid rgba(232, 149, 46, 0.2);
    }
    .plan-card .price {
        font-size: 1.85rem;
        font-weight: 800;
        color: var(--petro-primary);
        margin: 0;
        line-height: 1.2;
    }
    .plan-card .price span { color: var(--petro-accent); }
    .plan-card .price-note {
        font-size: 0.85rem;
        color: var(--petro-muted);
        margin: 0.35rem 0 0;
    }
    .plan-card .plan-divider {
        height: 1px;
        background: rgba(30, 58, 95, 0.08);
        margin: 0 0 1.25rem;
    }
    .plan-privileges {
        list-style: none;
        margin: 0 0 1.5rem;
        padding: 0;
        font-size: 0.92rem;
        color: var(--petro-text);
        flex: 1;
    }
    .plan-privileges li {
        padding: 0.4rem 0;
        padding-inline-start: 1.75rem;
        position: relative;
        line-height: 1.45;
    }
    .plan-privileges li::before {
        content: '';
        position: absolute;
        inset-inline-start: 0;
        top: 0.65em;
        width: 6px;
        height: 6px;
        background: var(--petro-accent);
        border-radius: 50%;
    }
    .plan-card .btn-wrap {
        padding: 0 1.75rem 1.75rem;
        margin-top: auto;
    }
    .plan-card .btn {
        display: block;
        width: 100%;
        text-align: center;
        padding: 0.85rem 1.25rem;
        font-weight: 700;
        border-radius: 14px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .plan-card .btn:hover { transform: translateY(-2px); }
    .plan-card .btn-primary {
        background: var(--petro-primary);
        color: var(--petro-white);
        border: none;
    }
    .plan-card .btn-primary:hover {
        background: var(--petro-primary-dark);
        color: var(--petro-white);
        box-shadow: 0 8px 24px rgba(30, 58, 95, 0.25);
    }
    .plan-card.plan-featured .btn-primary {
        background: var(--petro-accent);
        color: var(--petro-primary-dark);
    }
    .plan-card.plan-featured .btn-primary:hover {
        background: var(--petro-accent-light);
        color: var(--petro-primary-dark);
        box-shadow: 0 8px 24px rgba(232, 149, 46, 0.35);
    }
    @media (max-width: 768px) {
        .plans-page { padding: 1rem 0 3rem; }
        .page-hero {
            padding: 3rem 1.25rem 3.5rem;
            margin: 0 1rem 2rem;
        }
        .page-hero h1 { font-size: 1.5rem; }
        .plans-grid { grid-template-columns: 1fr; gap: 1.5rem; }
        .plan-card .plan-body { padding: 1.5rem 1.5rem 1.25rem; }
        .plan-card .btn-wrap { padding: 0 1.5rem 1.5rem; }
    }
</style>
@endsection

@section('content')
<div class="plans-page">
<section class="page-hero">
    <div class="container">
        <h1>{{ __('Subscription plans') }}</h1>
        <p>{{ __('Smart fuel management for individuals, companies and government. Sudan only – currency SDG.') }}</p>
    </div>
</section>

<section class="plans-section">
    <div class="container">
        <div class="plans-grid">
            @php $total = $plans->count(); $index = 0; @endphp
            @foreach($plans as $plan)
            @php
                $isFeatured = $total >= 2 && $index === (int) floor($total / 2);
                $index++;
            @endphp
            <div class="plan-card {{ $isFeatured ? 'plan-featured' : '' }}">
                <div class="plan-accent-bar"></div>
                <div class="plan-body">
                    @if($isFeatured)
                        <span class="plan-badge">{{ __('Recommended') }}</span>
                    @endif
                    @if(app()->getLocale() === 'ar' && $plan->name_ar)
                        <h3>{{ $plan->name_ar }}</h3>
                        @if($plan->name)<p class="name-alt">{{ $plan->name }}</p>@endif
                    @else
                        <h3>{{ $plan->name }}</h3>
                        @if($plan->name_ar)<p class="name-alt">{{ $plan->name_ar }}</p>@endif
                    @endif
                    <div class="price-wrap">
                        <p class="price"><span>{{ number_format($plan->price_sdg / 100) }}</span> SDG</p>
                        <p class="price-note">/ {{ $plan->duration_days }} {{ __('days') }}</p>
                    </div>
                    <div class="plan-divider"></div>
                    <ul class="plan-privileges">
                        @foreach($plan->getPrivilegesList() as $privilege)
                            <li>{{ $privilege }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="btn-wrap">
                    <a href="{{ route('subscription.request') }}?plan={{ $plan->id }}" class="btn btn-primary">{{ __('Subscribe') }}</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
</div>
@endsection
