<?php

namespace App\Services\BaseballApi;

use App\Contracts\BaseballApiInterface;
use App\DTO\BaseballApi\BaseballApiResponse;

class FakeBaseballApiClient implements BaseballApiInterface
{
    public function getGames(array $query = []): BaseballApiResponse
    {
        return new BaseballApiResponse([
            'games' => [
                [
                    'external_id' => 'fake-game-1',
                    'home_team' => '読売ジャイアンツ',
                    'away_team' => '阪神タイガース',
                    'scheduled_at' => '2026-03-27T18:00:00+09:00',
                    'status' => 'scheduled',
                ],
            ],
            'query' => $query,
        ], 200);
    }

    public function getGame(string $externalId): BaseballApiResponse
    {
        return new BaseballApiResponse([
            'game' => [
                'external_id' => $externalId,
                'home_team' => '読売ジャイアンツ',
                'away_team' => '阪神タイガース',
                'scheduled_at' => '2026-03-27T18:00:00+09:00',
                'status' => 'scheduled',
            ],
        ], 200);
    }

    public function getTeams(): BaseballApiResponse
    {
        return new BaseballApiResponse([
            'teams' => [
                ['external_id' => 'fake-team-giants', 'name' => '読売ジャイアンツ'],
                ['external_id' => 'fake-team-tigers', 'name' => '阪神タイガース'],
            ],
        ], 200);
    }

    public function getStandings(array $query = []): BaseballApiResponse
    {
        return new BaseballApiResponse([
            'standings' => [
                ['team' => '読売ジャイアンツ', 'wins' => 0, 'losses' => 0, 'ties' => 0],
            ],
            'query' => $query,
        ], 200);
    }
}
