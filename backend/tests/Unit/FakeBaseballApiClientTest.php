<?php

namespace Tests\Unit;

use App\Services\BaseballApi\FakeBaseballApiClient;
use PHPUnit\Framework\TestCase;

class FakeBaseballApiClientTest extends TestCase
{
    public function test_fake_client_returns_dummy_data(): void
    {
        $client = new FakeBaseballApiClient;

        $games = $client->getGames(['date' => '2026-03-27']);
        $game = $client->getGame('fake-game-1');
        $teams = $client->getTeams();
        $standings = $client->getStandings(['league' => 'central']);

        $this->assertSame(200, $games->status);
        $this->assertSame('fake-game-1', $games->data['games'][0]['external_id']);
        $this->assertSame('東京ドーム', $games->data['games'][0]['stadium']['name']);
        $this->assertSame('fake-game-update', $games->data['games'][1]['external_id']);
        $this->assertSame('未登録チーム', $games->data['games'][2]['home_team']['name']);
        $this->assertSame(['date' => '2026-03-27'], $games->data['query']);
        $this->assertSame('fake-game-1', $game->data['game']['external_id']);
        $this->assertSame('読売ジャイアンツ', $teams->data['teams'][0]['name']);
        $this->assertSame(['league' => 'central'], $standings->data['query']);
    }
}
