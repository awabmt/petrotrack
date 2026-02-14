<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Station;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($r, $next) { if (auth()->user()->organization_id || auth()->user()->station_id) abort(403); return $next($r); });
    }

    public function index()
    {
        $stations = Station::withCount('attendants')->latest()->paginate(20);
        return view('admin.stations.index', compact('stations'));
    }

    /** Toggle station active state (إيقاف / تفعيل). */
    public function toggleActive(Request $request, Station $station): RedirectResponse
    {
        $station->update(['is_active' => !$station->is_active]);
        $message = $station->is_active
            ? __('Station activated.')
            : __('Station deactivated.');
        return redirect()->route('admin.stations.index')->with('success', $message);
    }
}
