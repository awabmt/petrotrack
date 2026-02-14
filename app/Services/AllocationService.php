<?php

namespace App\Services;

use App\Models\VehicleAllocation;
use App\Models\WalletTransaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AllocationService
{
    public function __construct(
        protected WalletService $walletService
    ) {}

    /**
     * Run daily allocation: for each active schedule that is due, credit vehicle wallet.
     */
    public function runDailyAllocations(): array
    {
        $today = Carbon::today();
        $schedules = VehicleAllocation::where('is_active', true)
            ->whereNotNull('next_run_at')
            ->where('next_run_at', '<=', $today->endOfDay())
            ->where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->with('vehicle.wallet')
            ->get();

        $results = [];
        foreach ($schedules as $schedule) {
            try {
                $results[] = [
                    'allocation_id' => $schedule->id,
                    'status' => 'ok',
                    'result' => $this->runOne($schedule, $today),
                ];
            } catch (\Throwable $e) {
                $results[] = [
                    'allocation_id' => $schedule->id,
                    'status' => 'error',
                    'message' => $e->getMessage(),
                ];
            }
        }
        return $results;
    }

    /**
     * Run allocation for one schedule for the given date.
     */
    public function runOne(VehicleAllocation $schedule, Carbon $date): array
    {
        return DB::transaction(function () use ($schedule, $date) {
            $schedule->lockForUpdate()->firstOrFail();
            $vehicle = $schedule->vehicle;
            $wallet = $vehicle->wallet ?? $this->walletService->getOrCreateWallet($vehicle, 'vehicle');

            $amountToCredit = $this->calculateDailyAmount($schedule, $date);
            if ($amountToCredit <= 0) {
                $this->advanceNextRun($schedule, $date);
                return ['credited' => 0, 'next_run_at' => $schedule->fresh()->next_run_at?->toIso8601String()];
            }

            if ($schedule->daily_cap) {
                // Optional: cap today's credit by daily_cap (already considered in calculateDailyAmount)
            }

            $this->walletService->credit(
                $wallet,
                $amountToCredit,
                WalletTransaction::TYPE_ALLOCATION,
                "Daily allocation for {$date->toDateString()}",
                $schedule
            );

            $this->advanceNextRun($schedule, $date);
            return [
                'credited' => $amountToCredit,
                'next_run_at' => $schedule->fresh()->next_run_at?->toIso8601String(),
            ];
        });
    }

    protected function calculateDailyAmount(VehicleAllocation $schedule, Carbon $date): int
    {
        if ($schedule->policy === VehicleAllocation::POLICY_USE_IT_OR_LOSE_IT) {
            return (int) round($schedule->amount_total / $schedule->days);
        }

        if ($schedule->policy === VehicleAllocation::POLICY_CARRY_OVER) {
            $remaining = $schedule->remaining_amount;
            $perDay = (int) round($schedule->amount_total / $schedule->days);
            $cap = $schedule->daily_cap ?: $perDay;
            $toCredit = min($perDay, $remaining, $cap);
            return max(0, $toCredit);
        }

        return (int) round($schedule->amount_total / $schedule->days);
    }

    protected function advanceNextRun(VehicleAllocation $schedule, Carbon $date): void
    {
        $schedule->update(['last_run_date' => $date]);

        if ($schedule->policy === VehicleAllocation::POLICY_USE_IT_OR_LOSE_IT) {
            $credited = (int) round($schedule->amount_total / $schedule->days);
            $schedule->update([
                'next_run_at' => $date->copy()->addDay(),
            ]);
            return;
        }

        if ($schedule->policy === VehicleAllocation::POLICY_CARRY_OVER) {
            $perDay = (int) round($schedule->amount_total / $schedule->days);
            $cap = $schedule->daily_cap ?: $perDay;
            $credited = min($perDay, $schedule->remaining_amount, $cap);
            $schedule->decrement('remaining_amount', $credited);
            $schedule->update([
                'next_run_at' => $date->copy()->addDay(),
            ]);
            return;
        }

        $schedule->update([
            'next_run_at' => $date->copy()->addDay(),
        ]);
    }
}
