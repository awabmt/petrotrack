<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Services\WalletService;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(\App\Http\Middleware\EnsureUserIsCustomer::class);
    }

    public function index()
    {
        $org = auth()->user()->organization;
        $mainWallet = app(WalletService::class)->getOrCreateWallet($org, 'main');
        $vehicles = $org->vehicles()->with('wallet')->get();
        $bankAccounts = config('petrotrack.bank_accounts', []);
        $deposits = $org->deposits()->latest()->paginate(10);
        return view('customer.wallets.index', compact('mainWallet', 'vehicles', 'bankAccounts', 'deposits'));
    }

    /**
     * Submit a deposit (top-up) request with transfer proof. Admin approves from dashboard.
     */
    public function storeDeposit(Request $request)
    {
        $request->validate([
            'amount' => 'required|integer|min:1',
            'bank_reference' => 'nullable|string|max:128',
            'notes' => 'nullable|string|max:500',
            'proof' => 'required|file|mimes:jpeg,jpg,png,pdf|max:5120',
        ]);
        $org = auth()->user()->organization;
        $amountPiastres = (int) $request->amount * 100;
        $file = $request->file('proof');
        $path = $file->store('deposits/proofs', 'local');
        Deposit::create([
            'organization_id' => $org->id,
            'amount' => $amountPiastres,
            'proof_path' => $path,
            'bank_reference' => $request->bank_reference,
            'notes' => $request->notes,
            'status' => Deposit::STATUS_PENDING,
        ]);
        return redirect()->route('customer.wallets.index')->with('success', 'Deposit request submitted. It will be reviewed by admin.');
    }

    public function transfer(Request $request)
    {
        $request->validate(['vehicle_id' => 'required|exists:vehicles,id', 'amount' => 'required|integer|min:1']);
        $vehicle = auth()->user()->organization->vehicles()->findOrFail($request->vehicle_id);
        $org = auth()->user()->organization;
        $mainWallet = app(WalletService::class)->getOrCreateWallet($org, 'main');
        $vehicleWallet = $vehicle->wallet ?? app(WalletService::class)->getOrCreateWallet($vehicle, 'vehicle');
        try {
            app(WalletService::class)->transfer($mainWallet, $vehicleWallet, (int) $request->amount * 100, __('Transfer to vehicle ') . $vehicle->plate);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
        return back()->with('success', 'Transfer completed.');
    }
}
