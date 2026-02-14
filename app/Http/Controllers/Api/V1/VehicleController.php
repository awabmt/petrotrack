<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Services\WalletService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VehicleController extends Controller
{
    public function __construct(
        protected WalletService $walletService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user->organization_id) {
            return response()->json(['message' => 'Not a customer account.'], 403);
        }

        $vehicles = Vehicle::where('organization_id', $user->organization_id)
            ->with('wallet')
            ->get();

        return response()->json([
            'data' => $vehicles->map(fn (Vehicle $v) => $this->vehicleResponse($v)),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'plate' => 'required|string|max:32',
            'type' => 'nullable|string|max:64',
            'daily_limit' => 'nullable|integer|min:0',
            'monthly_limit' => 'nullable|integer|min:0',
            'per_transaction_limit' => 'nullable|integer|min:0',
        ]);

        $user = $request->user();
        if (!$user->organization_id) {
            return response()->json(['message' => 'Not a customer account.'], 403);
        }

        $pin = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);

        $vehicle = \DB::transaction(function () use ($request, $user, $pin) {
            $vehicle = Vehicle::create([
                'organization_id' => $user->organization_id,
                'plate' => $request->plate,
                'type' => $request->type,
                'qr_token' => Str::uuid()->toString(),
                'pin_hash' => \Hash::make($pin),
                'status' => Vehicle::STATUS_ACTIVE,
                'daily_limit' => $request->daily_limit,
                'monthly_limit' => $request->monthly_limit,
                'per_transaction_limit' => $request->per_transaction_limit,
            ]);
            $this->walletService->getOrCreateWallet($vehicle, 'vehicle');
            return $vehicle;
        });

        return response()->json([
            'data' => $this->vehicleResponse($vehicle->fresh()),
            'pin_display_once' => $pin,
        ], 201);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $vehicle = $this->authorizedVehicle($request->user(), $id);
        return response()->json(['data' => $this->vehicleResponse($vehicle)]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'plate' => 'sometimes|string|max:32',
            'type' => 'nullable|string|max:64',
            'daily_limit' => 'nullable|integer|min:0',
            'monthly_limit' => 'nullable|integer|min:0',
            'per_transaction_limit' => 'nullable|integer|min:0',
        ]);

        $vehicle = $this->authorizedVehicle($request->user(), $id);
        $vehicle->update($request->only(['plate', 'type', 'daily_limit', 'monthly_limit', 'per_transaction_limit']));
        return response()->json(['data' => $this->vehicleResponse($vehicle->fresh())]);
    }

    public function rotateQrToken(Request $request, int $id): JsonResponse
    {
        $vehicle = $this->authorizedVehicle($request->user(), $id);
        $vehicle->update(['qr_token' => \Str::uuid()->toString()]);
        \App\Services\AuditService::log('vehicle_qr_rotated', Vehicle::class, $vehicle->id, ['vehicle_id' => $vehicle->id], null);
        return response()->json(['data' => $this->vehicleResponse($vehicle->fresh())]);
    }

    private function authorizedVehicle($user, int $id): Vehicle
    {
        if (!$user->organization_id) {
            abort(403, 'Not a customer account.');
        }
        return Vehicle::where('organization_id', $user->organization_id)->findOrFail($id);
    }

    private function vehicleResponse(Vehicle $v): array
    {
        $wallet = $v->wallet;
        return [
            'id' => $v->id,
            'plate' => $v->plate,
            'type' => $v->type,
            'qr_token' => $v->qr_token,
            'status' => $v->status,
            'balance' => $wallet?->balance ?? 0,
            'daily_limit' => $v->daily_limit,
            'monthly_limit' => $v->monthly_limit,
            'per_transaction_limit' => $v->per_transaction_limit,
        ];
    }
}
