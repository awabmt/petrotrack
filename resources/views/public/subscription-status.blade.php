@extends('layouts.app')

@section('title', __('Check request status') . ' – ' . __('messages.app_name'))

@section('styles')
<style>
    .status-page { min-height: 60vh; padding-bottom: 4rem; background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%); }
    .status-hero {
        background: linear-gradient(135deg, var(--petro-primary) 0%, var(--petro-primary-dark) 100%);
        color: #fff;
        padding: 2.5rem 1.5rem 3rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .status-hero::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -10%;
        width: 40%;
        height: 140%;
        background: radial-gradient(ellipse, rgba(232, 149, 46, 0.2) 0%, transparent 70%);
        pointer-events: none;
    }
    [dir="rtl"] .status-hero::before { right: auto; left: -10%; }
    .status-hero .container { position: relative; z-index: 1; }
    .status-hero h1 { font-size: 1.85rem; font-weight: 800; margin: 0 0 0.5rem; letter-spacing: -0.02em; }
    .status-hero p { margin: 0; opacity: 0.92; font-size: 1.05rem; max-width: 560px; margin-inline: auto; }
    .status-hero .badge {
        display: inline-block;
        background: var(--petro-accent);
        color: var(--petro-primary-dark);
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.35rem 0.85rem;
        border-radius: 999px;
        margin-bottom: 1rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .status-body { max-width: 720px; margin: 0 auto; padding: 0 1.5rem; margin-top: -1.5rem; position: relative; z-index: 2; }
    .status-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.25rem;
    }
    @media (max-width: 600px) { .status-grid { grid-template-columns: 1fr; } }
    .status-card {
        background: var(--petro-white);
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(30, 58, 95, 0.08);
        padding: 1.75rem 1.5rem;
        border: 1px solid rgba(30, 58, 95, 0.06);
    }
    .status-card .card-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }
    .status-card.subscription .card-icon { background: linear-gradient(135deg, rgba(30, 58, 95, 0.12) 0%, rgba(30, 58, 95, 0.06) 100%); }
    .status-card.station .card-icon { background: linear-gradient(135deg, rgba(232, 149, 46, 0.2) 0%, rgba(232, 149, 46, 0.08) 100%); }
    .status-card .form-head { margin-bottom: 1.35rem; padding-bottom: 1.15rem; border-bottom: 2px solid #f1f5f9; }
    .status-card .form-head h3 { font-size: 1.1rem; font-weight: 800; color: var(--petro-primary); margin: 0 0 0.35rem; }
    .status-card .form-head p { font-size: 0.85rem; color: var(--petro-muted); margin: 0; }
    .status-card .form-group { margin-bottom: 1rem; }
    .status-card .form-group label { display: block; font-size: 0.9rem; font-weight: 600; color: var(--petro-text); margin-bottom: 0.4rem; }
    .status-card .form-control {
        width: 100%;
        padding: 0.8rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-family: inherit;
        font-size: 0.95rem;
    }
    .status-card .form-control:focus { outline: none; border-color: var(--petro-accent); box-shadow: 0 0 0 4px rgba(232, 149, 46, 0.12); }
    .status-card .btn-submit {
        width: 100%;
        padding: 0.9rem 1rem;
        border-radius: 12px;
        font-family: inherit;
        font-size: 0.95rem;
        font-weight: 700;
        cursor: pointer;
        border: none;
        background: linear-gradient(135deg, var(--petro-primary) 0%, var(--petro-primary-dark) 100%);
        color: var(--petro-white);
        margin-top: 0.25rem;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .status-card .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(30, 58, 95, 0.3); }
    .status-footer { text-align: center; margin-top: 1.5rem; font-size: 0.9rem; }
    .status-footer a { color: var(--petro-accent); text-decoration: none; font-weight: 600; }
    .status-footer a:hover { text-decoration: underline; }
    .status-alert { padding: 1rem 1.25rem; border-radius: 12px; margin-bottom: 1.25rem; font-size: 0.95rem; }
    .status-alert.danger { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
    .status-success-box {
        background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
        border: 2px solid #059669;
        border-radius: 20px;
        padding: 1.75rem 2rem;
        margin-bottom: 1.75rem;
        text-align: center;
    }
    .status-success-box .order-label { font-size: 0.85rem; font-weight: 700; color: #065f46; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.04em; }
    .status-success-box .order-value {
        font-family: ui-monospace, monospace;
        font-size: 1.75rem;
        font-weight: 800;
        color: var(--petro-primary-dark);
        letter-spacing: 0.1em;
        padding: 0.5rem 0;
        margin-bottom: 0.75rem;
        user-select: all;
    }
    .status-success-box .order-copy {
        padding: 0.5rem 1.25rem;
        border-radius: 12px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        border: 2px solid #059669;
        background: #fff;
        color: #059669;
        transition: background 0.2s, color 0.2s;
        margin-bottom: 1rem;
    }
    .status-success-box .order-copy:hover { background: #059669; color: #fff; }
    .status-success-box .order-copy.copied { background: #059669; color: #fff; }
    .status-success-box .order-warning {
        font-size: 0.95rem;
        font-weight: 600;
        color: #065f46;
        margin: 0.75rem 0 0.35rem;
    }
    .status-success-box .order-note { font-size: 0.9rem; color: #047857; margin: 0; line-height: 1.5; }
</style>
@endsection

@section('content')
<div class="status-page">
    <section class="status-hero">
        <div class="container">
            <span class="badge">{{ __('Request status') }}</span>
            <h1>{{ __('Check request status') }}</h1>
            <p>{{ __('Check status intro') }}</p>
        </div>
    </section>

    <div class="status-body">
        @if(session('error'))
            <div class="status-alert danger">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="status-alert danger">
                <ul style="margin:0; padding-inline-start:1.2rem;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        @if(session('success') && session('success_order_number'))
            <div class="status-success-box">
                <div class="order-label">{{ __('Your order number') }}</div>
                <div class="order-value" id="success-order-number">{{ session('success_order_number') }}</div>
                <button type="button" class="order-copy" data-copy-target="success-order-number">{{ __('Copy') }}</button>
                <p class="order-warning">{{ __('Order number important for inquiry') }}</p>
                <p class="order-note">{{ __('Keep this number to check your request status below using your email and this order number.') }}</p>
            </div>
        @endif

        <div class="status-grid">
            {{-- استعلام طلب اشتراك عميل --}}
            <div class="status-card subscription">
                <div class="card-icon">🏢</div>
                <div class="form-head">
                    <h3>{{ __('Check subscription request') }}</h3>
                    <p>{{ __('Order number format: PT-YYYY-XXXXXX') }}</p>
                </div>
                <form action="{{ route('subscription.status.check') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="sub_email">{{ __('Email') }} *</label>
                        <input id="sub_email" type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="name@example.com">
                    </div>
                    <div class="form-group">
                        <label for="sub_order_number">{{ __('Order number') }} *</label>
                        <input id="sub_order_number" type="text" name="order_number" class="form-control" value="{{ old('order_number') }}" required placeholder="PT-2025-000001">
                    </div>
                    <button type="submit" class="btn-submit">{{ __('Check status') }}</button>
                </form>
            </div>

            {{-- استعلام طلب تسجيل محطة --}}
            <div class="status-card station">
                <div class="card-icon">⛽</div>
                <div class="form-head">
                    <h3>{{ __('Check station request') }}</h3>
                    <p>{{ __('Station order number format: ST-YYYY-XXXXXX') }}</p>
                </div>
                <form action="{{ route('subscription.station-status.check') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="st_email">{{ __('Email') }} *</label>
                        <input id="st_email" type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="station@example.com">
                    </div>
                    <div class="form-group">
                        <label for="st_order_number">{{ __('Order number') }} *</label>
                        <input id="st_order_number" type="text" name="order_number" class="form-control" value="{{ old('order_number') }}" required placeholder="ST-2025-000001">
                    </div>
                    <button type="submit" class="btn-submit">{{ __('Check status') }}</button>
                </form>
            </div>
        </div>

        <p class="status-footer">
            <a href="{{ route('subscription.request') }}">{{ __('Request subscription') }}</a>
            <span style="margin: 0 0.5rem; color: #cbd5e1;">·</span>
            <a href="{{ url('/') }}">{{ __('Home') }}</a>
        </p>
    </div>
</div>
@if(session('success_order_number'))
@push('scripts')
<script>
(function() {
    var btn = document.querySelector('.order-copy[data-copy-target="success-order-number"]');
    if (!btn) return;
    var el = document.getElementById('success-order-number');
    if (!el) return;
    btn.addEventListener('click', function() {
        var text = el.textContent.trim();
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(function() {
                btn.classList.add('copied');
                btn.textContent = '{{ __("Copied!") }}';
                setTimeout(function() { btn.classList.remove('copied'); btn.textContent = '{{ __("Copy") }}'; }, 2000);
            });
        } else {
            var ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            try {
                document.execCommand('copy');
                btn.classList.add('copied');
                btn.textContent = '{{ __("Copied!") }}';
                setTimeout(function() { btn.classList.remove('copied'); btn.textContent = '{{ __("Copy") }}'; }, 2000);
            } catch (e) {}
            document.body.removeChild(ta);
        }
    });
})();
</script>
@endpush
@endif
@endsection
