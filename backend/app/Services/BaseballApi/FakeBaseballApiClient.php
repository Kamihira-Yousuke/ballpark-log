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
                    'home_team' => [
                        'external_id' => null,
                        'name' => '読売ジャイアンツ',
                    ],
                    'away_team' => [
                        'external_id' => null,
                        'name' => '阪神タイガース',
                    ],
                    'stadium' => [
                        'external_id' => null,
                        'name' => '東京ドーム',
                    ],
                    'scheduled_at' => '2026-03-27T18:00:00+09:00',
                    'status' => 'scheduled',
                    'home_score' => null,
                    'away_score' => null,
                    'result_updated_at' => null,
                ],
                [
                    'external_id' => 'fake-game-update',
                    'home_team' => [
                        'external_id' => null,
                        'name' => '横浜DeNAベイスターズ',
                    ],
                    'away_team' => [
                        'external_id' => null,
                        'name' => '広島東洋カープ',
                    ],
                    'stadium' => [
                        'external_id' => null,
                        'name' => '横浜スタジアム',
                    ],
                    'scheduled_at' => '2026-03-28T14:00:00+09:00',
                    'status' => 'live',
                    'home_score' => 3,
                    'away_score' => 1,
                    'result_updated_at' => '2026-03-28T15:30:00+09:00',
                ],
                [
                    'external_id' => 'fake-game-unknown-team',
                    'home_team' => [
                        'external_id' => null,
                        'name' => '未登録チーム',
                    ],
                    'away_team' => [
                        'external_id' => null,
                        'name' => '阪神タイガース',
                    ],
                    'stadium' => [
                        'external_id' => null,
                        'name' => '阪神甲子園球場',
                    ],
                    'scheduled_at' => '2026-03-29T14:00:00+09:00',
                    'status' => 'scheduled',
                ],
                [
                    'external_id' => 'fake-game-unknown-stadium',
                    'home_team' => [
                        'external_id' => null,
                        'name' => '中日ドラゴンズ',
                    ],
                    'away_team' => [
                        'external_id' => null,
                        'name' => '東京ヤクルトスワローズ',
                    ],
                    'stadium' => [
                        'external_id' => null,
                        'name' => '未登録球場',
                    ],
                    'scheduled_at' => '2026-03-30T18:00:00+09:00',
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
                'home_team' => [
                    'external_id' => null,
                    'name' => '読売ジャイアンツ',
                ],
                'away_team' => [
                    'external_id' => null,
                    'name' => '阪神タイガース',
                ],
                'stadium' => [
                    'external_id' => null,
                    'name' => '東京ドーム',
                ],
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
