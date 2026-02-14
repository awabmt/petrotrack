<?php

namespace App\Services;

use App\Models\Attendant;
use App\Models\FuelTransaction;
use App\Models\Vehicle;
use App\Models\WalletTransaction;
use App\Models\Shift;
use App\Services\WalletService;
use Illuminate\Support\Facades\DB;

class FuelingService
{
    public function __construct(
        protected WalletService $walletService
    ) {}

    /**
     * Preview by vehicle ID (from QR scan). QR contains vehicle id for app lookup.
     */
    public function previewByVehicleId(int $vehicleId): array
    {
        $vehicle = Vehicle::where('id', $vehicleId)
            ->where('status', Vehicle::STATUS_ACTIVE)
            ->with('organization', 'wallet')
            ->firstOrFail();
        return $this->buildPreviewResponse($vehicle);
    }

    /**
     * Preview by qr_token (legacy / alternative lookup).
     */
    public function previewByQrToken(string $qrToken): array
    {
        $vehicle = Vehicle::where('qr_token', $qrToken)
            ->where('status', Vehicle::STATUS_ACTIVE)
            ->with('organization', 'wallet')
            ->firstOrFail();
        return $this->buildPreviewResponse($vehicle);
    }

    /**
     * Preview by plate (3 letters + 4 digits, e.g. ABC1234).
     * Plate is normalized: uppercase, spaces removed.
     */
    public function previewByPlate(string $plate): array
    {
        $normalized = strtoupper(preg_replace('/[\s\-]+/', '', $plate));
        $vehicle = Vehicle::whereRaw("UPPER(REPLACE(REPLACE(REPLACE(plate, ' ', ''), '\t', ''), '-', '')) = ?", [$normalized])
            ->where('status', Vehicle::STATUS_ACTIVE)
            ->with('organization', 'wallet')
            ->firstOrFail();
        return $this->buildPreviewResponse($vehicle);
    }

    private function buildPreviewResponse(Vehicle $vehicle): array
    {

        if ($vehicle->isPinLocked()) {
            return [
                'vehicle_id' => $vehicle->id,
                'locked' => true,
                'locked_until' => $vehicle->pin_locked_until->toIso8601String(),
            ];
        }

        $wallet = $vehicle->wallet ?? $this->walletService->getOrCreateWallet($vehicle, 'vehicle');
        return [
            'vehicle_id' => $vehicle->id,
            'organization_name' => $vehicle->organization->name,
            'organization_name_ar' => $vehicle->organization->name_ar,
            'plate' => $vehicle->plate,
            'vehicle_type' => $vehicle->type,
            'brand' => $vehicle->brand,
            'model' => $vehicle->model,
            'fuel_type' => $vehicle->fuel_type,
            'balance' => $wallet->balance,
            'daily_limit' => $vehicle->daily_limit,
            'monthly_limit' => $vehicle->monthly_limit,
            'per_transaction_limit' => $vehicle->per_transaction_limit ? $vehicle->per_transaction_limit * 100 : null,
        ];
    }


    /**
     * Confirm fueling: validate PIN, deduct vehicle wallet, credit station wallet, create fuel_transaction.
     * Idempotent when same Idempotency-Key is used.
     */
    public function confirmFueling(
        Attendant $attendant,
        int $vehicleId,
        string $pin,
        int $amount,
        ?float $liters = null,
        ?int $pricePerLiter = null,
        ?string $idempotencyKey = null
    ): FuelTransaction {
        $lockMinutes = (int) config('petrotrack.pin_lock_minutes', 15);
        $maxFailedAttempts = (int) config('petrotrack.pin_max_failed_attempts', 3);

        return DB::transaction(function () use ($attendant, $vehicleId, $pin, $amount, $liters, $pricePerLiter, $idempotencyKey, $lockMinutes, $maxFailedAttempts) {
            $shift = Shift::where('attendant_id', $attendant->id)->whereNull('closed_at')->first();
            if (!$shift) {
                throw new \RuntimeException(__('No open shift. Cannot fuel.'));
            }

            $vehicle = Vehicle::where('id', $vehicleId)->lockForUpdate()->firstOrFail();
            if ($vehicle->status !== Vehicle::STATUS_ACTIVE) {
                throw new \RuntimeException(__('Vehicle is not active.'));
            }
            if ($vehicle->isPinLocked()) {
                throw new \RuntimeException(__('Vehicle PIN is locked. Try again after :time.', ['time' => $vehicle->pin_locked_until->diffForHumans()]));
            }

            if ($idempotencyKey) {
                $existing = FuelTransaction::where('station_id', $attendant->station_id)
                    ->where('idempotency_key', $idempotencyKey)
                    ->first();
                if ($existing) {
                    return $existing;
                }
            }

            if (!\Hash::check($pin, $vehicle->pin_hash)) {
                $vehicle->increment('pin_failed_attempts');
                $attempts = $vehicle->fresh()->pin_failed_attempts;
                if ($attempts >= $maxFailedAttempts) {
                    $vehicle->update([
                        'pin_locked_until' => now()->addMinutes($lockMinutes),
                        'pin_failed_attempts' => 0,
                    ]);
                    AuditService::log('vehicle_pin_locked', Vehicle::class, $vehicle->id, ['attempts' => $attempts], null);
                    throw new \RuntimeException(__('Too many failed PIN attempts. Vehicle locked for :n minutes.', ['n' => $lockMinutes]));
                }
                throw new \RuntimeException(__('Invalid PIN.'));
            }

            $vehicle->update(['pin_failed_attempts' => 0]);

            if ($amount <= 0) {
                throw new \InvalidArgumentException('Amount must be positive.');
            }
            if ($vehicle->per_transaction_limit && $amount > $vehicle->per_transaction_limit * 100) {
                throw new \InvalidArgumentException('Amount exceeds per-transaction limit.');
            }

            $vehicleWallet = $vehicle->wallet ?? $this->walletService->getOrCreateWallet($vehicle, 'vehicle');
            $station = $attendant->station;
            $stationWallet = $station->wallet ?? $this->walletService->getOrCreateWallet($station, 'station');

            $debitTx = $this->walletService->debit(
                $vehicleWallet,
                $amount,
                WalletTransaction::TYPE_FUELING,
                "Fuel at station {$station->name}",
                null
            );

            $creditTx = $this->walletService->credit(
                $stationWallet,
                $amount,
                WalletTransaction::TYPE_FUELING,
                "Fuel from vehicle {$vehicle->plate}",
                null
            );

            $fuelTx = FuelTransaction::create([
                'station_id' => $attendant->station_id,
                'attendant_id' => $attendant->id,
                'shift_id' => $shift->id,
                'vehicle_id' => $vehicle->id,
                'amount' => $amount,
                'liters' => $liters,
                'price_per_liter' => $pricePerLiter,
                'status' => FuelTransaction::STATUS_COMPLETED,
                'idempotency_key' => $idempotencyKey,
            ]);

            $debitTx->update(['reference_type' => FuelTransaction::class, 'reference_id' => $fuelTx->id]);
            $creditTx->update(['reference_type' => FuelTransaction::class, 'reference_id' => $fuelTx->id]);

            $shift->increment('transaction_count');
            $shift->increment('total_amount', $amount);

            return $fuelTx;
        });
    }
}
