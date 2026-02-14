<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StationRequest;
use App\Models\SubscriptionRequest;
use App\Models\Deposit;
use App\Models\SettlementRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        // Access restricted by EnsureAdminAccess middleware (admin role + optional admin password)
    }

    public function index()
    {
        $pendingSubscriptions = SubscriptionRequest::where('status', 'pending')->count();
        $pendingStationRequests = StationRequest::where('status', 'pending')->count();
        $pendingDeposits = Deposit::where('status', 'pending')->count();
        $pendingSettlements = SettlementRequest::where('status', 'pending')->count();
        $pendingSettlementsAmount = SettlementRequest::where('status', 'pending')->sum('amount');
        return view('admin.dashboard', compact('pendingSubscriptions', 'pendingStationRequests', 'pendingDeposits', 'pendingSettlements', 'pendingSettlementsAmount'));
    }
}
