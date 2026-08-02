<?php

namespace App\Services\GameSchedule;

use App\Contracts\BaseballApiInterface;
use App\DTO\BaseballApi\ExternalGameData;
use App\DTO\BaseballApi\GameScheduleImportResult;
use App\Models\Game;
use App\Models\Stadium;
use App\Models\Team;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use Throwable;

class GameScheduleImportService
{
    public function __construct(
        private readonly BaseballApiInterface $baseballApi,
        private readonly BaseballApiGameMapper $mapper,
    ) {}

    /**
     * @param  array<string, mixed>  $query
     */
    public function import(array $query = []): GameScheduleImportResult
    {
        Log::info('Starting baseball game schedule import.', ['query' => $query]);

        $created = 0;
        $updated = 0;
        $skipped = 0;
        $errors = 0;

        $response = $this->baseballApi->getGames($query);
        $games = data_get($response->data, 'games');

        if (! is_array($games)) {
            Log::warning('Baseball game schedule import skipped because games payload is missing.');

            return new GameScheduleImportResult(created: 0, updated: 0, skipped: 0, errors: 1);
        }

        foreach ($games as $payload) {
            if (! is_array($payload)) {
                $errors++;
                Log::warning('Baseball game schedule import skipped malformed game payload.');

                continue;
            }

            try {
                $gameData = $this->mapper->fromArray($payload);
                $homeTeam = $this->findTeam($gameData->homeTeamExternalId, $gameData->homeTeamName);
                $awayTeam = $this->findTeam($gameData->awayTeamExternalId, $gameData->awayTeamName);
                $stadium = $this->findStadium($gameData->stadiumExternalId, $gameData->stadiumName);

                if (! $homeTeam) {
                    $skipped++;
                    $this->logSkip($gameData, 'home_team_not_found');

                    continue;
                }

                if (! $awayTeam) {
                    $skipped++;
                    $this->logSkip($gameData, 'away_team_not_found');

                    continue;
                }

                if ($homeTeam->is($awayTeam)) {
                    $skipped++;
                    $this->logSkip($gameData, 'same_home_and_away_team');

                    continue;
                }

                if (! $stadium) {
                    $skipped++;
                    $this->logSkip($gameData, 'stadium_not_found');

                    continue;
                }

                $result = DB::transaction(function () use ($gameData, $homeTeam, $awayTeam, $stadium): string {
                    $attributes = [
                        'home_team_id' => $homeTeam->id,
                        'away_team_id' => $awayTeam->id,
                        'stadium_id' => $stadium->id,
                        'scheduled_at' => $gameData->scheduledAt,
                        'status' => $gameData->status,
                        'home_score' => $gameData->homeScore,
                        'away_score' => $gameData->awayScore,
                        'result_updated_at' => $gameData->resultUpdatedAt,
                    ];

                    $game = Game::query()
                        ->where('external_id', $gameData->externalId)
                        ->first();

                    if ($game) {
                        $game->fill($attributes)->save();

                        return 'updated';
                    }

                    Game::query()->create([
                        'external_id' => $gameData->externalId,
                        ...$attributes,
                    ]);

                    return 'created';
                });

                if ($result === 'created') {
                    $created++;
                } else {
                    $updated++;
                }
            } catch (InvalidArgumentException $exception) {
                $errors++;
                Log::warning('Baseball game schedule import skipped invalid game payload.', [
                    'reason' => $exception->getMessage(),
                ]);
            } catch (Throwable $exception) {
                $errors++;
                report($exception);
                Log::error('Baseball game schedule import failed for one game.', [
                    'reason' => $exception->getMessage(),
                ]);
            }
        }

        $result = new GameScheduleImportResult(
            created: $created,
            updated: $updated,
            skipped: $skipped,
            errors: $errors,
        );

        Log::info('Finished baseball game schedule import.', [
            'created' => $result->created,
            'updated' => $result->updated,
            'skipped' => $result->skipped,
            'errors' => $result->errors,
        ]);

        return $result;
    }

    private function findTeam(?string $externalId, ?string $name): ?Team
    {
        if ($externalId) {
            $team = Team::query()->where('external_id', $externalId)->first();

            if ($team) {
                return $team;
            }
        }

        if ($name) {
            return Team::query()->where('name', $name)->first();
        }

        return null;
    }

    private function findStadium(?string $externalId, ?string $name): ?Stadium
    {
        if ($externalId) {
            $stadium = Stadium::query()->where('external_id', $externalId)->first();

            if ($stadium) {
                return $stadium;
            }
        }

        if ($name) {
            return Stadium::query()->where('name', $name)->first();
        }

        return null;
    }

    private function logSkip(ExternalGameData $gameData, string $reason): void
    {
        Log::warning('Baseball game schedule import skipped game.', [
            'external_id' => $gameData->externalId,
            'reason' => $reason,
        ]);
    }
}
