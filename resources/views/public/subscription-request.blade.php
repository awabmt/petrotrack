@extends('layouts.app')

@section('title', __('Request subscription') . ' – ' . __('messages.app_name'))

@section('styles')
<style>
    .sub-page {
        min-height: 60vh;
        padding-bottom: 4rem;
        background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 50%, #eef2f7 100%);
    }
    .sub-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #1e40af 100%);
        color: #fff;
        padding: 3rem 1.5rem 3.5rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .sub-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -15%;
        width: 50%;
        height: 160%;
        background: radial-gradient(ellipse, rgba(232, 149, 46, 0.18) 0%, transparent 60%);
        pointer-events: none;
    }
    [dir="rtl"] .sub-hero::before { right: auto; left: -15%; }
    .sub-hero .container { position: relative; z-index: 1; max-width: 640px; margin: 0 auto; }
    .sub-hero .badge {
        display: inline-block;
        background: rgba(255,255,255,0.15);
        color: #fff;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 0.4rem 1rem;
        border-radius: 999px;
        margin-bottom: 1rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        border: 1px solid rgba(255,255,255,0.2);
    }
    .sub-hero h1 {
        font-size: 1.9rem;
        font-weight: 800;
        margin: 0 0 0.75rem;
        letter-spacing: -0.02em;
        line-height: 1.25;
    }
    .sub-hero .hero-desc {
        margin: 0;
        opacity: 0.92;
        font-size: 1rem;
        line-height: 1.6;
    }

    .sub-body { max-width: 1100px; margin: 0 auto; padding: 0 1.5rem; position: relative; z-index: 2; margin-top: -0.5rem; }

    /* —— اختيار النوع: بطاقتان كبيرتان —— */
    .sub-choice {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.25rem;
        margin-bottom: 2.5rem;
    }
    @media (max-width: 700px) { .sub-choice { grid-template-columns: 1fr; } }
    .sub-choice-card {
        display: block;
        background: var(--petro-white);
        border-radius: 20px;
        padding: 1.75rem 1.5rem;
        text-decoration: none;
        color: inherit;
        border: 2px solid #e2e8f0;
        transition: border-color 0.25s, box-shadow 0.25s, transform 0.2s;
        cursor: pointer;
        text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
    }
    .sub-choice-card:hover {
        border-color: var(--petro-accent);
        box-shadow: 0 12px 40px rgba(30, 58, 95, 0.12);
        transform: translateY(-2px);
    }
    .sub-choice-card.active {
        border-color: var(--petro-primary);
        box-shadow: 0 12px 40px rgba(30, 58, 95, 0.15);
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    }
    .sub-choice-card .choice-icon {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        margin-bottom: 1rem;
    }
    .sub-choice-card[data-tab="tab-customer"] .choice-icon { background: linear-gradient(135deg, rgba(30, 58, 95, 0.12) 0%, rgba(30, 58, 95, 0.06) 100%); }
    .sub-choice-card[data-tab="tab-station"] .choice-icon { background: linear-gradient(135deg, rgba(232, 149, 46, 0.2) 0%, rgba(232, 149, 46, 0.08) 100%); }
    .sub-choice-card .choice-title {
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--petro-primary);
        margin: 0 0 0.4rem;
    }
    .sub-choice-card .choice-desc {
        font-size: 0.9rem;
        color: var(--petro-muted);
        margin: 0;
        line-height: 1.5;
    }

    .sub-alert {
        padding: 1rem 1.25rem;
        border-radius: 14px;
        margin-bottom: 1.5rem;
        font-size: 0.95rem;
        font-weight: 500;
    }
    .sub-alert.success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }

    .sub-panel { display: none; }
    .sub-panel.active { display: block; animation: subFadeIn 0.35s ease; }
    @keyframes subFadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }

    .sub-layout {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 2rem;
        align-items: start;
    }
    @media (max-width: 960px) { .sub-layout { grid-template-columns: 1fr; } }

    .sub-side {
        background: var(--petro-white);
        border-radius: 20px;
        padding: 1.75rem 1.5rem;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
        position: sticky;
        top: 5.5rem;
    }
    @media (max-width: 960px) { .sub-side { position: static; } }
    .sub-side h2 {
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--petro-primary);
        margin: 0 0 1rem;
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }
    .sub-side h2 .icon-wrap {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, rgba(232, 149, 46, 0.2) 0%, rgba(232, 149, 46, 0.08) 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }
    .sub-side .intro { color: var(--petro-muted); font-size: 0.9rem; line-height: 1.6; margin-bottom: 1.25rem; }
    .sub-steps { list-style: none; margin: 0; padding: 0; }
    .sub-steps li {
        display: flex;
        align-items: flex-start;
        gap: 0.85rem;
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .sub-steps li:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
    .sub-steps .num {
        flex-shrink: 0;
        width: 32px;
        height: 32px;
        background: var(--petro-primary);
        color: #fff;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.85rem;
    }
    .sub-steps .text { font-size: 0.9rem; color: var(--petro-text); line-height: 1.5; }
    .sub-side .note {
        margin-top: 1.25rem;
        padding: 1rem 1.15rem;
        background: #f8fafc;
        border-radius: 12px;
        font-size: 0.85rem;
        color: var(--petro-muted);
        line-height: 1.55;
        border: 1px solid #e2e8f0;
    }

    .sub-form-card {
        background: var(--petro-white);
        border-radius: 20px;
        padding: 2rem 2rem;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
    }
    .sub-form-card .form-head {
        margin-bottom: 1.75rem;
        padding-bottom: 1.35rem;
        border-bottom: 2px solid #f1f5f9;
    }
    .sub-form-card .form-head h3 {
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--petro-primary);
        margin: 0 0 0.35rem;
    }
    .sub-form-card .form-head p { font-size: 0.9rem; color: var(--petro-muted); margin: 0; }
    .sub-form-card .form-section {
        margin-bottom: 1.75rem;
    }
    .sub-form-card .form-section:last-of-type { margin-bottom: 1.25rem; }
    .sub-form-card .form-section-title {
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--petro-primary);
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .sub-form-card .form-section-title::before {
        content: '';
        width: 4px;
        height: 1em;
        border-radius: 2px;
        background: var(--petro-accent);
    }
    .sub-form-card .form-group { margin-bottom: 1rem; }
    .sub-form-card .form-group:last-child { margin-bottom: 0; }
    .sub-form-card .form-group label {
        display: block;
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--petro-text);
        margin-bottom: 0.4rem;
    }
    .sub-form-card .form-control {
        width: 100%;
        padding: 0.8rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-family: inherit;
        font-size: 0.95rem;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .sub-form-card .form-control:focus {
        outline: none;
        border-color: var(--petro-accent);
        box-shadow: 0 0 0 4px rgba(232, 149, 46, 0.12);
    }
    .sub-form-card textarea.form-control { min-height: 82px; resize: vertical; }
    .sub-form-card .file-wrap input[type="file"] {
        width: 100%;
        padding: 0.85rem 1rem;
        border: 2px dashed #cbd5e1;
        border-radius: 14px;
        background: #f8fafc;
        font-family: inherit;
        font-size: 0.9rem;
        color: var(--petro-muted);
        cursor: pointer;
        transition: border-color 0.2s, background 0.2s;
    }
    .sub-form-card .file-wrap input[type="file"]:hover {
        border-color: var(--petro-accent);
        background: rgba(232, 149, 46, 0.05);
    }
    .sub-form-card .file-hint { font-size: 0.8rem; color: var(--petro-muted); margin-top: 0.35rem; }
    .sub-form-card .btn-submit {
        width: 100%;
        padding: 1rem 1.25rem;
        border-radius: 14px;
        font-family: inherit;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        border: none;
        background: linear-gradient(135deg, var(--petro-primary) 0%, #152942 100%);
        color: var(--petro-white);
        margin-top: 0.5rem;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .sub-form-card .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(30, 58, 95, 0.35);
    }
    .sub-form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    @media (max-width: 500px) { .sub-form-row { grid-template-columns: 1fr; } }

    .sub-terms-box {
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        padding: 1.1rem 1.25rem;
        margin: 1rem 0;
    }
    .sub-terms-box label {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        cursor: pointer;
        font-size: 0.95rem;
        font-weight: 500;
        color: var(--petro-text);
    }
    .sub-terms-box input[type="checkbox"] {
        width: 1.25rem;
        height: 1.25rem;
        margin-top: 0.2rem;
        flex-shrink: 0;
        accent-color: var(--petro-accent);
    }
    .sub-terms-box a { color: var(--petro-accent); font-weight: 700; text-decoration: none; }
    .sub-terms-box a:hover { text-decoration: underline; }
    .sub-alert { padding: 1rem 1.25rem; border-radius: 14px; margin-bottom: 1.5rem; font-size: 0.95rem; }
    .sub-alert.success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .sub-success-order-box {
        background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
        border: 2px solid #059669;
        border-radius: 20px;
        padding: 1.75rem 2rem;
        margin-bottom: 1.75rem;
        text-align: center;
    }
    .sub-success-order-box .order-label { font-size: 0.85rem; font-weight: 700; color: #065f46; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.04em; }
    .sub-success-order-box .order-value {
        font-family: ui-monospace, monospace;
        font-size: 1.75rem;
        font-weight: 800;
        color: var(--petro-primary-dark);
        letter-spacing: 0.1em;
        padding: 0.5rem 0;
        margin-bottom: 0.75rem;
        user-select: all;
    }
    .sub-success-order-box .order-copy {
        padding: 0.5rem 1.25rem;
        border-radius: 12px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        border: 2px solid #059669;
        background: #fff;
        color: #059669;
        margin-bottom: 1rem;
        transition: background 0.2s, color 0.2s;
    }
    .sub-success-order-box .order-copy:hover { background: #059669; color: #fff; }
    .sub-success-order-box .order-copy.copied { background: #059669; color: #fff; }
    .sub-success-order-box .order-warning { font-size: 0.95rem; font-weight: 600; color: #065f46; margin: 0.75rem 0 0.35rem; }
    .sub-success-order-box .order-note { font-size: 0.9rem; color: #047857; margin: 0 0 1rem; line-height: 1.5; }
    .sub-success-order-box .order-link { display: inline-block; margin-top: 0.5rem; padding: 0.6rem 1.25rem; border-radius: 12px; font-weight: 700; background: #059669; color: #fff; text-decoration: none; transition: transform 0.2s; }
    .sub-success-order-box .order-link:hover { color: #fff; transform: translateY(-2px); }
    .sub-inquiry-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        align-items: center;
        justify-content: center;
        padding: 1.25rem 1.5rem;
        background: #f0a94a;
        border-radius: 16px;
        margin-bottom: 1.75rem;
        box-shadow: 0 4px 20px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(232, 149, 46, 0.35);
    }
    .sub-inquiry-bar .inquiry-label { font-size: 0.9rem; font-weight: 700; color: var(--petro-primary); margin: 0; }
    .sub-inquiry-bar a.inquiry-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.25rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        background: #f1f5f9;
        color: var(--petro-primary);
        transition: background 0.2s, color 0.2s;
    }
    .sub-inquiry-bar a.inquiry-link:hover { background: var(--petro-primary); color: #fff; }
</style>
@endsection

@section('content')
<div class="sub-page">
    <section class="sub-hero">
        <div class="container">
            <span class="badge">{{ __('Subscribe or register station') }}</span>
            <h1>{{ __('Subscribe or register station') }}</h1>
            <p class="hero-desc">{{ __('Subscription page intro with station') }}</p>
        </div>
    </section>

    <div class="sub-body">
        @if(session('success_station') && session('success_station_order_number'))
            <div class="sub-success-order-box">
                <div class="order-label">{{ __('Your order number') }}</div>
                <div class="order-value" id="station-success-order-number">{{ session('success_station_order_number') }}</div>
                <button type="button" class="order-copy" data-copy-target="station-success-order-number">{{ __('Copy') }}</button>
                <p class="order-warning">{{ __('Order number important for inquiry') }}</p>
                <p class="order-note">{{ __('Keep this number to check your station request status.') }}</p>
                <a href="{{ route('subscription.status') }}" class="order-link">{{ __('Check station request') }}</a>
            </div>
        @elseif(session('success_station'))
            <div class="sub-alert success">{{ session('success_station') }}</div>
        @endif

        {{-- روابط الاستعلام --}}
        <div class="sub-inquiry-bar">
            <span class="inquiry-label">{{ __('Check request status') }}:</span>
            <a href="{{ route('subscription.status') }}" class="inquiry-link">🏢 {{ __('Check subscription request') }}</a>
            <a href="{{ route('subscription.status') }}" class="inquiry-link">⛽ {{ __('Check station request') }}</a>
        </div>

        @php $forceStationTab = request('tab') === 'station'; $activeCustomer = !$forceStationTab && !old('station_name') && !$errors->has('station_name') && !$errors->has('terms_accepted'); @endphp
        {{-- اختيار واضح: عميل أو محطة --}}
        <div class="sub-choice" role="tablist">
            <div class="sub-choice-card {{ $activeCustomer ? 'active' : '' }}" data-tab="tab-customer" role="tab" tabindex="0">
                <div class="choice-icon">🏢</div>
                <div class="choice-title">{{ __('Request subscription') }}</div>
                <div class="choice-desc">{{ __('Customer subscription card desc') }}</div>
            </div>
            <div class="sub-choice-card {{ $activeCustomer ? '' : 'active' }}" data-tab="tab-station" role="tab" tabindex="0">
                <div class="choice-icon">⛽</div>
                <div class="choice-title">{{ __('Register as station') }}</div>
                <div class="choice-desc">{{ __('Station registration card desc') }}</div>
            </div>
        </div>

        {{-- Panel: طلب اشتراك عميل --}}
        <div class="sub-panel {{ $activeCustomer ? 'active' : '' }}" id="panel-tab-customer">
            <div class="sub-layout">
                <aside class="sub-side">
                    <h2><span class="icon-wrap">📋</span> {{ __('How it works') }}</h2>
                    <p class="intro">{{ __('How it works subtitle') }}</p>
                    <ul class="sub-steps">
                        <li><span class="num">1</span><span class="text">{{ __('Subscription step 1') }}</span></li>
                        <li><span class="num">2</span><span class="text">{{ __('Subscription step 2') }}</span></li>
                        <li><span class="num">3</span><span class="text">{{ __('Subscription step 3') }}</span></li>
                        <li><span class="num">4</span><span class="text">{{ __('Subscription step 4') }}</span></li>
                    </ul>
                    <p class="note">{{ __('Subscription side note') }}</p>
                </aside>
                <div class="sub-form-card">
                    <div class="form-head">
                        <h3>{{ __('Fill and submit') }}</h3>
                        <p>{{ __('Complete the form below and attach your payment proof.') }}</p>
                    </div>
                    <form action="{{ route('subscription.submit') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-section">
                            <div class="form-section-title">{{ __('Plan & type') }}</div>
                            <div class="form-group">
                                <label>{{ __('Plan') }} *</label>
                                <select name="subscription_plan_id" class="form-control" required>
                                    @foreach($plans as $p)
                                        <option value="{{ $p->id }}" {{ $selectedPlan && $selectedPlan->id == $p->id ? 'selected' : '' }}>{{ $p->name }} – {{ number_format($p->price_sdg/100) }} SDG</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>{{ __('Type') }} *</label>
                                <select name="requester_type" class="form-control" required>
                                    <option value="individual">{{ __('Individual') }}</option>
                                    <option value="company">{{ __('Company') }}</option>
                                    <option value="government">{{ __('Government') }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-section">
                            <div class="form-section-title">{{ __('Your details') }}</div>
                            <div class="form-group">
                                <label>{{ __('Name') }} *</label>
                                <input type="text" name="requester_name" class="form-control" value="{{ old('requester_name') }}" required placeholder="{{ __('Your name') }}">
                            </div>
                            <div class="form-group">
                                <label>{{ __('Name (Arabic)') }}</label>
                                <input type="text" name="requester_name_ar" class="form-control" value="{{ old('requester_name_ar') }}" placeholder="{{ __('Name (Arabic)') }}">
                            </div>
                            <div class="form-row sub-form-row">
                                <div class="form-group">
                                    <label>{{ __('Email') }} *</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="name@example.com">
                                </div>
                                <div class="form-group">
                                    <label>{{ __('Phone') }}</label>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+249...">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>{{ __('Company name') }}</label>
                                <input type="text" name="company_name" class="form-control" value="{{ old('company_name') }}" placeholder="{{ __('Company name') }}">
                            </div>
                        </div>
                        <div class="form-section">
                            <div class="form-section-title">{{ __('Payment info') }}</div>
                            <div class="form-group">
                                <label>{{ __('Amount paid (SDG)') }}</label>
                                <input type="number" name="amount_paid_sdg" class="form-control" value="{{ old('amount_paid_sdg') }}" min="0" step="1" placeholder="0">
                            </div>
                            <div class="form-group">
                                <label>{{ __('Bank reference') }}</label>
                                <input type="text" name="bank_reference" class="form-control" value="{{ old('bank_reference') }}" placeholder="{{ __('Bank reference') }}">
                            </div>
                            <div class="form-group">
                                <label>{{ __('Transfer notes') }}</label>
                                <textarea name="transfer_notes" class="form-control" rows="2" placeholder="{{ __('Transfer notes') }}">{{ old('transfer_notes') }}</textarea>
                            </div>
                        </div>
                        <div class="form-section">
                            <div class="form-section-title">{{ __('Payment proof') }}</div>
                            <div class="form-group">
                                <label>{{ __('Payment proof (PDF/image)') }}</label>
                                <div class="file-wrap">
                                    <input type="file" name="proof" accept=".pdf,.jpg,.jpeg,.png">
                                </div>
                                <p class="file-hint">{{ __('Max 5MB') }} – PDF, JPG, PNG</p>
                            </div>
                        </div>
                        <button type="submit" class="btn-submit">{{ __('Submit request') }}</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Panel: تسجيل محطة --}}
        <div class="sub-panel {{ $activeCustomer ? '' : 'active' }}" id="panel-tab-station">
            <div class="sub-layout">
                <aside class="sub-side">
                    <h2><span class="icon-wrap">⛽</span> {{ __('Register as station') }}</h2>
                    <p class="intro">{{ __('Station registration intro') }}</p>
                    <ul class="sub-steps">
                        <li><span class="num">1</span><span class="text">{{ __('Station registration step 1') }}</span></li>
                        <li><span class="num">2</span><span class="text">{{ __('Station registration step 2') }}</span></li>
                        <li><span class="num">3</span><span class="text">{{ __('Station registration step 3') }}</span></li>
                    </ul>
                    <p class="note">{{ __('Station registration note') }}</p>
                </aside>
                <div class="sub-form-card">
                    <div class="form-head">
                        <h3>{{ __('Station request form title') }}</h3>
                        <p>{{ __('Station request form subtitle') }}</p>
                    </div>
                    <form action="{{ route('subscription.station-request') }}" method="POST">
                        @csrf
                        <div class="form-section">
                            <div class="form-section-title">{{ __('Station details') }}</div>
                            <div class="form-group">
                                <label>{{ __('Station name') }} *</label>
                                <input type="text" name="station_name" class="form-control" value="{{ old('station_name') }}" required placeholder="{{ __('Station name') }}">
                            </div>
                            <div class="form-group">
                                <label>{{ __('Station name (Arabic)') }}</label>
                                <input type="text" name="station_name_ar" class="form-control" value="{{ old('station_name_ar') }}" placeholder="{{ __('Station name (Arabic)') }}">
                            </div>
                            <div class="form-group">
                                <label>{{ __('Address') }}</label>
                                <input type="text" name="address" class="form-control" value="{{ old('address') }}" placeholder="{{ __('Address') }}">
                            </div>
                            <div class="form-group">
                                <label>{{ __('City') }}</label>
                                <select name="city" class="form-control">
                                    <option value="">{{ __('Select city') }}</option>
                                    @foreach(config('sudan_cities.cities', []) as $key => $label)
                                    <option value="{{ $key }}" {{ old('city') === $key ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? $label : $key }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-section">
                            <div class="form-section-title">{{ __('Contact person') }}</div>
                            <div class="form-group">
                                <label>{{ __('Name') }} *</label>
                                <input type="text" name="contact_name" class="form-control" value="{{ old('contact_name') }}" required placeholder="{{ __('Your name') }}">
                            </div>
                            <div class="form-group">
                                <label>{{ __('Name (Arabic)') }}</label>
                                <input type="text" name="contact_name_ar" class="form-control" value="{{ old('contact_name_ar') }}" placeholder="{{ __('Name (Arabic)') }}">
                            </div>
                            <div class="form-row sub-form-row">
                                <div class="form-group">
                                    <label>{{ __('Email') }} *</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="name@example.com">
                                </div>
                                <div class="form-group">
                                    <label>{{ __('Phone') }}</label>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+249...">
                                </div>
                            </div>
                        </div>
                        <div class="form-section">
                            <div class="form-section-title">{{ __('Terms and conditions') }}</div>
                            <div class="sub-terms-box">
                                <label>
                                    <input type="checkbox" name="terms_accepted" value="1" {{ old('terms_accepted') ? 'checked' : '' }} required>
                                    <span>{{ __('I have read and accept the') }} <a href="{{ route('terms') }}" target="_blank" rel="noopener">{{ __('Terms of Service') }}</a> {{ __('and') }} <a href="{{ route('privacy') }}" target="_blank" rel="noopener">{{ __('Privacy Policy') }}</a>.</span>
                                </label>
                            </div>
                        </div>
                        <button type="submit" class="btn-submit">{{ __('Submit station request') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
(function() {
    var cards = document.querySelectorAll('.sub-choice-card[data-tab]');
    var panels = document.querySelectorAll('.sub-panel');
    function switchTab(activeTabId) {
        cards.forEach(function(c) { c.classList.toggle('active', c.getAttribute('data-tab') === activeTabId); });
        panels.forEach(function(p) { p.classList.toggle('active', p.id === 'panel-' + activeTabId); });
    }
    cards.forEach(function(card) {
        card.addEventListener('click', function() { switchTab(this.getAttribute('data-tab')); });
        card.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); switchTab(this.getAttribute('data-tab')); }
        });
    });
    var copyBtn = document.querySelector('.order-copy[data-copy-target="station-success-order-number"]');
    if (copyBtn) {
        var el = document.getElementById('station-success-order-number');
        if (el) copyBtn.addEventListener('click', function() {
            var text = el.textContent.trim();
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(function() {
                    copyBtn.classList.add('copied');
                    copyBtn.textContent = '{{ __("Copied!") }}';
                    setTimeout(function() { copyBtn.classList.remove('copied'); copyBtn.textContent = '{{ __("Copy") }}'; }, 2000);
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
                    copyBtn.classList.add('copied');
                    copyBtn.textContent = '{{ __("Copied!") }}';
                    setTimeout(function() { copyBtn.classList.remove('copied'); copyBtn.textContent = '{{ __("Copy") }}'; }, 2000);
                } catch (e) {}
                document.body.removeChild(ta);
            }
        });
    }
})();
</script>
@endpush
@endsection
