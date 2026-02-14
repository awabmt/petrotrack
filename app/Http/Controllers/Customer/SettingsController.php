<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnsureUserIsCustomer;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(EnsureUserIsCustomer::class);
    }

    public function index()
    {
        $user = auth()->user();
        $org = $user->organization;
        $vehicles = $org->vehicles()->orderBy('plate')->get();
        $subscription = $org->activeSubscription;
        $plan = $subscription?->plan;
        return view('customer.settings.index', compact('user', 'org', 'vehicles', 'subscription', 'plan'));
    }

    public function updateVehicleFuelingPlan(Request $request, Vehicle $vehicle): RedirectResponse
    {
        if ($vehicle->organization_id !== auth()->user()->organization_id) {
            abort(403);
        }
        $validator = \Illuminate\Support\Facades\Validator::make($request->only(['daily_limit', 'monthly_limit', 'per_transaction_limit']), [
            'daily_limit' => 'nullable|integer|min:0',
            'monthly_limit' => 'nullable|integer|min:0',
            'per_transaction_limit' => 'nullable|integer|min:0',
        ], [], [
            'daily_limit' => __('Daily limit (SDG)'),
            'monthly_limit' => __('Monthly limit (SDG)'),
            'per_transaction_limit' => __('Per transaction limit (SDG)'),
        ]);
        if ($validator->fails()) {
            return redirect()->route('customer.settings.index')
                ->withInput()
                ->withErrors($validator)
                ->with('fueling_plan_vehicle_id', $vehicle->id);
        }
        $valid = $validator->validated();
        $vehicle->update([
            'daily_limit' => $valid['daily_limit'] ?: null,
            'monthly_limit' => $valid['monthly_limit'] ?: null,
            'per_transaction_limit' => $valid['per_transaction_limit'] ?: null,
        ]);
        return redirect()->route('customer.settings.index')
            ->with('success', __('Fueling plan updated for :plate.', ['plate' => $vehicle->plate]));
    }
}
