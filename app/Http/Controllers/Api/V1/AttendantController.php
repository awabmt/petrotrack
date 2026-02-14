<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Attendant;
use App\Models\Shift;
use App\Services\FuelingService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttendantController extends Controller
{
    public function __construct(
        protected FuelingService $fuelingService
    ) {}

    public function startShift(Request $request): JsonResponse
    {
        $user = $request->user();
        $attendant = Attendant::where('user_id', $user->id)->where('is_active', true)->first();
        if (!$attendant) {
            return response()->json([
                'message' => __('You are not registered as an attendant. Please contact the station manager.'),
            ], 403);
        }

        $open = Shift::where('attendant_id', $attendant->id)->whereNull('closed_at')->first();
        if ($open) {
            return response()->json(['message' => 'Shift already open.', 'shift' => $this->shiftResponse($open)], 422);
        }

        $shift = Shift::create([
            'station_id' => $attendant->station_id,
            'attendant_id' => $attendant->id,
            'opened_at' => now(),
        ]);

        return response()->json(['message' => 'Shift started.', 'shift' => $this->shiftResponse($shift)]);
    }

    public function endShift(Request $request): JsonResponse
    {
        $user = $request->user();
        $attendant = Attendant::where('user_id', $user->id)->where('is_active', true)->first();
        if (!$attendant) {
            return response()->json([
                'message' => __('You are not registered as an attendant. Please contact the station manager.'),
            ], 403);
        }

        $shift = Shift::where('attendant_id', $attendant->id)->whereNull('closed_at')->first();
        if (!$shift) {
            return response()->json(['message' => __('No open shift found.')], 404);
        }
        $shift->update(['closed_at' => now(), 'closed_by' => $user->id]);

        return response()->json(['message' => 'Shift ended.', 'shift' => $this->shiftResponse($shift->fresh())]);
    }

    /**
     * Preview vehicle for refuel. Accepts either:
     * - vehicle_id: from QR scan (QR contains vehicle ID for app lookup)
     * - qr_token: legacy / alternative lookup by 4-digit token
     * - plate: lookup by license plate (3 letters + 4 digits, e.g. ABC1234)
     */
    public function scanPreview(Request $request): JsonResponse
    {
        $request->validate([
            'vehicle_id' => 'nullable|integer|exists:vehicles,id',
            'qr_token' => 'nullable|string',
            'plate' => 'nullable|string|min:6|max:20',
        ]);
        if ($request->filled('vehicle_id')) {
            $preview = $this->fuelingService->previewByVehicleId((int) $request->vehicle_id);
        } elseif ($request->filled('qr_token')) {
            $preview = $this->fuelingService->previewByQrToken($request->qr_token);
        } elseif ($request->filled('plate')) {
            try {
                $preview = $this->fuelingService->previewByPlate($request->plate);
            } catch (ModelNotFoundException) {
                return response()->json(['message' => __('Vehicle not found.')], 404);
            }
        } else {
            return response()->json(['message' => 'Provide vehicle_id (from QR), qr_token, or plate.'], 422);
        }
        return response()->json($preview);
    }

    public function confirmFueling(Request $request): JsonResponse
    {
        $request->validate([
            'vehicle_id' => 'required|integer|exists:vehicles,id',
            'pin' => 'required|string|size:4',
            'amount' => 'required|integer|min:1',
            'liters' => 'nullable|numeric|min:0',
            'price_per_liter' => 'nullable|integer|min:0',
        ]);

        $user = $request->user();
        $attendant = Attendant::where('user_id', $user->id)->where('is_active', true)->first();
        if (!$attendant) {
            return response()->json([
                'message' => __('You are not registered as an attendant. Please contact the station manager.'),
            ], 403);
        }
        $idempotencyKey = $request->header('Idempotency-Key');

        try {
            $fuelTx = $this->fuelingService->confirmFueling(
                $attendant,
                (int) $request->vehicle_id,
                $request->pin,
                (int) $request->amount,
                $request->liters ? (float) $request->liters : null,
                $request->price_per_liter ? (int) $request->price_per_liter : null,
                $idempotencyKey
            );
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => 'Fueling completed.',
            'transaction' => [
                'id' => $fuelTx->id,
                'amount' => $fuelTx->amount,
                'created_at' => $fuelTx->created_at->toIso8601String(),
            ],
        ]);
    }

    public function shiftTransactions(Request $request): JsonResponse
    {
        $user = $request->user();
        $attendant = Attendant::where('user_id', $user->id)->first();
        if (!$attendant) {
            return response()->json([
                'transactions' => [],
                'total_amount' => 0,
                'transaction_count' => 0,
            ]);
        }

        $shift = Shift::where('attendant_id', $attendant->id)->whereNull('closed_at')->first();
        if (!$shift) {
            return response()->json(['transactions' => [], 'total_amount' => 0, 'transaction_count' => 0]);
        }

        $transactions = $shift->fuelTransactions()->with('vehicle:id,plate,organization_id')->get();

        return response()->json([
            'shift' => $this->shiftResponse($shift),
            'transactions' => $transactions->map(fn ($t) => [
                'id' => $t->id,
                'vehicle_plate' => $t->vehicle->plate ?? null,
                'amount' => $t->amount,
                'created_at' => $t->created_at->toIso8601String(),
            ]),
            'total_amount' => $shift->total_amount,
            'transaction_count' => $shift->transaction_count,
        ]);
    }

    private function shiftResponse(Shift $shift): array
    {
        return [
            'id' => $shift->id,
            'opened_at' => $shift->opened_at->toIso8601String(),
            'closed_at' => $shift->closed_at?->toIso8601String(),
            'total_amount' => $shift->total_amount,
            'transaction_count' => $shift->transaction_count,
        ];
    }
}
