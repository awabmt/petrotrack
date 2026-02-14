<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\FuelTransaction;
use App\Models\Vehicle;
use App\Models\WalletTransaction;
use App\Services\QrLabelService;
use App\Services\WalletService;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(\App\Http\Middleware\EnsureUserIsCustomer::class);
    }

    public function index()
    {
        $org = auth()->user()->organization;
        $vehicles = $org->vehicles()->with('wallet')->paginate(20);
        $plan = $org->currentPlan();
        $vehicleLimit = $org->vehicleLimit();
        $vehiclesCount = $org->vehiclesCount();
        $canAddVehicle = $org->canAddVehicle();
        return view('customer.vehicles.index', compact('vehicles', 'plan', 'vehicleLimit', 'vehiclesCount', 'canAddVehicle'));
    }

    public function create()
    {
        $org = auth()->user()->organization;
        if (!$org->canAddVehicle()) {
            return redirect()->route('customer.vehicles.index')
                ->with('error', __('Vehicle limit reached. Upgrade your plan to add more vehicles.'));
        }
        return view('customer.vehicles.create');
    }

    public function store(Request $request)
    {
        $org = auth()->user()->organization;
        if (!$org->canAddVehicle()) {
            $limit = $org->vehicleLimit();
            $msg = $limit === 0
                ? __('No active subscription or plan does not allow more vehicles.')
                : __('Vehicle limit reached for your plan (:current/:max).', ['current' => $org->vehiclesCount(), 'max' => $limit]);
            return back()->withInput()->withErrors(['plate' => $msg]);
        }

        $valid = $request->validate([
            'plate' => 'required|string|max:32',
            'type' => 'nullable|string|max:64',
            'brand' => 'nullable|string|max:64',
            'model' => 'nullable|string|max:64',
            'fuel_type' => 'nullable|in:diesel,petrol',
            'daily_limit' => 'nullable|integer|min:0',
            'monthly_limit' => 'nullable|integer|min:0',
            'per_transaction_limit' => 'nullable|integer|min:0',
        ]);
        $pin = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        $valid['organization_id'] = $org->id;
        $valid['qr_token'] = Vehicle::generateUniqueQrToken();
        $valid['pin_hash'] = bcrypt($pin);
        if (\Schema::hasColumn((new Vehicle)->getTable(), 'pin_encrypted')) {
            $valid['pin_encrypted'] = encrypt($pin);
        }
        $valid['status'] = Vehicle::STATUS_ACTIVE;

        $vehicle = Vehicle::create($valid);
        app(WalletService::class)->getOrCreateWallet($vehicle, 'vehicle');

        return redirect()->route('customer.vehicles.show', $vehicle)->with('success', __('Vehicle created. PIN (save it, shown once): ') . $pin);
    }

    public function show(Vehicle $vehicle)
    {
        $this->authorizeVehicle($vehicle);
        $vehicle->load('wallet', 'organization');
        $qrLabel = app(QrLabelService::class);
        $qrSvg = $qrLabel->qrSvg($qrLabel->qrContentForVehicle($vehicle));
        $pinDisplay = null;
        if (\Schema::hasColumn($vehicle->getTable(), 'pin_encrypted') && $vehicle->pin_encrypted) {
            try {
                $pinDisplay = decrypt($vehicle->pin_encrypted);
            } catch (\Throwable $e) {
                // ignore
            }
        }
        return view('customer.vehicles.show', compact('vehicle', 'qrSvg', 'pinDisplay'));
    }

    public function card(Vehicle $vehicle)
    {
        $this->authorizeVehicle($vehicle);
        $vehicle->load('organization');
        $qrSvg = app(QrLabelService::class)->qrSvg(app(QrLabelService::class)->qrContentForVehicle($vehicle));
        return view('customer.vehicles.card', compact('vehicle', 'qrSvg'));
    }

    public function edit(Vehicle $vehicle)
    {
        $this->authorizeVehicle($vehicle);
        return view('customer.vehicles.edit', compact('vehicle'));
    }

    /** Reset vehicle PIN and show new one (once). */
    public function resetPin(Vehicle $vehicle)
    {
        $this->authorizeVehicle($vehicle);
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
            ->route('customer.vehicles.show', $vehicle)
            ->with('success', __('Vehicle PIN reset. New PIN (save it, shown once): :pin — Vehicle: :plate', ['pin' => $newPin, 'plate' => $vehicle->plate]));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $this->authorizeVehicle($vehicle);
        $vehicle->update($request->validate([
            'plate' => 'sometimes|string|max:32',
            'type' => 'nullable|string|max:64',
            'brand' => 'nullable|string|max:64',
            'model' => 'nullable|string|max:64',
            'fuel_type' => 'nullable|in:diesel,petrol',
            'daily_limit' => 'nullable|integer|min:0',
            'monthly_limit' => 'nullable|integer|min:0',
            'per_transaction_limit' => 'nullable|integer|min:0',
        ]));
        return redirect()->route('customer.vehicles.show', $vehicle)->with('success', __('Updated.'));
    }

    /** Account statement (كشف حساب) for this vehicle: wallet transactions + fuel detail. */
    public function statement(Request $request, Vehicle $vehicle)
    {
        $this->authorizeVehicle($vehicle);
        $vehicle->load('wallet', 'organization');
        $wallet = $vehicle->wallet;
        if (!$wallet) {
            $wallet = app(WalletService::class)->getOrCreateWallet($vehicle, 'vehicle');
        }
        $transactions = WalletTransaction::where('wallet_id', $wallet->id)
            ->orderByDesc('created_at')
            ->paginate(30, ['*'], 'page', $request->integer('page', 1));
        $fuelRefIds = $transactions->getCollection()
            ->filter(fn ($t) => $t->reference_type === FuelTransaction::class && $t->reference_id)
            ->pluck('reference_id')
            ->unique()
            ->values();
        $fuelTransactionsMap = $fuelRefIds->isEmpty()
            ? collect()
            : FuelTransaction::whereIn('id', $fuelRefIds)->with('station')->get()->keyBy('id');
        return view('customer.vehicles.statement', compact('vehicle', 'wallet', 'transactions', 'fuelTransactionsMap'));
    }

    private function authorizeVehicle(Vehicle $vehicle)
    {
        if ($vehicle->organization_id !== auth()->user()->organization_id) {
            abort(403);
        }
    }
}
