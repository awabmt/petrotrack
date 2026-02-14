<?php

namespace App\Http\Controllers\Station;

use App\Http\Controllers\Controller;
use App\Models\SettlementRequest;
use App\Services\WalletService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettlementController extends Controller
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
        $settlements = SettlementRequest::where('station_id', $station->id)->latest()->paginate(20);
        return view('station.settlements.index', compact('settlements', 'wallet'));
    }

    public function create()
    {
        $station = auth()->user()->station;
        $wallet = app(WalletService::class)->getOrCreateWallet($station, 'station');
        return view('station.settlements.create', compact('wallet'));
    }

    public function store(Request $request): RedirectResponse
    {
        $station = auth()->user()->station;
        $wallet = app(WalletService::class)->getOrCreateWallet($station, 'station');

        $request->validate([
            'amount_sdg' => 'required|numeric|min:1|max:' . ($wallet->balance / 100),
        ], [
            'amount_sdg.max' => __('Settlement amount cannot exceed your wallet balance.'),
        ]);

        $amount = (int) round((float) $request->amount_sdg * 100);
        if ($amount > $wallet->balance) {
            return back()->withInput()->with('error', __('Insufficient wallet balance.'));
        }

        SettlementRequest::create([
            'station_id' => $station->id,
            'amount' => $amount,
            'status' => SettlementRequest::STATUS_PENDING,
        ]);

        return redirect()->route('station.settlements.index')->with('success', __('Settlement request submitted. It will be reviewed by admin.'));
    }
}
