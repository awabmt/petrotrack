<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FuelTransaction;
use App\Models\Organization;
use App\Models\Vehicle;
use App\Models\WalletTransaction;
use App\Services\WalletService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($r, $next) {
            if (auth()->user()->organization_id || auth()->user()->station_id) {
                abort(403);
            }
            return $next($r);
        });
    }

    public function index(Request $request)
    {
        $query = Organization::withCount('vehicles')
            ->with(['activeSubscription.plan'])
            ->latest();

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($qry) use ($q) {
                $qry->where('name', 'like', '%' . $q . '%')
                    ->orWhere('name_ar', 'like', '%' . $q . '%')
                    ->orWhere('company_code', 'like', '%' . $q . '%')
                    ->orWhere('email', 'like', '%' . $q . '%');
            });
        }

        $customers = $query->paginate(20)->withQueryString();
        return view('admin.customers.index', compact('customers'));
    }

    public function show(Organization $organization)
    {
        $organization->loadCount('vehicles')->load(['activeSubscription.plan', 'users']);
        $vehicles = $organization->vehicles()->with('wallet')->orderBy('plate')->get();
        $walletService = app(WalletService::class);
        $mainWallet = $walletService->getOrCreateWallet($organization, 'main');

        $walletIds = collect([$mainWallet->id]);
        foreach ($vehicles as $v) {
            if ($v->wallet) {
                $walletIds->push($v->wallet->id);
            }
        }

        $recentTransactions = WalletTransaction::whereIn('wallet_id', $walletIds)
            ->with('wallet.walletable')
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        $vehicleIds = $vehicles->pluck('id');
        $recentFuel = $vehicleIds->isEmpty()
            ? collect()
            : FuelTransaction::whereIn('vehicle_id', $vehicleIds)
                ->with('vehicle', 'station')
                ->orderByDesc('created_at')
                ->limit(30)
                ->get();

        $totalBalance = $mainWallet->balance + $vehicles->sum(fn ($v) => $v->wallet->balance ?? 0);

        $pendingDepositsCount = $organization->deposits()->where('status', 'pending')->count();
        $deposits = $organization->deposits()->orderByDesc('created_at')->limit(10)->get();

        return view('admin.customers.show', [
            'customer' => $organization,
            'mainWallet' => $mainWallet,
            'vehicles' => $vehicles,
            'recentTransactions' => $recentTransactions,
            'recentFuel' => $recentFuel,
            'totalBalance' => $totalBalance,
            'pendingDepositsCount' => $pendingDepositsCount,
            'deposits' => $deposits,
        ]);
    }

    /**
     * Reset vehicle PIN and display the new PIN (shown once).
     */
    public function resetVehiclePin(Organization $organization, Vehicle $vehicle): \Illuminate\Http\RedirectResponse
    {
        if ($vehicle->organization_id !== $organization->id) {
            abort(404);
        }

        $newPin = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        $vehicle->update([
            'pin_hash' => bcrypt($newPin),
            'pin_locked_until' => null,
            'pin_failed_attempts' => 0,
        ]);
        if (\Illuminate\Support\Facades\Schema::hasColumn('vehicles', 'pin_encrypted')) {
            \Illuminate\Support\Facades\DB::table('vehicles')
                ->where('id', $vehicle->id)
                ->update(['pin_encrypted' => encrypt($newPin)]);
        }

        return redirect()
            ->route('admin.customers.show', $organization)
            ->with('success', __('Vehicle PIN reset. New PIN (save it, shown once): :pin — Vehicle: :plate', ['pin' => $newPin, 'plate' => $vehicle->plate]));
    }
}
