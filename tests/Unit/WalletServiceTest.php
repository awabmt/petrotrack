<?php

namespace Tests\Unit;

use App\Models\Organization;
use App\Models\Wallet;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WalletServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_credit_increases_balance(): void
    {
        $org = Organization::create([
            'company_code' => 'TST001',
            'type' => 'company',
            'name' => 'Test',
            'email' => 't@t.com',
            'is_active' => true,
        ]);
        $wallet = $org->wallet()->create([
            'wallet_type' => 'main',
            'currency' => 'SDG',
            'balance' => 0,
        ]);

        $service = app(WalletService::class);
        $tx = $service->credit($wallet, 1000, 'deposit', 'Test');

        $this->assertSame(1000, $wallet->fresh()->balance);
        $this->assertSame(1000, $tx->amount);
        $this->assertSame('credit', $tx->direction);
    }

    public function test_debit_fails_on_insufficient_balance(): void
    {
        $org = Organization::create([
            'company_code' => 'TST002',
            'type' => 'company',
            'name' => 'Test 2',
            'email' => 't2@t.com',
            'is_active' => true,
        ]);
        $wallet = $org->wallet()->create([
            'wallet_type' => 'main',
            'currency' => 'SDG',
            'balance' => 100,
        ]);

        $service = app(WalletService::class);
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Insufficient');
        $service->debit($wallet, 200, 'fueling', 'Test');
    }
}
