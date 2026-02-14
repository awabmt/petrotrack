<?php

namespace App\Providers;

use App\Models\Deposit;
use App\Models\StationRequest;
use App\Models\SettlementRequest;
use App\Models\SubscriptionRequest;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.dashboard', function ($view) {
            $adminNotifications = [];
            $adminNotificationCount = 0;
            if (auth()->check() && auth()->user()->hasRole('admin')) {
                $pendingSubs = SubscriptionRequest::where('status', 'pending')->count();
                $pendingStations = StationRequest::where('status', 'pending')->count();
                $pendingDeposits = Deposit::where('status', 'pending')->count();
                $pendingSettlements = SettlementRequest::where('status', 'pending')->count();
                if ($pendingSubs > 0) {
                    $adminNotifications[] = [
                        'url' => route('admin.subscription-requests.index', ['status' => 'pending']),
                        'text' => $pendingSubs . ' ' . __('Pending subscriptions'),
                        'count' => $pendingSubs,
                    ];
                    $adminNotificationCount += $pendingSubs;
                }
                if ($pendingStations > 0) {
                    $adminNotifications[] = [
                        'url' => route('admin.station-requests.index', ['status' => 'pending']),
                        'text' => $pendingStations . ' ' . __('Pending station requests'),
                        'count' => $pendingStations,
                    ];
                    $adminNotificationCount += $pendingStations;
                }
                if ($pendingDeposits > 0) {
                    $adminNotifications[] = [
                        'url' => route('admin.deposits.index'),
                        'text' => $pendingDeposits . ' ' . __('Pending deposits'),
                        'count' => $pendingDeposits,
                    ];
                    $adminNotificationCount += $pendingDeposits;
                }
                if ($pendingSettlements > 0) {
                    $adminNotifications[] = [
                        'url' => route('admin.settlements.index'),
                        'text' => $pendingSettlements . ' ' . __('Pending settlements'),
                        'count' => $pendingSettlements,
                    ];
                    $adminNotificationCount += $pendingSettlements;
                }
            }
            $view->with(compact('adminNotifications', 'adminNotificationCount'));
        });

        View::composer('customer.partials.sidebar', function ($view) {
            $sidebarCompanyCode = null;
            $sidebarPendingDeposits = 0;
            $sidebarVehicleCount = 0;
            if (auth()->check()) {
                $org = auth()->user()->organization;
                if ($org) {
                    $sidebarCompanyCode = $org->company_code ?? null;
                    $sidebarPendingDeposits = $org->deposits()->where('status', 'pending')->count();
                    $sidebarVehicleCount = $org->vehicles()->count();
                }
            }
            $view->with(compact('sidebarCompanyCode', 'sidebarPendingDeposits', 'sidebarVehicleCount'));
        });
    }
}
