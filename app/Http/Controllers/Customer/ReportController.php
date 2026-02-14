<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnsureUserIsCustomer;
use App\Models\FuelTransaction;
use App\Models\Station;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(EnsureUserIsCustomer::class);
    }

    public function index(Request $request)
    {
        $org = auth()->user()->organization;
        $vehicleIds = $org->vehicles()->pluck('id');

        $period = $request->get('period', 'month');
        $start = match ($period) {
            'week' => Carbon::now()->startOfWeek(),
            'month' => Carbon::now()->startOfMonth(),
            'year' => Carbon::now()->startOfYear(),
            default => Carbon::now()->startOfMonth(),
        };
        $end = Carbon::now();

        $totalSpending = FuelTransaction::whereIn('vehicle_id', $vehicleIds)
            ->where('status', FuelTransaction::STATUS_COMPLETED)
            ->whereBetween('created_at', [$start, $end])
            ->sum('amount');

        $transactionCount = FuelTransaction::whereIn('vehicle_id', $vehicleIds)
            ->where('status', FuelTransaction::STATUS_COMPLETED)
            ->whereBetween('created_at', [$start, $end])
            ->count();

        $spendingByVehicle = FuelTransaction::whereIn('vehicle_id', $vehicleIds)
            ->where('status', FuelTransaction::STATUS_COMPLETED)
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('vehicle_id, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('vehicle_id')
            ->with('vehicle')
            ->get();

        $topStations = FuelTransaction::whereIn('vehicle_id', $vehicleIds)
            ->where('status', FuelTransaction::STATUS_COMPLETED)
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('station_id, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('station_id')
            ->orderByDesc('total')
            ->limit(10)
            ->with('station')
            ->get();

        return view('customer.reports.index', compact(
            'totalSpending',
            'transactionCount',
            'spendingByVehicle',
            'topStations',
            'period',
            'start',
            'end'
        ));
    }
}
