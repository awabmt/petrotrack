<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnsureUserIsCustomer;
use App\Models\FuelTransaction;
use App\Models\WalletTransaction;
use App\Services\WalletService;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(EnsureUserIsCustomer::class);
    }

    public function index()
    {
        $user = auth()->user();
        $org = $user->organization;
        $walletService = app(WalletService::class);
        $mainWallet = $walletService->getOrCreateWallet($org, 'main');
        $vehicles = $org->vehicles()->with('wallet')->get();

        $walletIds = collect([$mainWallet->id]);
        foreach ($vehicles as $v) {
            if ($v->wallet) {
                $walletIds->push($v->wallet->id);
            }
        }

        $recentTransactions = WalletTransaction::whereIn('wallet_id', $walletIds)
            ->with('wallet.walletable')
            ->orderByDesc('created_at')
            ->limit(15)
            ->get();

        $totalBalance = $mainWallet->balance + $vehicles->sum(fn ($v) => $v->wallet->balance ?? 0);

        $transactionsThisMonth = WalletTransaction::whereIn('wallet_id', $walletIds)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $vehicleIds = $vehicles->pluck('id');
        $recentFuel = $vehicleIds->isNotEmpty()
            ? FuelTransaction::whereIn('vehicle_id', $vehicleIds)
                ->where('status', FuelTransaction::STATUS_COMPLETED)
                ->with('vehicle', 'station')
                ->orderByDesc('created_at')
                ->limit(10)
                ->get()
            : collect();

        $fuelAmountThisMonth = $vehicleIds->isNotEmpty()
            ? FuelTransaction::whereIn('vehicle_id', $vehicleIds)
                ->where('status', FuelTransaction::STATUS_COMPLETED)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('amount')
            : 0;

        $activeSubscription = $org->activeSubscription;
        $plan = $org->currentPlan();
        $vehicleLimit = $org->vehicleLimit();
        $vehiclesCount = $org->vehiclesCount();
        $canAddVehicle = $org->canAddVehicle();
        $pendingDepositsCount = $org->deposits()->where('status', 'pending')->count();
        $fuelCountThisMonth = $vehicleIds->isNotEmpty()
            ? FuelTransaction::whereIn('vehicle_id', $vehicleIds)
                ->where('status', FuelTransaction::STATUS_COMPLETED)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count()
            : 0;

        return view('customer.dashboard', compact(
            'mainWallet',
            'vehicles',
            'activeSubscription',
            'plan',
            'vehicleLimit',
            'vehiclesCount',
            'canAddVehicle',
            'recentTransactions',
            'totalBalance',
            'transactionsThisMonth',
            'recentFuel',
            'fuelAmountThisMonth',
            'pendingDepositsCount',
            'fuelCountThisMonth'
        ));
    }
}
