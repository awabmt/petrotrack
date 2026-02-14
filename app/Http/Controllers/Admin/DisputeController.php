<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dispute;

class DisputeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($r, $next) { if (auth()->user()->organization_id || auth()->user()->station_id) abort(403); return $next($r); });
    }

    public function index()
    {
        $disputes = Dispute::with('fuelTransaction.vehicle')->latest()->paginate(20);
        return view('admin.disputes.index', compact('disputes'));
    }
}
