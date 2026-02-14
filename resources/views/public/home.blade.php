@extends('layouts.app')

@section('title', __('messages.app_name') . ' – ' . __('Smart Fuel Management'))

@section('styles')
<style>
    /* نظام ألوان موحّد: أزرق #1e3a5f | أزرق غامق #152942 | برتقالي #e8952e */
    .home-page {
        --hp-radius: 20px;
        --hp-shadow: 0 8px 32px rgba(30, 58, 95, 0.08);
        --hp-shadow-hover: 0 16px 48px rgba(30, 58, 95, 0.12);
        background: #f1f5f9;
        padding: 1.5rem 0 2rem;
    }

    .hero {
        position: relative;
        background: linear-gradient(160deg, #0d1929 0%, var(--petro-primary-dark) 45%, var(--petro-primary) 100%);
        padding: 4.5rem 1.5rem 5.5rem;
        text-align: center;
        color: var(--petro-white);
        margin: 0 auto 3rem;
        max-width: 1200px;
        border-radius: var(--hp-radius);
        box-shadow: var(--hp-shadow), 0 0 0 1px rgba(255,255,255,0.04) inset;
        overflow: hidden;
    }
    .hero::before {
        content: '';
        position: absolute;
        top: -40%; inset-inline-start: -30%;
        width: 70%; height: 100%;
        background: radial-gradient(ellipse, rgba(232, 149, 46, 0.06) 0%, transparent 55%);
        pointer-events: none;
    }
    .hero::after {
        content: '';
        position: absolute;
        bottom: -20%; inset-inline-end: -20%;
        width: 50%; height: 70%;
        background: radial-gradient(ellipse, rgba(255,255,255,0.03) 0%, transparent 55%);
        pointer-events: none;
    }
    .hero .container { position: relative; z-index: 1; }
    .hero .hero-logo { margin-bottom: 2rem; }
    .hero .hero-logo img {
        max-height: 150px; width: auto; max-width: 85%;
        margin: 0 auto; display: block; object-fit: contain;
        filter: drop-shadow(0 8px 24px rgba(0,0,0,0.25));
    }
    .hero h2 {
        font-size: 1.75rem; font-weight: 800; margin: 0 0 0.85rem;
        color: var(--petro-white);
        max-width: 600px; margin-inline: auto;
        line-height: 1.4; letter-spacing: -0.02em;
    }
    .hero p.lead {
        font-size: 1.1rem; color: rgba(255,255,255,0.88);
        margin-bottom: 2.5rem; max-width: 540px; margin-inline: auto;
        line-height: 1.7;
    }
    .hero .hero-btns { display: flex; flex-wrap: wrap; justify-content: center; gap: 0.85rem; }
    .hero .btn {
        margin: 0; padding: 0.85rem 1.75rem; font-weight: 700;
        border-radius: 14px; min-width: 170px; justify-content: center;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hero .btn:hover { transform: translateY(-2px); }
    .hero .btn-accent {
        background: var(--petro-accent);
        color: var(--petro-primary-dark);
        border: none;
        box-shadow: 0 6px 20px rgba(232, 149, 46, 0.35);
    }
    .hero .btn-accent:hover { box-shadow: 0 10px 28px rgba(232, 149, 46, 0.45); }
    .hero .btn-outline {
        background: rgba(255,255,255,0.08);
        border: 2px solid rgba(255,255,255,0.5);
        color: var(--petro-white);
    }
    .hero .btn-outline:hover { background: rgba(255,255,255,0.18); border-color: var(--petro-white); color: var(--petro-white); }

    .section {
        padding: 4.5rem 1.5rem;
        background: var(--petro-white);
    }
    .section-alt {
        background: #f8fafc;
    }
    .section .container { max-width: 1100px; margin: 0 auto; }
    .section-head {
        text-align: center;
        margin-bottom: 3rem;
    }
    .section-title {
        font-size: 1.75rem;
        color: var(--petro-primary);
        margin: 0 0 0.6rem;
        font-weight: 800;
        letter-spacing: -0.02em;
    }
    .section-title::after {
        content: '';
        display: block;
        width: 48px;
        height: 4px;
        background: var(--petro-accent);
        border-radius: 2px;
        margin: 0.75rem auto 0;
    }
    .section-subtitle {
        color: var(--petro-muted);
        font-size: 1.05rem;
        max-width: 560px;
        margin: 0 auto;
        line-height: 1.6;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 1.75rem;
    }
    .feature-card {
        background: var(--petro-white);
        border-radius: var(--hp-radius);
        padding: 2rem 1.75rem;
        box-shadow: var(--hp-shadow);
        border: 1px solid rgba(30, 58, 95, 0.06);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .feature-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--hp-shadow-hover);
        border-color: rgba(232, 149, 46, 0.2);
    }
    .feature-card .icon {
        width: 60px; height: 60px;
        background: linear-gradient(135deg, rgba(232, 149, 46, 0.12) 0%, rgba(232, 149, 46, 0.06) 100%);
        color: var(--petro-accent);
        border-radius: 16px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 1.6rem; margin-bottom: 1.25rem;
    }
    .feature-card h3 {
        font-size: 1.15rem; color: var(--petro-primary);
        margin-bottom: 0.5rem; font-weight: 700;
    }
    .feature-card p {
        font-size: 0.95rem; color: var(--petro-text);
        margin: 0; line-height: 1.6;
        opacity: 0.9;
    }

    .steps {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
        counter-reset: step;
    }
    @media (max-width: 900px) { .steps { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 500px) { .steps { grid-template-columns: 1fr; } }
    .step {
        position: relative;
        padding: 2rem 1.5rem;
        background: var(--petro-white);
        border-radius: var(--hp-radius);
        box-shadow: var(--hp-shadow);
        border: 1px solid rgba(30, 58, 95, 0.06);
        transition: box-shadow 0.25s ease;
    }
    .step:hover { box-shadow: var(--hp-shadow-hover); }
    .step::before {
        counter-increment: step; content: counter(step);
        position: absolute; top: 1.25rem; inset-inline-end: 1.25rem;
        width: 40px; height: 40px;
        background: var(--petro-primary);
        color: var(--petro-white);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 1rem;
    }
    .step h3 {
        font-size: 1.1rem; color: var(--petro-primary);
        margin-bottom: 0.5rem; font-weight: 700;
        padding-inline-end: 3rem;
    }
    .step p { font-size: 0.9rem; color: var(--petro-muted); margin: 0; line-height: 1.6; }

    .audience {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.75rem;
    }
    .audience-card {
        background: var(--petro-white);
        border-radius: var(--hp-radius);
        padding: 2rem 1.5rem;
        text-align: center;
        border: 1px solid rgba(30, 58, 95, 0.08);
        box-shadow: 0 4px 20px rgba(30, 58, 95, 0.06);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .audience-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--hp-shadow-hover);
        border-color: var(--petro-primary);
    }
    .audience-card h3 {
        color: var(--petro-primary);
        font-size: 1.15rem; margin-bottom: 0.6rem;
        font-weight: 700;
    }
    .audience-card p {
        font-size: 0.9rem; color: var(--petro-muted);
        margin: 0; line-height: 1.55;
    }

    .station-cta-box {
        background: linear-gradient(135deg, rgba(232, 149, 46, 0.06) 0%, rgba(30, 58, 95, 0.04) 100%);
        border: 2px solid rgba(232, 149, 46, 0.25);
        border-radius: var(--hp-radius);
        padding: 3rem 2.5rem;
        text-align: center;
        max-width: 700px;
        margin: 0 auto;
    }
    .station-cta-icon { font-size: 3rem; margin-bottom: 1rem; opacity: 0.9; }
    .station-cta-title {
        font-size: 1.6rem; color: var(--petro-primary);
        margin: 0 0 0.75rem; font-weight: 800;
    }
    .station-cta-desc {
        font-size: 1.05rem; color: var(--petro-muted);
        margin: 0 0 1.75rem;
        max-width: 520px; margin-inline: auto;
        line-height: 1.65;
    }
    .station-cta-btn {
        background: var(--petro-accent);
        color: var(--petro-primary-dark);
        font-weight: 700;
        padding: 0.85rem 2rem;
        border-radius: 14px;
        border: none;
        transition: transform 0.2s ease, filter 0.2s ease;
    }
    .station-cta-btn:hover { transform: translateY(-2px); filter: brightness(1.05); color: var(--petro-primary-dark); }
    .station-cta-note { font-size: 0.9rem; color: var(--petro-muted); margin: 1.25rem 0 0; font-weight: 600; }

    .cta-box {
        background: linear-gradient(145deg, var(--petro-primary) 0%, var(--petro-primary-dark) 100%);
        color: var(--petro-white);
        padding: 4rem 2.5rem;
        border-radius: var(--hp-radius);
        text-align: center;
        max-width: 720px;
        margin: 0 auto;
        box-shadow: var(--hp-shadow-hover);
    }
    .cta-box h2 {
        font-size: 1.65rem; font-weight: 800;
        margin-bottom: 0.6rem;
        color: var(--petro-white);
    }
    .cta-box p {
        font-size: 1.05rem;
        color: rgba(255,255,255,0.9);
        margin-bottom: 2rem;
        line-height: 1.6;
    }
    .cta-box .cta-btns {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.85rem;
    }
    .cta-box .btn {
        background: var(--petro-accent);
        color: var(--petro-primary-dark);
        border: none;
        padding: 0.85rem 1.75rem;
        border-radius: 14px;
        font-weight: 700;
    }
    .cta-box .btn:hover { background: var(--petro-accent-light); color: var(--petro-primary-dark); }
    .cta-box .btn-outline {
        background: transparent;
        border: 2px solid rgba(255,255,255,0.6);
        color: var(--petro-white);
    }
    .cta-box .btn-outline:hover { background: rgba(255,255,255,0.15); border-color: var(--petro-white); color: var(--petro-white); }

    @media (max-width: 768px) {
        .hero { padding: 3.5rem 1.25rem 4.5rem; margin: 0 1rem 2rem; }
        .hero .hero-logo img { max-height: 120px; }
        .hero h2 { font-size: 1.4rem; }
        .hero p.lead { font-size: 1rem; margin-bottom: 2rem; }
        .hero .btn { min-width: 160px; padding: 0.75rem 1.5rem; font-size: 0.95rem; }
        .section, .section-alt { padding: 3.5rem 1rem; }
        .section-head { margin-bottom: 2.5rem; }
        .section-title { font-size: 1.5rem; }
    }
    @media (max-width: 480px) {
        .hero .hero-btns { flex-direction: column; }
        .hero .btn { width: 100%; max-width: 300px; }
    }
</style>
@endsection

@section('content')
<div class="home-page">
<section class="hero">
    <div class="container">
        <div class="hero-logo">
            <img src="{{ asset('images/Asset 9-8.png') }}" alt="{{ __('messages.app_name') }}">
        </div>
        <h2>{{ __('messages.welcome') }}</h2>
        <p class="lead">{{ __('Hero subtitle') }}</p>
        <div class="hero-btns">
            <a href="{{ route('subscription.request') }}" class="btn btn-accent">{{ __('Request subscription') }}</a>
            <a href="{{ route('plans') }}" class="btn btn-outline">{{ __('View plans') }}</a>
            <a href="{{ route('subscription.request') }}?tab=station" class="btn btn-outline">{{ __('Register as station') }}</a>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <h2 class="section-title">{{ __('Why PETRO TRACK?') }}</h2>
            <p class="section-subtitle">{{ __('Features subtitle') }}</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="icon">⛽</div>
                <h3>{{ __('Feature 1 title') }}</h3>
                <p>{{ __('Feature 1 text') }}</p>
            </div>
            <div class="feature-card">
                <div class="icon">📱</div>
                <h3>{{ __('Feature 2 title') }}</h3>
                <p>{{ __('Feature 2 text') }}</p>
            </div>
            <div class="feature-card">
                <div class="icon">🔒</div>
                <h3>{{ __('Feature 3 title') }}</h3>
                <p>{{ __('Feature 3 text') }}</p>
            </div>
            <div class="feature-card">
                <div class="icon">📊</div>
                <h3>{{ __('Feature 4 title') }}</h3>
                <p>{{ __('Feature 4 text') }}</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2 class="section-title">{{ __('How it works') }}</h2>
            <p class="section-subtitle">{{ __('How it works subtitle') }}</p>
        </div>
        <div class="steps">
            <div class="step"><h3>{{ __('Step 1 title') }}</h3><p>{{ __('Step 1 text') }}</p></div>
            <div class="step"><h3>{{ __('Step 2 title') }}</h3><p>{{ __('Step 2 text') }}</p></div>
            <div class="step"><h3>{{ __('Step 3 title') }}</h3><p>{{ __('Step 3 text') }}</p></div>
            <div class="step"><h3>{{ __('Step 4 title') }}</h3><p>{{ __('Step 4 text') }}</p></div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <h2 class="section-title">{{ __('Who is it for?') }}</h2>
            <p class="section-subtitle">{{ __('Who is it for subtitle') }}</p>
        </div>
        <div class="audience">
            <div class="audience-card"><h3>{{ __('Audience 1') }}</h3><p>{{ __('Audience 1 text') }}</p></div>
            <div class="audience-card"><h3>{{ __('Audience 2') }}</h3><p>{{ __('Audience 2 text') }}</p></div>
            <div class="audience-card"><h3>{{ __('Audience 3') }}</h3><p>{{ __('Audience 3 text') }}</p></div>
            <div class="audience-card"><h3>{{ __('Audience 4') }}</h3><p>{{ __('Audience 4 text') }}</p></div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="station-cta-box">
            <div class="station-cta-icon">⛽</div>
            <h2 class="station-cta-title">{{ __('Join as fuel station') }}</h2>
            <p class="station-cta-desc">{{ __('Join as station CTA desc') }}</p>
            <a href="{{ route('subscription.request') }}?tab=station" class="btn station-cta-btn">{{ __('Register as station') }}</a>
            <p class="station-cta-note">{{ __('Station registration free no subscription') }}</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cta-box">
            <h2>{{ __('Ready to start?') }}</h2>
            <p>{{ __('CTA subtitle') }}</p>
            <div class="cta-btns">
                <a href="{{ route('subscription.request') }}" class="btn">{{ __('Request subscription') }}</a>
                <a href="{{ route('subscription.request') }}?tab=station" class="btn btn-outline">{{ __('Register as station') }}</a>
                <a href="{{ route('contact') }}" class="btn btn-outline">{{ __('Contact') }}</a>
            </div>
        </div>
    </div>
</section>
</div>
@endsection
