<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Starter',
                'name_ar' => 'البداية',
                'slug' => 'starter',
                'duration_days' => 30,
                'price_sdg' => 30_000, // 300 SDG
                'vehicle_limit' => 2,
                'user_limit' => 1,
                'is_active' => true,
                'limits_metadata' => [
                    'can_export_pdf' => false,
                    'can_export_excel' => false,
                    'api_access' => false,
                    'support_level' => 'email',
                ],
            ],
            [
                'name' => 'Individual Monthly',
                'name_ar' => 'فردي شهري',
                'slug' => 'individual-monthly',
                'duration_days' => 30,
                'price_sdg' => 50_000, // 500 SDG
                'vehicle_limit' => 5,
                'user_limit' => 2,
                'is_active' => true,
                'limits_metadata' => [
                    'can_export_pdf' => true,
                    'can_export_excel' => false,
                    'api_access' => false,
                    'support_level' => 'email',
                ],
            ],
            [
                'name' => 'Company Monthly',
                'name_ar' => 'شركة شهري',
                'slug' => 'company-monthly',
                'duration_days' => 30,
                'price_sdg' => 150_000, // 1500 SDG
                'vehicle_limit' => 20,
                'user_limit' => 10,
                'is_active' => true,
                'limits_metadata' => [
                    'can_export_pdf' => true,
                    'can_export_excel' => true,
                    'api_access' => true,
                    'support_level' => 'priority',
                ],
            ],
            [
                'name' => 'Company Annual',
                'name_ar' => 'شركة سنوي',
                'slug' => 'company-annual',
                'duration_days' => 365,
                'price_sdg' => 1_500_000, // 15000 SDG
                'vehicle_limit' => 50,
                'user_limit' => 25,
                'is_active' => true,
                'limits_metadata' => [
                    'can_export_pdf' => true,
                    'can_export_excel' => true,
                    'api_access' => true,
                    'support_level' => 'priority',
                ],
            ],
            [
                'name' => 'Government / Enterprise',
                'name_ar' => 'حكومي / مؤسسة',
                'slug' => 'government-annual',
                'duration_days' => 365,
                'price_sdg' => 5_000_000, // 50000 SDG
                'vehicle_limit' => null, // unlimited
                'user_limit' => null,
                'is_active' => true,
                'limits_metadata' => [
                    'can_export_pdf' => true,
                    'can_export_excel' => true,
                    'api_access' => true,
                    'support_level' => 'dedicated',
                ],
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::updateOrCreate(
                ['slug' => $plan['slug']],
                $plan
            );
        }
    }
}
