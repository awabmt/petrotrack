<?php

namespace App\Http\Controllers\Station;

use App\Http\Controllers\Controller;
use App\Models\Shift;

class ShiftController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(\App\Http\Middleware\EnsureUserIsStation::class);
    }

    public function index()
    {
        $shifts = auth()->user()->station->shifts()->with('attendant.user')->latest()->paginate(20);
        return view('station.shifts.index', compact('shifts'));
    }
}
