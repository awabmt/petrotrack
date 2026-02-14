<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FuelTransaction;
use App\Models\Organization;
use App\Models\SettlementRequest;
use App\Models\Station;
use App\Models\WalletTransaction;
use App\Services\WalletService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($r, $next) {
            if (auth()->user()->organization_id || auth()->user()->station_id) {
                abort(403);
            }
            return $next($r);
        });
    }

    public function index(Request $request)
    {
        $from = $request->filled('from') ? Carbon::parse($request->from)->startOfDay() : Carbon::now()->startOfMonth();
        $to = $request->filled('to') ? Carbon::parse($request->to)->endOfDay() : Carbon::now()->endOfDay();

        $totalFueling = FuelTransaction::where('status', 'completed')->whereBetween('created_at', [$from, $to])->sum('amount');
        $fuelingCount = FuelTransaction::where('status', 'completed')->whereBetween('created_at', [$from, $to])->count();

        $pendingSettlementsCount = SettlementRequest::where('status', 'pending')->count();
        $pendingSettlementsAmount = SettlementRequest::where('status', 'pending')->sum('amount');
        $approvedSettlementsAmount = SettlementRequest::whereIn('status', ['approved', 'paid'])
            ->whereNotNull('approved_at')
            ->whereBetween('approved_at', [$from, $to])
            ->sum('amount');

        $stationsCount = Station::where('is_active', true)->count();
        $customersCount = Organization::where('is_active', true)->has('activeSubscription')->count();

        $byStationRaw = FuelTransaction::where('status', 'completed')
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('station_id, sum(amount) as total, count(*) as cnt')
            ->groupBy('station_id')
            ->get();
        $stationIds = $byStationRaw->pluck('station_id')->unique()->filter()->values()->all();
        $stationsMap = !empty($stationIds) ? Station::whereIn('id', $stationIds)->get()->keyBy('id') : collect();
        $byStation = $byStationRaw->map(function ($row) use ($stationsMap) {
            $st = $stationsMap->get($row->station_id);
            return (object)[
                'station_id' => $row->station_id,
                'total' => (int) $row->total,
                'cnt' => (int) $row->cnt,
                'station' => $st,
            ];
        });

        return view('admin.reports.index', compact(
            'from', 'to',
            'totalFueling', 'fuelingCount',
            'pendingSettlementsCount', 'pendingSettlementsAmount', 'approvedSettlementsAmount',
            'stationsCount', 'customersCount',
            'byStation'
        ));
    }

    public function stationsStatement(Request $request)
    {
        $walletService = app(WalletService::class);
        $stations = Station::withCount('fuelTransactions')->get();

        $stationsWithWallet = $stations->map(function (Station $station) use ($walletService) {
            $wallet = $station->wallet ?? $walletService->getOrCreateWallet($station, 'station');
            $pendingSettlements = SettlementRequest::where('station_id', $station->id)->where('status', 'pending')->sum('amount');
            return (object)[
                'station' => $station,
                'balance' => $wallet->balance,
                'pending_settlements' => $pendingSettlements,
            ];
        });

        return view('admin.reports.stations-statement', compact('stationsWithWallet'));
    }

    public function stationStatement(Request $request, Station $station)
    {
        $walletService = app(WalletService::class);
        $wallet = $station->wallet ?? $walletService->getOrCreateWallet($station, 'station');
        $transactions = $wallet->transactions()->latest()->paginate(50);
        $settlements = SettlementRequest::where('station_id', $station->id)->latest()->paginate(20);

        return view('admin.reports.station-statement', compact('station', 'wallet', 'transactions', 'settlements'));
    }

    public function customersStatement(Request $request)
    {
        $walletService = app(WalletService::class);
        $organizations = Organization::where('is_active', true)->withCount('vehicles')->get();

        $orgsWithWallet = $organizations->map(function (Organization $org) use ($walletService) {
            $wallet = $org->wallet ?? $walletService->getOrCreateWallet($org, 'main');
            return (object)[
                'organization' => $org,
                'balance' => $wallet->balance,
            ];
        });

        return view('admin.reports.customers-statement', compact('orgsWithWallet'));
    }

    public function customerStatement(Request $request, Organization $organization)
    {
        $walletService = app(WalletService::class);
        $wallet = $organization->wallet ?? $walletService->getOrCreateWallet($organization, 'main');
        $transactions = $wallet->transactions()->latest()->paginate(50);
        $deposits = $organization->deposits()->latest()->paginate(20);

        return view('admin.reports.customer-statement', compact('organization', 'wallet', 'transactions', 'deposits'));
    }
}
