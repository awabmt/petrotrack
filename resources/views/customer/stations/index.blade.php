@extends('layouts.customer-dashboard')

@section('title', __('Stations'))
@section('page-title', __('Stations'))
@php $dashboardHomeRoute = 'customer.dashboard'; @endphp

@section('sidebar')
    @include('customer.partials.sidebar')
@endsection

@section('page-styles')
<style>
    :root { --petrotrack-blue: #2E3489; --petrotrack-teal: #445058; }
    .stations-page { max-width: 1100px; margin: 0 auto; }
    .stations-hero {
        background: linear-gradient(135deg, var(--petrotrack-blue) 0%, var(--petrotrack-teal) 100%);
        border-radius: 24px;
        padding: 2rem;
        margin-bottom: 2rem;
        color: #fff;
        box-shadow: 0 20px 50px rgba(46, 52, 137, 0.35);
    }
    .stations-hero h1 { font-size: 1.6rem; font-weight: 800; margin: 0 0 0.5rem; }
    .stations-hero .subtitle { font-size: 0.95rem; opacity: 0.9; margin: 0; }
    .stations-filter {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
    }
    .stations-filter label { font-size: 0.9rem; font-weight: 600; color: var(--petro-text); }
    .stations-filter select {
        padding: 0.6rem 1rem;
        border-radius: 10px;
        border: 2px solid #e2e8f0;
        font-size: 0.95rem;
        min-width: 200px;
    }
    .stations-filter select:focus { outline: none; border-color: var(--petrotrack-blue); }
    .stations-filter .btn-reset {
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        background: var(--petro-light);
        color: var(--petrotrack-blue);
        border: 1px solid rgba(46, 52, 137, 0.2);
    }
    .stations-filter .btn-reset:hover { background: rgba(46, 52, 137, 0.08); }
    .stations-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.25rem;
    }
    .station-card {
        background: var(--petro-white);
        border-radius: 18px;
        padding: 1.5rem;
        box-shadow: 0 4px 24px rgba(30, 58, 95, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.06);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .station-card:hover {
        box-shadow: 0 12px 36px rgba(30, 58, 95, 0.12);
        transform: translateY(-2px);
    }
    .station-card-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: linear-gradient(135deg, rgba(46, 52, 137, 0.12) 0%, rgba(30, 58, 95, 0.06) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }
    .station-card .station-name {
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--petrotrack-blue);
        margin: 0 0 0.35rem;
    }
    .station-card .station-meta {
        font-size: 0.9rem;
        color: var(--petro-muted);
        margin: 0;
    }
    .station-card .station-address {
        font-size: 0.9rem;
        color: var(--petro-text);
        margin: 0.75rem 0 0;
        line-height: 1.5;
    }
    .station-badge {
        display: inline-block;
        padding: 0.35rem 0.85rem;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 600;
        background: rgba(46, 52, 137, 0.1);
        color: var(--petrotrack-blue);
        margin-top: 0.5rem;
    }
    .station-card .station-phone {
        font-size: 0.9rem;
        color: var(--petro-muted);
        margin-top: 0.5rem;
    }
    .station-card .station-phone a { color: var(--petrotrack-blue); text-decoration: none; }
    .station-card .station-phone a:hover { text-decoration: underline; }
    .stations-empty { text-align: center; padding: 3rem; color: var(--petro-muted); }
    .station-card.hidden { display: none !important; }
</style>
@endsection

@section('content')
<div class="stations-page">
    <header class="stations-hero">
        <h1>{{ __('Stations') }}</h1>
        <p class="subtitle">{{ __('Fuel stations available for your company vehicles.') }}</p>
    </header>

    <div class="stations-filter">
        <label for="city">{{ __('City') }}</label>
        <select name="city" id="cityFilter">
            <option value="">{{ __('All cities') }}</option>
            @foreach($cities as $key => $label)
            <option value="{{ $key }}">{{ app()->getLocale() === 'ar' ? $label : $key }}</option>
            @endforeach
        </select>
        <button type="button" id="btnReset" class="btn-reset" style="display:none;">{{ __('Reset filter') }}</button>
    </div>

    @if($stations->isEmpty())
    <div class="stations-empty">{{ __('No stations found.') }}</div>
    @else
    <div class="stations-grid" id="stationsGrid">
        @foreach($stations as $station)
        <div class="station-card" data-city="{{ $station->city ?? '' }}">
            <div class="station-card-icon">⛽</div>
            <div class="station-name">{{ $station->name }}</div>
            @if($station->name_ar)
            <p class="station-meta">{{ $station->name_ar }}</p>
            @endif
            @if($station->city)
            <span class="station-badge">{{ app()->getLocale() === 'ar' && isset($cities[$station->city]) ? $cities[$station->city] : $station->city }}</span>
            @endif
            @if($station->address)
            <p class="station-address">{{ $station->address }}</p>
            @endif
            @if($station->phone)
            <p class="station-phone">{{ __('Phone') }}: <a href="tel:{{ $station->phone }}">{{ $station->phone }}</a></p>
            @endif
        </div>
        @endforeach
    </div>
    <div id="noResults" class="stations-empty" style="display:none;">{{ __('No stations found in this city.') }}</div>
    @endif
</div>
@push('scripts')
<script>
(function() {
    var filter = document.getElementById('cityFilter');
    var grid = document.getElementById('stationsGrid');
    var btnReset = document.getElementById('btnReset');
    var noResults = document.getElementById('noResults');
    if (!filter || !grid) return;

    function applyFilter() {
        var city = filter.value.trim();
        var cards = grid.querySelectorAll('.station-card');
        var visible = 0;
        cards.forEach(function(card) {
            var cardCity = (card.getAttribute('data-city') || '').trim();
            var match = !city || cardCity === city;
            card.classList.toggle('hidden', !match);
            if (match) visible++;
        });
        if (btnReset) btnReset.style.display = city ? 'inline-block' : 'none';
        if (noResults) noResults.style.display = (visible === 0 && cards.length > 0) ? 'block' : 'none';
    }

    filter.addEventListener('change', applyFilter);

    if (btnReset) {
        btnReset.addEventListener('click', function() {
            filter.value = '';
            applyFilter();
        });
    }
})();
</script>
@endpush
@endsection
