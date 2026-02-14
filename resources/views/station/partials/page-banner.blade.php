@php
    $bannerTitle = $title ?? __('Dashboard');
    $bannerSubtitle = $subtitle ?? null;
@endphp
<style>
    .station-page-banner {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 2rem;
        min-height: 140px;
        background: linear-gradient(135deg, var(--petro-primary) 0%, var(--petro-primary-dark) 50%, #0f1f33 100%);
        box-shadow: 0 10px 40px rgba(30, 58, 95, 0.08);
        display: flex;
        align-items: center;
        padding: 2rem 2.5rem;
        color: #fff;
    }
    .station-page-banner::before {
        content: '';
        position: absolute;
        inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        pointer-events: none;
    }
    .station-page-banner .banner-inner { position: relative; z-index: 1; }
    .station-page-banner .banner-title {
        margin: 0;
        font-size: 1.75rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        text-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }
    .station-page-banner .banner-subtitle {
        margin: 0.35rem 0 0;
        font-size: 1rem;
        opacity: 0.92;
    }
</style>
<div class="station-page-banner">
    <div class="banner-inner">
        <h1 class="banner-title">{{ $bannerTitle }}</h1>
        @if($bannerSubtitle)
            <p class="banner-subtitle">{{ $bannerSubtitle }}</p>
        @endif
    </div>
</div>
