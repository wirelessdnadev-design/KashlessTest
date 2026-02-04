<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Device>
 */
class DeviceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => (string) Str::ulid(),
            'device_id' => $this->faker->unique()->sha256(),
            'label' => $this->faker->words(2, true),
            'last_seen_at' => $this->faker->dateTimeThisMonth(),
            'is_active' => $this->faker->boolean(100),
        ];
    }
}
