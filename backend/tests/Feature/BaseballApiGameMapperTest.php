<?php

namespace Tests\Feature;

use App\Enums\GameStatus;
use App\Services\GameSchedule\BaseballApiGameMapper;
use Tests\TestCase;

class BaseballApiGameMapperTest extends TestCase
{
    public function test_external_game_payload_is_mapped_to_internal_dto(): void
    {
        $game = (new BaseballApiGameMapper)->fromArray([
            'external_id' => 'api-game-1',
            'home_team' => [
                'external_id' => 'api-team-home',
                'name' => '読売ジャイアンツ',
            ],
            'away_team' => [
                'external_id' => 'api-team-away',
                'name' => '阪神タイガース',
            ],
            'stadium' => [
                'external_id' => 'api-stadium-1',
                'name' => '東京ドーム',
            ],
            'scheduled_at' => '2026-03-27T18:00:00+09:00',
            'status' => 'final',
            'score' => [
                'home' => '4',
                'away' => 2,
            ],
            'result_updated_at' => '2026-03-27T21:15:00+09:00',
        ]);

        $this->assertSame('api-game-1', $game->externalId);
        $this->assertSame('api-team-home', $game->homeTeamExternalId);
        $this->assertSame('読売ジャイアンツ', $game->homeTeamName);
        $this->assertSame('api-team-away', $game->awayTeamExternalId);
        $this->assertSame('阪神タイガース', $game->awayTeamName);
        $this->assertSame('api-stadium-1', $game->stadiumExternalId);
        $this->assertSame('東京ドーム', $game->stadiumName);
        $this->assertSame('2026-03-27T09:00:00+00:00', $game->scheduledAt->toIso8601String());
        $this->assertSame(GameStatus::Finished, $game->status);
        $this->assertSame(4, $game->homeScore);
        $this->assertSame(2, $game->awayScore);
        $this->assertSame('2026-03-27T12:15:00+00:00', $game->resultUpdatedAt?->toIso8601String());
    }

    public function test_external_statuses_are_mapped_to_game_status_enum(): void
    {
        $mapper = new BaseballApiGameMapper;

        $this->assertSame(GameStatus::Scheduled, $this->mappedStatus($mapper, 'upcoming'));
        $this->assertSame(GameStatus::Live, $this->mappedStatus($mapper, 'in_progress'));
        $this->assertSame(GameStatus::Finished, $this->mappedStatus($mapper, 'completed'));
        $this->assertSame(GameStatus::Postponed, $this->mappedStatus($mapper, 'postponed'));
        $this->assertSame(GameStatus::Cancelled, $this->mappedStatus($mapper, 'canceled'));
    }

    private function mappedStatus(BaseballApiGameMapper $mapper, string $status): GameStatus
    {
        return $mapper->fromArray([
            'external_id' => "api-game-{$status}",
            'home_team_name' => '読売ジャイアンツ',
            'away_team_name' => '阪神タイガース',
            'stadium_name' => '東京ドーム',
            'scheduled_at' => '2026-03-27T18:00:00+09:00',
            'status' => $status,
        ])->status;
    }
}
