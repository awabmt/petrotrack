<?php

namespace Database\Seeders;

use App\Models\Attendant;
use App\Models\Organization;
use App\Models\Station;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\WalletService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PetrotrackDemoSeeder extends Seeder
{
    public function run(): void
    {
        $walletService = app(WalletService::class);

        $org = Organization::firstOrCreate(
            ['company_code' => 'DEMO001'],
            [
                'type' => 'company',
                'name' => 'Demo Company',
                'name_ar' => 'شركة تجريبية',
                'email' => 'demo@company.sd',
                'phone' => '+249123456789',
                'is_active' => true,
            ]
        );
        $walletService->getOrCreateWallet($org, 'main');

        $station = Station::firstOrCreate(
            ['station_code' => 'ST001'],
            [
                'name' => 'Demo Station',
                'name_ar' => 'محطة تجريبية',
                'email' => 'station@demo.sd',
                'phone' => '+249987654321',
                'is_active' => true,
            ]
        );
        $walletService->getOrCreateWallet($station, 'station');

        $admin = User::firstOrCreate(
            ['email' => 'admin@petrotrack.sd'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'is_active' => true,
            ]
        );
        $admin->assignRole('admin');

        $customer = User::firstOrCreate(
            ['email' => 'customer@demo.sd'],
            [
                'name' => 'Demo Customer',
                'organization_id' => $org->id,
                'password' => bcrypt('password'),
                'is_active' => true,
            ]
        );
        $customer->assignRole('customer_admin');

        $stationUser = User::firstOrCreate(
            ['email' => 'station@demo.sd'],
            [
                'name' => 'Station Manager',
                'station_id' => $station->id,
                'password' => bcrypt('password'),
                'is_active' => true,
            ]
        );
        $stationUser->assignRole('station_manager');

        $attendantUser = User::firstOrCreate(
            ['email' => 'attendant@demo.sd'],
            [
                'name' => 'Attendant',
                'station_id' => $station->id,
                'password' => bcrypt('password'),
                'is_active' => true,
            ]
        );
        $attendantUser->assignRole('attendant');
        Attendant::firstOrCreate(
            ['station_id' => $station->id, 'user_id' => $attendantUser->id],
            ['is_active' => true]
        );

        // مستخدم إضافي للاختبار: mm@mm.com - يعمل مع ST001 و ST004
        $station004 = Station::firstOrCreate(
            ['station_code' => 'ST004'],
            [
                'name' => 'محطة 4',
                'name_ar' => 'محطة 4',
                'email' => 'station4@demo.sd',
                'phone' => '+249111111111',
                'is_active' => true,
            ]
        );
        $walletService->getOrCreateWallet($station004, 'station');

        $mmUser = User::updateOrCreate(
            ['email' => 'mm@mm.com'],
            [
                'name' => 'مستخدم المحطة',
                'station_id' => $station004->id,
                'password' => bcrypt('password'),
                'is_active' => true,
            ]
        );
        $mmUser->assignRole('attendant');
        Attendant::where('user_id', $mmUser->id)->delete();
        Attendant::create(['station_id' => $station004->id, 'user_id' => $mmUser->id, 'is_active' => true]);

        $vehicle = Vehicle::firstOrCreate(
            ['organization_id' => $org->id, 'plate' => 'DEMO-001'],
            [
                'type' => 'car',
                'qr_token' => Str::uuid()->toString(),
                'pin_hash' => bcrypt('1234'),
                'status' => Vehicle::STATUS_ACTIVE,
            ]
        );
        $walletService->getOrCreateWallet($vehicle, 'vehicle');

        // Active subscription for demo org (Company Monthly plan)
        $plan = SubscriptionPlan::where('slug', 'company-monthly')->first();
        if ($plan) {
            Subscription::updateOrCreate(
                ['organization_id' => $org->id],
                [
                    'subscription_plan_id' => $plan->id,
                    'starts_at' => now(),
                    'ends_at' => now()->addDays($plan->duration_days),
                    'status' => Subscription::STATUS_ACTIVE,
                ]
            );
        }
    }
}
