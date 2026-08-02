<?php

namespace Database\Factories;

use App\Enums\GameStatus;
use App\Models\Game;
use App\Models\Stadium;
use App\Models\Team;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Game>
 */
class GameFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'external_id' => fake()->boolean(70) ? fake()->unique()->numerify('game-####') : null,
            'home_team_id' => Team::factory(),
            'away_team_id' => Team::factory(),
            'stadium_id' => Stadium::factory(),
            'scheduled_at' => fake()->dateTimeBetween('now', '+6 months'),
            'status' => GameStatus::Scheduled,
            'home_score' => null,
            'away_score' => null,
            'result_updated_at' => null,
        ];
    }
}
