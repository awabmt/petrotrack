<?php

namespace App\Http\Controllers\Station;

use App\Http\Controllers\Controller;
use App\Services\WalletService;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(\App\Http\Middleware\EnsureUserIsStation::class);
    }

    public function index()
    {
        $station = auth()->user()->station;
        $wallet = app(WalletService::class)->getOrCreateWallet($station, 'station');

        $todayStart = Carbon::today();
        $monthStart = Carbon::now()->startOfMonth();

        $todayAmount = $station->fuelTransactions()
            ->where('status', 'completed')
            ->where('created_at', '>=', $todayStart)
            ->sum('amount');
        $monthAmount = $station->fuelTransactions()
            ->where('status', 'completed')
            ->where('created_at', '>=', $monthStart)
            ->sum('amount');

        $openShiftsCount = $station->shifts()->whereNull('closed_at')->count();
        $attendantsCount = $station->attendants()->where('is_active', true)->count();

        $settlementsPending = $station->settlementRequests()->where('status', 'pending')->count();
        $settlementsPendingAmount = $station->settlementRequests()->where('status', 'pending')->sum('amount');

        $attendants = $station->attendants()->with('user')->where('is_active', true)->get();
        $recentShifts = $station->shifts()->with('attendant.user')->latest()->take(8)->get();
        $recentTransactions = $station->fuelTransactions()
            ->with('vehicle')
            ->where('status', 'completed')
            ->latest()
            ->take(10)
            ->get();
        $recentSettlements = $station->settlementRequests()->latest()->take(5)->get();

        return view('station.dashboard', [
            'station' => $station,
            'wallet' => $wallet,
            'attendants' => $attendants,
            'recentShifts' => $recentShifts,
            'recentTransactions' => $recentTransactions,
            'recentSettlements' => $recentSettlements,
            'stats' => [
                'balance' => $wallet->balance,
                'todayAmount' => $todayAmount,
                'monthAmount' => $monthAmount,
                'openShiftsCount' => $openShiftsCount,
                'attendantsCount' => $attendantsCount,
                'settlementsPendingCount' => $settlementsPending,
                'settlementsPendingAmount' => $settlementsPendingAmount,
            ],
        ]);
    }
}
