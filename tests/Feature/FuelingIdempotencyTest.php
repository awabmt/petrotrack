<?php

namespace Tests\Feature;

use App\Models\Attendant;
use App\Models\Organization;
use App\Models\Station;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\FuelingService;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FuelingIdempotencyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate', ['--database' => 'testing']);
    }

    public function test_same_idempotency_key_returns_same_transaction(): void
    {
        $walletService = app(WalletService::class);
        $org = Organization::create([
            'company_code' => 'IDEM01',
            'type' => 'company',
            'name' => 'Idem Test',
            'email' => 'idem@t.com',
            'is_active' => true,
        ]);
        $walletService->getOrCreateWallet($org, 'main');
        $vehicle = Vehicle::create([
            'organization_id' => $org->id,
            'plate' => 'IDM-001',
            'qr_token' => \Illuminate\Support\Str::uuid()->toString(),
            'pin_hash' => bcrypt('1234'),
            'status' => Vehicle::STATUS_ACTIVE,
        ]);
        $walletService->getOrCreateWallet($vehicle, 'vehicle');
        $vehicle->wallet->update(['balance' => 10000]);

        $station = Station::create([
            'station_code' => 'STIDEM',
            'name' => 'Idem Station',
            'email' => 'st@idem.com',
            'is_active' => true,
        ]);
        $walletService->getOrCreateWallet($station, 'station');
        $user = User::create([
            'name' => 'Attendant',
            'email' => 'att@idem.com',
            'password' => bcrypt('password'),
            'station_id' => $station->id,
            'is_active' => true,
        ]);
        $attendant = Attendant::create(['station_id' => $station->id, 'user_id' => $user->id, 'is_active' => true]);
        $shift = \App\Models\Shift::create([
            'station_id' => $station->id,
            'attendant_id' => $attendant->id,
            'opened_at' => now(),
        ]);

        $fuelingService = app(FuelingService::class);
        $key = 'test-key-' . uniqid();
        $pin = '1234';
        $vehicle->update(['pin_hash' => bcrypt($pin)]);

        $first = $fuelingService->confirmFueling($attendant, $vehicle->id, $pin, 1000, null, null, $key);
        $second = $fuelingService->confirmFueling($attendant, $vehicle->id, $pin, 1000, null, null, $key);

        $this->assertSame($first->id, $second->id);
        $this->assertSame(9000, $vehicle->fresh()->wallet->balance);
    }
}
