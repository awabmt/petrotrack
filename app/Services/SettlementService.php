<?php

namespace App\Services;

use App\Models\SettlementRequest;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;

class SettlementService
{
    public function __construct(
        protected WalletService $walletService
    ) {}

    /**
     * Approve settlement: debit station wallet and save transfer receipt path.
     */
    public function approveSettlement(SettlementRequest $request, ?string $receiptPath = null): void
    {
        if ($request->status !== SettlementRequest::STATUS_PENDING) {
            throw new \RuntimeException(__('Settlement is not pending.'));
        }

        DB::transaction(function () use ($request, $receiptPath) {
            $request->lockForUpdate()->firstOrFail();
            $station = $request->station;
            $wallet = $station->wallet ?? $this->walletService->getOrCreateWallet($station, 'station');

            if ($wallet->balance < $request->amount) {
                throw new \RuntimeException(__('Station wallet has insufficient balance for this settlement.'));
            }

            $this->walletService->debit(
                $wallet,
                $request->amount,
                WalletTransaction::TYPE_SETTLEMENT,
                "Settlement request #{$request->id}",
                $request
            );

            $update = [
                'status' => SettlementRequest::STATUS_APPROVED,
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ];
            if ($receiptPath) {
                $update['receipt_path'] = $receiptPath;
            }
            $request->update($update);
        });
    }

    /**
     * Reject settlement: update status and reason.
     */
    public function rejectSettlement(SettlementRequest $request, ?string $rejectionReason = null): void
    {
        if ($request->status !== SettlementRequest::STATUS_PENDING) {
            throw new \RuntimeException(__('Settlement is not pending.'));
        }

        $request->update([
            'status' => SettlementRequest::STATUS_REJECTED,
            'rejection_reason' => $rejectionReason,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
    }
}
