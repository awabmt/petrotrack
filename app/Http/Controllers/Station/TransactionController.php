<?php

namespace App\Http\Controllers\Station;

use App\Http\Controllers\Controller;
use App\Models\FuelTransaction;

class TransactionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(\App\Http\Middleware\EnsureUserIsStation::class);
    }

    public function index()
    {
        $transactions = FuelTransaction::where('station_id', auth()->user()->station_id)->with('vehicle')->latest()->paginate(30);
        return view('station.transactions.index', compact('transactions'));
    }
}
