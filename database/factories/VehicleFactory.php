<?php

namespace Database\Factories;

use App\Models\Organization;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

class VehicleFactory extends Factory
{
    protected $model = Vehicle::class;

    public function definition(): array
    {
        return [
            'organization_id' => Organization::factory(),
            'plate' => strtoupper(fake()->bothify('???-###')),
            'type' => 'car',
            'qr_token' => Vehicle::generateUniqueQrToken(),
            'pin_hash' => bcrypt('1234'),
            'status' => Vehicle::STATUS_ACTIVE,
        ];
    }
}
