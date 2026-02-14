{{-- القائمة الجانبية — لوحة العميل (منظمة ومبسطة) --}}
<div class="sidebar-section">
    <div class="sidebar-section-title">{{ __('Main') }}</div>
    <a href="{{ route('customer.dashboard') }}" class="{{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
        <span class="icon">📊</span>
        <span>{{ __('Dashboard') }}</span>
    </a>
</div>

<div class="sidebar-section">
    <div class="sidebar-section-title">{{ __('Vehicles') }}</div>
    <a href="{{ route('customer.vehicles.index') }}" class="{{ request()->routeIs('customer.vehicles.*') && !request()->routeIs('customer.vehicles.create') ? 'active' : '' }}">
        <span class="icon">🚗</span>
        <span>{{ __('My vehicles') }}</span>
        @if($sidebarVehicleCount > 0)
        <span class="sidebar-badge">{{ $sidebarVehicleCount }}</span>
        @endif
    </a>
    <a href="{{ route('customer.vehicles.create') }}" class="{{ request()->routeIs('customer.vehicles.create') ? 'active' : '' }}">
        <span class="icon">➕</span>
        <span>{{ __('Add vehicle') }}</span>
    </a>
</div>

<div class="sidebar-section">
    <div class="sidebar-section-title">{{ __('Wallet') }}</div>
    <a href="{{ route('customer.wallets.index') }}" class="{{ request()->routeIs('customer.wallets.*') ? 'active' : '' }}">
        <span class="icon">💰</span>
        <span>{{ __('Wallets') }}</span>
        @if($sidebarPendingDeposits > 0)
        <span class="sidebar-badge badge-warning">{{ $sidebarPendingDeposits }}</span>
        @endif
    </a>
</div>

<div class="sidebar-section">
    <div class="sidebar-section-title">{{ __('Reports') }}</div>
    <a href="{{ route('customer.reports.index') }}" class="{{ request()->routeIs('customer.reports.*') ? 'active' : '' }}">
        <span class="icon">📈</span>
        <span>{{ __('Spending reports') }}</span>
    </a>
    <a href="{{ route('customer.stations.index') }}" class="{{ request()->routeIs('customer.stations.*') ? 'active' : '' }}">
        <span class="icon">⛽</span>
        <span>{{ __('Stations') }}</span>
    </a>
</div>

<div class="sidebar-section">
    <div class="sidebar-section-title">{{ __('Account') }}</div>
    <a href="{{ route('customer.settings.index') }}" class="{{ request()->routeIs('customer.settings.*') ? 'active' : '' }}">
        <span class="icon">⚙️</span>
        <span>{{ __('Settings') }}</span>
    </a>
</div>

{{-- تفاصيل تقنية --}}
<div class="sidebar-tech">
    <div class="sidebar-tech-title">{{ __('Technical info') }}</div>
    @if($sidebarCompanyCode)
    <div class="sidebar-tech-row">
        <span class="sidebar-tech-label">{{ __('Company code') }}</span>
        <span class="sidebar-tech-value code">{{ $sidebarCompanyCode }}</span>
    </div>
    @endif
    <div class="sidebar-tech-row">
        <span class="sidebar-tech-label">{{ __('Vehicles') }}</span>
        <span class="sidebar-tech-value">{{ $sidebarVehicleCount }}</span>
    </div>
    @if($sidebarPendingDeposits > 0)
    <div class="sidebar-tech-row">
        <span class="sidebar-tech-label">{{ __('Pending deposits') }}</span>
        <span class="sidebar-tech-value warning">{{ $sidebarPendingDeposits }}</span>
    </div>
    @endif
</div>
