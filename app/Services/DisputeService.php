<?php

namespace App\Services;

use App\Models\Dispute;
use App\Models\FuelTransaction;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;

class DisputeService
{
    public function __construct(
        protected WalletService $walletService
    ) {}

    /**
     * Process refund for a dispute: reverse ledger (credit vehicle, debit station) and mark transaction as refunded.
     */
    public function processRefund(Dispute $dispute, int $refundAmount, string $resolutionNotes): void
    {
        if (!in_array($dispute->resolution, [Dispute::RESOLUTION_REFUND, Dispute::RESOLUTION_PARTIAL_REFUND])) {
            throw new \RuntimeException('Dispute resolution is not a refund type.');
        }

        $fuelTx = $dispute->fuelTransaction;
        if ($fuelTx->status === FuelTransaction::STATUS_REFUNDED) {
            throw new \RuntimeException('Transaction already refunded.');
        }

        if ($refundAmount <= 0 || $refundAmount > $fuelTx->amount) {
            throw new \InvalidArgumentException('Invalid refund amount.');
        }

        DB::transaction(function () use ($dispute, $refundAmount, $resolutionNotes, $fuelTx) {
            $vehicle = $fuelTx->vehicle;
            $station = $fuelTx->station;
            $vehicleWallet = $vehicle->wallet;
            $stationWallet = $station->wallet;

            if (!$vehicleWallet || !$stationWallet) {
                throw new \RuntimeException('Wallet not found for vehicle or station.');
            }

            $this->walletService->credit(
                $vehicleWallet,
                $refundAmount,
                WalletTransaction::TYPE_REFUND,
                "Refund for dispute #{$dispute->id} (fuel tx #{$fuelTx->id})",
                $dispute
            );

            $this->walletService->debit(
                $stationWallet,
                $refundAmount,
                WalletTransaction::TYPE_REFUND,
                "Refund for dispute #{$dispute->id} (fuel tx #{$fuelTx->id})",
                $dispute
            );

            $dispute->update([
                'status' => Dispute::STATUS_RESOLVED,
                'refund_amount' => $refundAmount,
                'resolution_notes' => $resolutionNotes,
                'resolved_by' => auth()->id(),
                'resolved_at' => now(),
            ]);

            $fuelTx->update(['status' => $refundAmount >= $fuelTx->amount ? FuelTransaction::STATUS_REFUNDED : FuelTransaction::STATUS_DISPUTED]);
        });
    }
}
