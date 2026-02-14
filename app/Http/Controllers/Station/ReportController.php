<?php

namespace App\Http\Controllers\Station;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(\App\Http\Middleware\EnsureUserIsStation::class);
    }

    public function index(Request $request)
    {
        $station = auth()->user()->station;

        $from = $request->filled('from') ? Carbon::parse($request->from)->startOfDay() : Carbon::now()->startOfMonth();
        $to = $request->filled('to') ? Carbon::parse($request->to)->endOfDay() : Carbon::now()->endOfDay();

        $totalAmount = $station->fuelTransactions()->where('status', 'completed')->whereBetween('created_at', [$from, $to])->sum('amount');
        $transactionCount = $station->fuelTransactions()->where('status', 'completed')->whereBetween('created_at', [$from, $to])->count();

        $shiftsCount = $station->shifts()->whereBetween('opened_at', [$from, $to])->count();
        $shiftsTotalAmount = $station->shifts()->whereBetween('opened_at', [$from, $to])->sum('total_amount');

        $byAttendantRaw = $station->fuelTransactions()
            ->where('status', 'completed')
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('attendant_id, sum(amount) as total, count(*) as cnt')
            ->groupBy('attendant_id')
            ->get();

        $attendantIds = $byAttendantRaw->pluck('attendant_id')->unique()->filter()->values()->all();
        $attendantsMap = !empty($attendantIds) ? \App\Models\Attendant::with('user')->whereIn('id', $attendantIds)->get()->keyBy('id') : collect();

        $byAttendant = $byAttendantRaw->map(function ($row) use ($attendantsMap) {
            $att = $attendantsMap->get($row->attendant_id);
            return (object)[
                'attendant_id' => $row->attendant_id,
                'total' => (int) $row->total,
                'cnt' => (int) $row->cnt,
                'name' => $att && $att->user ? $att->user->name : __('Unknown'),
            ];
        });

        return view('station.reports.index', [
            'from' => $from,
            'to' => $to,
            'totalAmount' => $totalAmount,
            'transactionCount' => $transactionCount,
            'shiftsCount' => $shiftsCount,
            'shiftsTotalAmount' => $shiftsTotalAmount,
            'byAttendant' => $byAttendant,
        ]);
    }
}
