<div class="sidebar-section">
    <div class="sidebar-section-title">{{ __('Main') }}</div>
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <span class="icon">📊</span>
        <span>{{ __('Dashboard') }}</span>
    </a>
</div>
<div class="sidebar-section">
    <div class="sidebar-section-title">{{ __('Requests & operations') }}</div>
    <a href="{{ route('admin.subscription-requests.index') }}" class="{{ request()->routeIs('admin.subscription-requests.*') ? 'active' : '' }}">
        <span class="icon">📋</span>
        <span>{{ __('Subscription requests') }}</span>
    </a>
    <a href="{{ route('admin.station-requests.index') }}" class="{{ request()->routeIs('admin.station-requests.*') ? 'active' : '' }}">
        <span class="icon">⛽</span>
        <span>{{ __('Station requests') }}</span>
    </a>
    <a href="{{ route('admin.deposits.index') }}" class="{{ request()->routeIs('admin.deposits.*') ? 'active' : '' }}">
        <span class="icon">💰</span>
        <span>{{ __('Deposits') }}</span>
    </a>
    <a href="{{ route('admin.settlements.index') }}" class="{{ request()->routeIs('admin.settlements.*') ? 'active' : '' }}">
        <span class="icon">📤</span>
        <span>{{ __('Settlements') }}</span>
    </a>
</div>
<div class="sidebar-section">
    <div class="sidebar-section-title">{{ __('Reports & statements') }}</div>
    <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.index') ? 'active' : '' }}">
        <span class="icon">📈</span>
        <span>{{ __('Reports') }}</span>
    </a>
    <a href="{{ route('admin.reports.stations') }}" class="{{ request()->routeIs('admin.reports.stations*') ? 'active' : '' }}">
        <span class="icon">⛽</span>
        <span>{{ __('Stations statement') }}</span>
    </a>
    <a href="{{ route('admin.reports.customers') }}" class="{{ request()->routeIs('admin.reports.customers*') ? 'active' : '' }}">
        <span class="icon">🏢</span>
        <span>{{ __('Customers statement') }}</span>
    </a>
</div>
<div class="sidebar-section">
    <div class="sidebar-section-title">{{ __('Configuration') }}</div>
    <a href="{{ route('admin.plans.index') }}" class="{{ request()->routeIs('admin.plans.*') ? 'active' : '' }}">
        <span class="icon">📦</span>
        <span>{{ __('Plans') }}</span>
    </a>
    <a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
        <span class="icon">🏢</span>
        <span>{{ __('Customers') }}</span>
    </a>
    <a href="{{ route('admin.stations.index') }}" class="{{ request()->routeIs('admin.stations.*') ? 'active' : '' }}">
        <span class="icon">⛽</span>
        <span>{{ __('Stations') }}</span>
    </a>
</div>
<div class="sidebar-section">
    <div class="sidebar-section-title">{{ __('Support') }}</div>
    <a href="{{ route('admin.disputes.index') }}" class="{{ request()->routeIs('admin.disputes.*') ? 'active' : '' }}">
        <span class="icon">⚖️</span>
        <span>{{ __('Disputes') }}</span>
    </a>
</div>
