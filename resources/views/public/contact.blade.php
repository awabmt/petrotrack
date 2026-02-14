@extends('layouts.app')

@section('title', __('Contact') . ' – ' . __('messages.app_name'))

@section('styles')
<style>
    .contact-page {
        --cp-radius: 20px;
        --cp-shadow: 0 8px 32px rgba(30, 58, 95, 0.08);
        --cp-shadow-hover: 0 16px 48px rgba(30, 58, 95, 0.12);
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
        border-radius: var(--cp-radius);
        box-shadow: var(--cp-shadow), 0 0 0 1px rgba(255,255,255,0.04) inset;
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
        max-width: 560px;
        margin: 0 auto;
        line-height: 1.6;
    }
    .contact-wrap { max-width: 1100px; margin: 0 auto; padding: 0 1.5rem; }
    .contact-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 1.5rem;
        margin-bottom: 3rem;
    }
    .contact-info-card {
        background: var(--petro-white);
        border-radius: var(--cp-radius);
        padding: 1.75rem 1.5rem;
        box-shadow: var(--cp-shadow);
        border: 1px solid rgba(30, 58, 95, 0.06);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
    }
    .contact-info-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--cp-shadow-hover);
    }
    .contact-info-card .icon-wrap {
        width: 52px;
        height: 52px;
        background: linear-gradient(135deg, rgba(232, 149, 46, 0.15) 0%, rgba(232, 149, 46, 0.06) 100%);
        color: var(--petro-accent);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }
    .contact-info-card h3 {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--petro-primary);
        margin: 0 0 0.35rem;
    }
    .contact-info-card p, .contact-info-card a {
        font-size: 0.95rem;
        color: var(--petro-text);
        margin: 0;
        line-height: 1.5;
    }
    .contact-info-card a {
        color: var(--petro-accent);
        text-decoration: none;
        font-weight: 600;
    }
    .contact-info-card a:hover { text-decoration: underline; }
    .ticket-section {
        background: var(--petro-white);
        border-radius: var(--cp-radius);
        padding: 2.5rem 2rem;
        box-shadow: var(--cp-shadow);
        border: 1px solid rgba(30, 58, 95, 0.06);
        max-width: 640px;
        margin: 0 auto 3rem;
    }
    .ticket-section h2 {
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--petro-primary);
        margin: 0 0 0.5rem;
    }
    .ticket-section .subtitle {
        font-size: 0.95rem;
        color: var(--petro-muted);
        margin-bottom: 1.75rem;
    }
    .ticket-section .form-group {
        margin-bottom: 1.25rem;
    }
    .ticket-section label {
        display: block;
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--petro-primary);
        margin-bottom: 0.4rem;
    }
    .ticket-section input,
    .ticket-section textarea {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid rgba(30, 58, 95, 0.2);
        border-radius: 12px;
        font-size: 1rem;
        font-family: inherit;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .ticket-section input:focus,
    .ticket-section textarea:focus {
        outline: none;
        border-color: var(--petro-accent);
        box-shadow: 0 0 0 3px rgba(232, 149, 46, 0.15);
    }
    .ticket-section textarea {
        min-height: 160px;
        resize: vertical;
    }
    .ticket-section .btn-submit {
        background: var(--petro-accent);
        color: var(--petro-primary-dark);
        border: none;
        padding: 0.85rem 2rem;
        font-size: 1rem;
        font-weight: 700;
        border-radius: 14px;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .ticket-section .btn-submit:hover {
        background: var(--petro-accent-light);
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(232, 149, 46, 0.35);
    }
    .quick-links {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        max-width: 720px;
        margin: 0 auto;
    }
    .quick-links a {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.25rem;
        background: var(--petro-white);
        border-radius: 14px;
        color: var(--petro-primary);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.95rem;
        box-shadow: var(--cp-shadow);
        border: 1px solid rgba(30, 58, 95, 0.06);
        transition: transform 0.2s ease, border-color 0.2s ease;
    }
    .quick-links a:hover {
        transform: translateY(-2px);
        border-color: rgba(232, 149, 46, 0.3);
    }
    .quick-links a span.emoji { font-size: 1.25rem; }
    .contact-alert {
        max-width: 640px;
        margin: 0 auto 1.5rem;
        padding: 1rem 1.25rem;
        border-radius: 14px;
        font-weight: 500;
    }
    .contact-alert.alert-success { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
    .contact-alert.alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
    @media (max-width: 768px) {
        .contact-page { padding: 1rem 0 3rem; }
        .page-hero { padding: 3rem 1.25rem 3.5rem; margin: 0 1rem 2rem; }
        .page-hero h1 { font-size: 1.5rem; }
        .ticket-section { padding: 1.75rem 1.5rem; }
    }
</style>
@endsection

@section('content')
<div class="contact-page">
    <section class="page-hero">
        <div class="container">
            <h1>{{ __('Contact us') }}</h1>
            <p>{{ __('contact_hero_subtitle') }}</p>
        </div>
    </section>

    <div class="contact-wrap">
        @if(session('success'))
            <div class="contact-alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="contact-alert alert-danger">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="contact-alert alert-danger">
                <ul style="margin:0; padding-inline-start:1.2rem;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="contact-grid">
            <div class="contact-info-card">
                <div class="icon-wrap">✉️</div>
                <div>
                    <h3>{{ __('Email') }}</h3>
                    <a href="mailto:{{ $contactEmail = config('mail.from.address', 'support@petrotrack.sd') }}">{{ $contactEmail }}</a>
                    <p style="margin-top:0.35rem;">{{ __('contact_email_desc') }}</p>
                </div>
            </div>
            @if($contactPhone = config('contact.phone'))
            <div class="contact-info-card">
                <div class="icon-wrap">📞</div>
                <div>
                    <h3>{{ __('Phone') }}</h3>
                    <a href="tel:{{ preg_replace('/\s+/', '', $contactPhone) }}">{{ $contactPhone }}</a>
                    <p style="margin-top:0.35rem;">{{ __('contact_phone_desc') }}</p>
                </div>
            </div>
            @endif
            @if($contactAddress = config('contact.address'))
            <div class="contact-info-card">
                <div class="icon-wrap">📍</div>
                <div>
                    <h3>{{ __('Address') }}</h3>
                    <p>{{ $contactAddress }}</p>
                </div>
            </div>
            @endif
        </div>

        <section class="ticket-section">
            <h2>{{ __('Open a support ticket') }}</h2>
            <p class="subtitle">{{ __('contact_ticket_subtitle') }}</p>
            <form action="{{ route('contact.submit') }}" method="post">
                @csrf
                <div class="form-group">
                    <label for="contact-name">{{ __('Name') }} *</label>
                    <input type="text" id="contact-name" name="name" value="{{ old('name') }}" required maxlength="255" placeholder="{{ __('Your name') }}">
                </div>
                <div class="form-group">
                    <label for="contact-email">{{ __('Email') }} *</label>
                    <input type="email" id="contact-email" name="email" value="{{ old('email') }}" required placeholder="{{ __('Your email') }}">
                </div>
                <div class="form-group">
                    <label for="contact-subject">{{ __('Subject') }} *</label>
                    <input type="text" id="contact-subject" name="subject" value="{{ old('subject') }}" required maxlength="255" placeholder="{{ __('Subject of your message') }}">
                </div>
                <div class="form-group">
                    <label for="contact-message">{{ __('Message') }} *</label>
                    <textarea id="contact-message" name="message" required maxlength="5000" placeholder="{{ __('Your message') }}">{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="btn-submit">{{ __('Send message') }}</button>
            </form>
        </section>

        <h3 style="text-align:center; font-size:1.15rem; color:var(--petro-primary); margin-bottom:1rem;">{{ __('Quick links') }}</h3>
        <div class="quick-links">
            <a href="{{ route('faq') }}"><span class="emoji">❓</span> {{ __('FAQ') }}</a>
            <a href="{{ route('plans') }}"><span class="emoji">📋</span> {{ __('Plans') }}</a>
            <a href="{{ route('subscription.status') }}"><span class="emoji">📌</span> {{ __('Check request status') }}</a>
            <a href="{{ route('subscription.request') }}"><span class="emoji">✨</span> {{ __('Request subscription') }}</a>
        </div>
    </div>
</div>
@endsection
