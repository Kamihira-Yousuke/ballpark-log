<?php

namespace Tests\Feature;

use App\Enums\GameStatus;
use App\Enums\League;
use App\Enums\StadiumType;
use App\Models\Game;
use App\Models\Stadium;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class BaseballDataModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_baseball_data_model_migrations_create_expected_tables(): void
    {
        $this->assertTrue(Schema::hasColumns('teams', [
            'id',
            'external_id',
            'name',
            'short_name',
            'league',
            'logo_url',
            'created_at',
            'updated_at',
        ]));

        $this->assertTrue(Schema::hasColumns('stadiums', [
            'id',
            'external_id',
            'name',
            'prefecture',
            'city',
            'latitude',
            'longitude',
            'stadium_type',
            'created_at',
            'updated_at',
        ]));

        $this->assertTrue(Schema::hasColumns('games', [
            'id',
            'external_id',
            'home_team_id',
            'away_team_id',
            'stadium_id',
            'scheduled_at',
            'status',
            'home_score',
            'away_score',
            'result_updated_at',
            'created_at',
            'updated_at',
        ]));
    }

    public function test_factories_create_teams_stadiums_and_games(): void
    {
        $team = Team::factory()->create();
        $stadium = Stadium::factory()->create();
        $game = Game::factory()->create();

        $this->assertInstanceOf(League::class, $team->league);
        $this->assertInstanceOf(StadiumType::class, $stadium->stadium_type);
        $this->assertInstanceOf(GameStatus::class, $game->status);
        $this->assertNotSame($game->home_team_id, $game->away_team_id);

        $this->assertDatabaseHas('teams', ['id' => $team->id]);
        $this->assertDatabaseHas('stadiums', ['id' => $stadium->id]);
        $this->assertDatabaseHas('games', ['id' => $game->id]);
    }

    public function test_game_relationships_return_home_team_away_team_and_stadium(): void
    {
        $homeTeam = Team::factory()->create(['league' => League::Central]);
        $awayTeam = Team::factory()->create(['league' => League::Pacific]);
        $stadium = Stadium::factory()->create();

        $game = Game::factory()->create([
            'home_team_id' => $homeTeam->id,
            'away_team_id' => $awayTeam->id,
            'stadium_id' => $stadium->id,
        ]);

        $this->assertTrue($game->homeTeam->is($homeTeam));
        $this->assertTrue($game->awayTeam->is($awayTeam));
        $this->assertTrue($game->stadium->is($stadium));
    }
}
