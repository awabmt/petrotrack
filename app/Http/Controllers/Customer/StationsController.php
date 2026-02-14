<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnsureUserIsCustomer;
use App\Models\Station;
use Illuminate\Http\Request;

class StationsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(EnsureUserIsCustomer::class);
    }

    public function index(Request $request)
    {
        $stations = Station::where('is_active', true)->orderBy('name')->get();
        $cities = config('sudan_cities.cities', []);

        return view('customer.stations.index', compact('stations', 'cities'));
    }
}
