<?php

namespace Database\Factories;

use App\Enums\StadiumType;
use App\Models\Stadium;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Stadium>
 */
class StadiumFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'external_id' => fake()->boolean(70) ? fake()->unique()->numerify('stadium-####') : null,
            'name' => fake()->unique()->city().' Stadium',
            'prefecture' => fake()->randomElement([
                'Hokkaido',
                'Miyagi',
                'Tokyo',
                'Kanagawa',
                'Aichi',
                'Osaka',
                'Hyogo',
                'Hiroshima',
                'Fukuoka',
            ]),
            'city' => fake()->city(),
            'latitude' => fake()->optional(0.9)->randomFloat(7, 24, 46),
            'longitude' => fake()->optional(0.9)->randomFloat(7, 123, 146),
            'stadium_type' => fake()->randomElement(StadiumType::cases()),
        ];
    }
}
