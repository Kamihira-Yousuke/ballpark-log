<?php

namespace Database\Factories;

use App\Enums\League;
use App\Models\Team;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Team>
 */
class TeamFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'external_id' => fake()->boolean(70) ? fake()->unique()->numerify('team-####') : null,
            'name' => $name,
            'short_name' => str($name)->before(' ')->limit(12, '')->toString(),
            'league' => fake()->randomElement(League::cases()),
            'logo_url' => fake()->optional()->imageUrl(256, 256, 'sports', true),
        ];
    }
}
