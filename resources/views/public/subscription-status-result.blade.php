@extends('layouts.app')

@section('title', __('Request status') . ' – ' . $request->order_number)

@section('styles')
<style>
    .result-page { min-height: 60vh; padding-bottom: 4rem; }
    .result-hero {
        background: linear-gradient(135deg, var(--petro-primary) 0%, var(--petro-primary-dark) 100%);
        color: #fff;
        padding: 2.5rem 1.5rem 3rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .result-hero::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -10%;
        width: 40%;
        height: 140%;
        background: radial-gradient(ellipse, rgba(232, 149, 46, 0.2) 0%, transparent 70%);
        pointer-events: none;
    }
    [dir="rtl"] .result-hero::before { right: auto; left: -10%; }
    .result-hero .container { position: relative; z-index: 1; }
    .result-hero h1 { font-size: 1.5rem; font-weight: 800; margin: 0 0 0.35rem; letter-spacing: -0.02em; }
    .result-hero .order-num { font-size: 1.1rem; opacity: 0.9; font-family: monospace; letter-spacing: 0.05em; }
    .result-body { max-width: 560px; margin: 0 auto; padding: 0 1.5rem; margin-top: -1.5rem; position: relative; z-index: 2; }
    .result-card {
        background: var(--petro-white);
        border-radius: 24px;
        box-shadow: 0 12px 48px rgba(30, 58, 95, 0.1), 0 4px 24px rgba(0,0,0,0.04);
        padding: 2rem 2.25rem;
        border: 1px solid rgba(30, 58, 95, 0.06);
    }
    .result-card .status-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        padding: 1.25rem 0;
        border-bottom: 1px solid rgba(30, 58, 95, 0.08);
    }
    .result-card .status-row:last-of-type { border-bottom: none; padding-bottom: 0; }
    .result-card .status-row:first-of-type { padding-top: 0; }
    .result-card .status-label { font-size: 0.9rem; font-weight: 600; color: var(--petro-muted); }
    .result-card .status-value { font-size: 1rem; font-weight: 700; color: var(--petro-primary); }
    .result-card .status-badge {
        display: inline-block;
        padding: 0.4rem 1rem;
        border-radius: 999px;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
    }
    .result-card .status-badge-pending { background: #fef3c7; color: #92400e; }
    .result-card .status-badge-approved { background: #d1fae5; color: #065f46; }
    .result-card .status-badge-rejected { background: #fee2e2; color: #991b1b; }
    .result-card .rejection-box {
        margin-top: 1.25rem;
        padding: 1.25rem;
        background: #fef2f2;
        border-radius: 14px;
        border: 1px solid #fecaca;
    }
    .result-card .rejection-box strong { font-size: 0.9rem; color: #991b1b; display: block; margin-bottom: 0.5rem; }
    .result-card .rejection-box p { margin: 0; font-size: 0.95rem; color: #991b1b; line-height: 1.5; }
    .result-actions { margin-top: 1.5rem; display: flex; flex-wrap: wrap; gap: 0.75rem; }
    .result-actions .btn { padding: 0.65rem 1.25rem; border-radius: 12px; font-weight: 600; text-decoration: none; display: inline-block; transition: transform 0.2s; }
    .result-actions .btn:hover { transform: translateY(-2px); }
    .result-actions .btn-primary { background: var(--petro-primary); color: var(--petro-white); border: none; }
    .result-actions .btn-outline { background: transparent; border: 2px solid var(--petro-primary); color: var(--petro-primary); }
    .result-actions .btn-outline:hover { background: var(--petro-primary); color: var(--petro-white); }
    .result-card .approved-extra { border-bottom: none; padding-bottom: 0; }
    .result-card .company-code { font-family: ui-monospace, monospace; font-size: 1.1rem; letter-spacing: 0.08em; }
    .result-card .company-code-box {
        margin-top: 1rem;
        padding: 1.25rem 1.5rem;
        background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
        border: 2px solid #059669;
        border-radius: 16px;
        text-align: center;
    }
    .result-card .company-code-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: #065f46;
        margin-bottom: 0.75rem;
    }
    .result-card .company-code-value {
        font-family: ui-monospace, monospace;
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--petro-primary-dark);
        letter-spacing: 0.12em;
        padding: 0.5rem 0;
        margin-bottom: 0.75rem;
        user-select: all;
    }
    .result-card .company-code-copy {
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        border: 2px solid #059669;
        background: #fff;
        color: #059669;
        transition: background 0.2s, color 0.2s;
    }
    .result-card .company-code-copy:hover { background: #059669; color: #fff; }
    .result-card .company-code-copy.copied { background: #059669; color: #fff; }
    .result-card .approved-notice {
        margin-top: 0.5rem;
        padding: 1rem 1.25rem;
        background: #ecfdf5;
        border-radius: 14px;
        border: 1px solid #a7f3d0;
    }
    .result-card .approved-notice p { margin: 0; font-size: 0.95rem; color: #065f46; line-height: 1.5; }
    .result-actions .btn-dashboard {
        background: linear-gradient(135deg, var(--petro-accent) 0%, #d9811a 100%);
        color: var(--petro-primary-dark);
        border: none;
        font-weight: 700;
    }
    .result-actions .btn-dashboard:hover { filter: brightness(1.05); color: var(--petro-primary-dark); }
    .result-card .set-password-box {
        margin-top: 1.5rem;
        padding: 1.5rem 1.5rem;
        background: #f0f9ff;
        border: 2px solid #0ea5e9;
        border-radius: 16px;
    }
    .result-card .set-password-box h4 {
        margin: 0 0 1rem;
        font-size: 1.05rem;
        color: var(--petro-primary);
    }
    .result-card .set-password-box .form-group { margin-bottom: 1rem; }
    .result-card .set-password-box label { display: block; font-size: 0.9rem; font-weight: 600; margin-bottom: 0.4rem; color: var(--petro-text); }
    .result-card .set-password-box .form-control {
        width: 100%;
        padding: 0.65rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.95rem;
    }
    .result-card .set-password-box .form-control:focus { outline: none; border-color: var(--petro-accent); }
    .result-card .set-password-box .btn-set-password {
        padding: 0.65rem 1.25rem;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.95rem;
        border: none;
        background: var(--petro-primary);
        color: var(--petro-white);
        cursor: pointer;
        transition: transform 0.2s;
    }
    .result-card .set-password-box .btn-set-password:hover { transform: translateY(-1px); }
    .result-card .set-password-box .field-hint { font-size: 0.8rem; color: var(--petro-muted); margin-top: 0.3rem; }
</style>
@endsection

@section('content')
<div class="result-page">
    <section class="result-hero">
        <div class="container">
            <h1>{{ __('Request status') }}</h1>
            <p class="order-num">{{ $request->order_number }}</p>
        </div>
    </section>

    <div class="result-body">
        <div class="result-card">
            <div class="status-row">
                <span class="status-label">{{ __('Order number') }}</span>
                <span class="status-value">{{ $request->order_number }}</span>
            </div>
            <div class="status-row">
                <span class="status-label">{{ __('Status') }}</span>
                <span class="status-badge status-badge-{{ $request->status }}">{{ __('messages.' . $request->status) }}</span>
            </div>
            @if($request->plan)
            <div class="status-row">
                <span class="status-label">{{ __('Plan') }}</span>
                <span class="status-value">{{ app()->getLocale() === 'ar' && $request->plan->name_ar ? $request->plan->name_ar : $request->plan->name }}</span>
            </div>
            @endif
            <div class="status-row">
                <span class="status-label">{{ __('Date') }}</span>
                <span class="status-value">{{ $request->created_at->format('Y-m-d H:i') }}</span>
            </div>

            @if($request->status === 'approved')
            @php $companyCode = $request->organization?->company_code ?? null; @endphp
            @if($companyCode)
            <div class="company-code-box">
                <div class="company-code-label">{{ __('Company code') }} — {{ __('Use this code to register or log in') }}</div>
                <div class="company-code-value" id="company-code-value">{{ $companyCode }}</div>
                <button type="button" class="company-code-copy" data-copy-target="company-code-value" aria-label="{{ __('Copy') }}">{{ __('Copy') }}</button>
            </div>
            <div class="approved-notice">
                <p>{{ __('Your account is active. Use the company code above to register or log in, then access your dashboard.') }}</p>
            </div>
            @else
            <div class="approved-notice">
                <p>{{ __('Your account is active. Contact support to get your company code for login.') }}</p>
            </div>
            @endif

            @if($request->organization)
            <div class="set-password-box">
                <h4>{{ __('Create your password') }}</h4>
                <p style="margin: 0 0 1rem; font-size: 0.9rem; color: var(--petro-muted);">{{ __('Set a password for your account so you can log in with your company code and email.') }}</p>
                @if($errors->any())
                <div class="alert alert-danger" style="margin-bottom: 1rem; padding: 0.75rem 1rem; border-radius: 10px; background: #fef2f2; border: 1px solid #fecaca; font-size: 0.9rem; color: #991b1b;">
                    <ul style="margin: 0; padding-inline-start: 1.2rem;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
                @endif
                <form action="{{ route('subscription.set-password') }}" method="POST">
                    @csrf
                    <input type="hidden" name="email" value="{{ $request->email }}">
                    <input type="hidden" name="order_number" value="{{ $request->order_number }}">
                    <div class="form-group">
                        <label for="password">{{ __('Password') }}</label>
                        <input id="password" type="password" name="password" class="form-control" required minlength="8" placeholder="••••••••" autocomplete="new-password">
                        <span class="field-hint">{{ __('At least 8 characters, letters and numbers.') }}</span>
                        @error('password')<span class="error-text" style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">{{ __('Confirm password') }}</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required placeholder="••••••••" autocomplete="new-password">
                        @error('password_confirmation')<span class="error-text" style="color: #dc2626; font-size: 0.85rem;">{{ $message }}</span>@enderror
                    </div>
                    <button type="submit" class="btn-set-password">{{ __('Set password') }}</button>
                </form>
            </div>
            @endif
            @endif

            @if($request->rejection_reason)
            <div class="rejection-box">
                <strong>{{ __('Rejection reason') }}</strong>
                <p>{{ $request->rejection_reason }}</p>
            </div>
            @endif

            <div class="result-actions">
                @if($request->status === 'approved' && $request->organization)
                <a href="{{ route('customer.dashboard') }}" class="btn btn-dashboard">{{ __('Go to customer dashboard') }}</a>
                @endif
                <a href="{{ route('subscription.status') }}" class="btn btn-outline">{{ __('Check another') }}</a>
                <a href="{{ url('/') }}" class="btn btn-primary">{{ __('Home') }}</a>
            </div>
        </div>
    </div>
</div>
@if($request->status === 'approved')
<script>
(function() {
    var btn = document.querySelector('.company-code-copy');
    var targetId = btn && btn.getAttribute('data-copy-target');
    if (!btn || !targetId) return;
    var el = document.getElementById(targetId);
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
@endif
@endsection
