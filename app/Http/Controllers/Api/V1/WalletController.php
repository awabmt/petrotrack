<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Services\WalletService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function __construct(
        protected WalletService $walletService
    ) {}

    /**
     * Main wallet balance and list vehicle wallets.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user->organization_id) {
            return response()->json(['message' => 'Not a customer account.'], 403);
        }

        $org = $user->organization;
        $mainWallet = $this->walletService->getOrCreateWallet($org, 'main');

        $vehicles = Vehicle::where('organization_id', $org->id)->with('wallet')->get();
        $vehicleBalances = $vehicles->map(fn (Vehicle $v) => [
            'vehicle_id' => $v->id,
            'plate' => $v->plate,
            'balance' => $v->wallet?->balance ?? 0,
        ]);

        return response()->json([
            'main_balance' => $mainWallet->balance,
            'currency' => $mainWallet->currency,
            'vehicles' => $vehicleBalances,
        ]);
    }

    /**
     * Transfer from main wallet to vehicle wallet.
     */
    public function transferToVehicle(Request $request): JsonResponse
    {
        $request->validate([
            'vehicle_id' => 'required|integer|exists:vehicles,id',
            'amount' => 'required|integer|min:1',
        ]);

        $user = $request->user();
        if (!$user->organization_id) {
            return response()->json(['message' => 'Not a customer account.'], 403);
        }

        $vehicle = Vehicle::where('organization_id', $user->organization_id)->findOrFail($request->vehicle_id);
        $org = $user->organization;
        $mainWallet = $this->walletService->getOrCreateWallet($org, 'main');
        $vehicleWallet = $vehicle->wallet ?? $this->walletService->getOrCreateWallet($vehicle, 'vehicle');

        try {
            $this->walletService->transfer(
                $mainWallet,
                $vehicleWallet,
                (int) $request->amount,
                "Transfer to vehicle {$vehicle->plate}"
            );
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => 'Transfer completed.',
            'main_balance' => $mainWallet->fresh()->balance,
            'vehicle_balance' => $vehicleWallet->fresh()->balance,
        ]);
    }
}
