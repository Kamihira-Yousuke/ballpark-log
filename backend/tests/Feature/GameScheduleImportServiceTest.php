<?php

namespace Tests\Feature;

use App\Contracts\BaseballApiInterface;
use App\DTO\BaseballApi\BaseballApiResponse;
use App\Enums\GameStatus;
use App\Models\Game;
use App\Models\Stadium;
use App\Models\Team;
use App\Services\GameSchedule\GameScheduleImportService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GameScheduleImportServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_game_schedules_are_created_and_related_to_master_data(): void
    {
        config()->set('baseball-api.driver', 'fake');
        $this->seed(DatabaseSeeder::class);

        $result = $this->app->make(GameScheduleImportService::class)->import([
            'from' => '2026-03-01',
            'to' => '2026-03-31',
        ]);

        $this->assertSame(2, $result->created);
        $this->assertSame(0, $result->updated);
        $this->assertSame(2, $result->skipped);
        $this->assertSame(0, $result->errors);
        $this->assertSame(2, Game::query()->count());

        $game = Game::query()->where('external_id', 'fake-game-1')->firstOrFail();

        $this->assertSame('読売ジャイアンツ', $game->homeTeam->name);
        $this->assertSame('阪神タイガース', $game->awayTeam->name);
        $this->assertSame('東京ドーム', $game->stadium->name);
        $this->assertSame(GameStatus::Scheduled, $game->status);
    }

    public function test_existing_game_with_same_external_id_is_updated(): void
    {
        config()->set('baseball-api.driver', 'fake');
        $this->seed(DatabaseSeeder::class);

        Game::factory()->create([
            'external_id' => 'fake-game-update',
            'home_team_id' => Team::query()->where('name', '読売ジャイアンツ')->firstOrFail()->id,
            'away_team_id' => Team::query()->where('name', '阪神タイガース')->firstOrFail()->id,
            'stadium_id' => Stadium::query()->where('name', '東京ドーム')->firstOrFail()->id,
            'scheduled_at' => '2026-03-01 10:00:00',
            'status' => GameStatus::Scheduled,
            'home_score' => null,
            'away_score' => null,
        ]);

        $result = $this->app->make(GameScheduleImportService::class)->import();

        $this->assertSame(1, $result->created);
        $this->assertSame(1, $result->updated);
        $this->assertSame(2, $result->skipped);
        $this->assertSame(2, Game::query()->count());

        $game = Game::query()->where('external_id', 'fake-game-update')->firstOrFail();

        $this->assertSame('横浜DeNAベイスターズ', $game->homeTeam->name);
        $this->assertSame('広島東洋カープ', $game->awayTeam->name);
        $this->assertSame('横浜スタジアム', $game->stadium->name);
        $this->assertSame(GameStatus::Live, $game->status);
        $this->assertSame(3, $game->home_score);
        $this->assertSame(1, $game->away_score);
        $this->assertNotNull($game->result_updated_at);
    }

    public function test_import_is_idempotent(): void
    {
        config()->set('baseball-api.driver', 'fake');
        $this->seed(DatabaseSeeder::class);

        $this->app->make(GameScheduleImportService::class)->import();
        $result = $this->app->make(GameScheduleImportService::class)->import();

        $this->assertSame(0, $result->created);
        $this->assertSame(2, $result->updated);
        $this->assertSame(2, $result->skipped);
        $this->assertSame(0, $result->errors);
        $this->assertSame(2, Game::query()->count());
    }

    public function test_master_data_can_be_matched_by_external_id_before_name(): void
    {
        config()->set('baseball-api.driver', 'fake');
        $this->seed(DatabaseSeeder::class);

        Team::query()->where('name', '読売ジャイアンツ')->firstOrFail()->update(['external_id' => 'api-team-home']);
        Team::query()->where('name', '阪神タイガース')->firstOrFail()->update(['external_id' => 'api-team-away']);
        Stadium::query()->where('name', '東京ドーム')->firstOrFail()->update(['external_id' => 'api-stadium-home']);

        $this->instance(BaseballApiInterface::class, new class implements BaseballApiInterface
        {
            public function getGames(array $query = []): BaseballApiResponse
            {
                return new BaseballApiResponse([
                    'games' => [
                        [
                            'external_id' => 'external-id-priority-game',
                            'home_team' => ['external_id' => 'api-team-home', 'name' => '別名ホーム'],
                            'away_team' => ['external_id' => 'api-team-away', 'name' => '別名ビジター'],
                            'stadium' => ['external_id' => 'api-stadium-home', 'name' => '別名球場'],
                            'scheduled_at' => '2026-03-27T18:00:00+09:00',
                            'status' => 'scheduled',
                        ],
                    ],
                ], 200);
            }

            public function getGame(string $externalId): BaseballApiResponse
            {
                return new BaseballApiResponse([], 404);
            }

            public function getTeams(): BaseballApiResponse
            {
                return new BaseballApiResponse([], 200);
            }

            public function getStandings(array $query = []): BaseballApiResponse
            {
                return new BaseballApiResponse([], 200);
            }
        });

        $result = $this->app->make(GameScheduleImportService::class)->import();
        $game = Game::query()->where('external_id', 'external-id-priority-game')->firstOrFail();

        $this->assertSame(1, $result->created);
        $this->assertSame('読売ジャイアンツ', $game->homeTeam->name);
        $this->assertSame('阪神タイガース', $game->awayTeam->name);
        $this->assertSame('東京ドーム', $game->stadium->name);
    }
}
