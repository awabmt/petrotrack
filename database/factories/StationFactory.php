<?php

namespace Database\Factories;

use App\Models\Station;
use Illuminate\Database\Eloquent\Factories\Factory;

class StationFactory extends Factory
{
    protected $model = Station::class;

    public function definition(): array
    {
        return [
            'station_code' => strtoupper(fake()->unique()->bothify('ST###')),
            'name' => fake()->company() . ' Station',
            'email' => fake()->companyEmail(),
            'is_active' => true,
        ];
    }
}
