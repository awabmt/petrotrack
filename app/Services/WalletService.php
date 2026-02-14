<?php

namespace App\Services;

use App\Models\Deposit;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class WalletService
{
    /**
     * Credit wallet (increase balance). Creates ledger entry.
     */
    public function credit(Wallet $wallet, int $amount, string $type, ?string $description = null, ?Model $reference = null): WalletTransaction
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Credit amount must be positive.');
        }

        return DB::transaction(function () use ($wallet, $amount, $type, $description, $reference) {
            $wallet = Wallet::where('id', $wallet->id)->lockForUpdate()->firstOrFail();
            $newBalance = $wallet->balance + $amount;

            $wallet->update(['balance' => $newBalance]);

            return $wallet->transactions()->create([
                'type' => $type,
                'amount' => $amount,
                'direction' => WalletTransaction::DIRECTION_CREDIT,
                'balance_after' => $newBalance,
                'reference_type' => $reference ? get_class($reference) : null,
                'reference_id' => $reference?->getKey(),
                'description' => $description,
            ]);
        });
    }

    /**
     * Debit wallet (decrease balance). Fails if insufficient balance.
     */
    public function debit(Wallet $wallet, int $amount, string $type, ?string $description = null, ?Model $reference = null): WalletTransaction
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Debit amount must be positive.');
        }

        return DB::transaction(function () use ($wallet, $amount, $type, $description, $reference) {
            $wallet = Wallet::where('id', $wallet->id)->lockForUpdate()->firstOrFail();
            if ($wallet->balance < $amount) {
                throw new \RuntimeException('Insufficient wallet balance.');
            }

            $newBalance = $wallet->balance - $amount;
            $wallet->update(['balance' => $newBalance]);

            return $wallet->transactions()->create([
                'type' => $type,
                'amount' => $amount,
                'direction' => WalletTransaction::DIRECTION_DEBIT,
                'balance_after' => $newBalance,
                'reference_type' => $reference ? get_class($reference) : null,
                'reference_id' => $reference?->getKey(),
                'description' => $description,
            ]);
        });
    }

    /**
     * Transfer from one wallet to another (debit source, credit destination).
     */
    public function transfer(Wallet $from, Wallet $to, int $amount, ?string $description = null): array
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Transfer amount must be positive.');
        }

        return DB::transaction(function () use ($from, $to, $amount, $description) {
            $debit = $this->debit($from, $amount, WalletTransaction::TYPE_TRANSFER_OUT, $description);
            $credit = $this->credit($to, $amount, WalletTransaction::TYPE_TRANSFER_IN, $description);
            return ['debit' => $debit, 'credit' => $credit];
        });
    }

    /**
     * Get or create wallet for a walletable (Organization, Vehicle, Station).
     */
    public function getOrCreateWallet(Model $walletable, string $walletType = 'main', string $currency = 'SDG'): Wallet
    {
        $wallet = $walletable->wallet()->first();
        if ($wallet) {
            return $wallet;
        }

        return DB::transaction(function () use ($walletable, $walletType, $currency) {
            return Wallet::create([
                'wallet_type' => $walletType,
                'currency' => $currency,
                'balance' => 0,
                'walletable_type' => get_class($walletable),
                'walletable_id' => $walletable->getKey(),
            ]);
        });
    }

    /**
     * Apply deposit approval: credit organization main wallet.
     */
    public function applyDeposit(Deposit $deposit): WalletTransaction
    {
        $org = $deposit->organization;
        $wallet = $this->getOrCreateWallet($org, 'main');
        return $this->credit(
            $wallet,
            $deposit->amount,
            WalletTransaction::TYPE_DEPOSIT,
            "Deposit #{$deposit->id} approved",
            $deposit
        );
    }
}
