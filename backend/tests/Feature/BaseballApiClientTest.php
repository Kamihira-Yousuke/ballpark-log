<?php

namespace Tests\Feature;

use App\Contracts\BaseballApiInterface;
use App\Exceptions\BaseballApiException;
use App\Services\BaseballApi\BaseballApiClient;
use App\Services\BaseballApi\FakeBaseballApiClient;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BaseballApiClientTest extends TestCase
{
    public function test_baseball_api_config_is_loaded(): void
    {
        $this->assertSame('http', config('baseball-api.driver'));
        $this->assertSame('https://example.com/baseball-api', config('baseball-api.base_url'));
        $this->assertSame('X-API-Key', config('baseball-api.api_key_header'));
        $this->assertSame(10, config('baseball-api.timeout'));
        $this->assertSame(2, config('baseball-api.retry.times'));
        $this->assertSame(100, config('baseball-api.retry.sleep_milliseconds'));
    }

    public function test_http_client_requests_games_with_configured_headers(): void
    {
        config()->set('baseball-api.base_url', 'https://baseball.example.test/v1');
        config()->set('baseball-api.api_key', 'secret-api-key');
        config()->set('baseball-api.api_key_header', 'X-Test-Api-Key');

        Http::fake([
            'https://baseball.example.test/v1/games*' => Http::response([
                'games' => [
                    ['external_id' => 'game-1'],
                ],
            ], 200),
        ]);

        $response = (new BaseballApiClient)->getGames(['date' => '2026-03-27']);

        $this->assertSame(200, $response->status);
        $this->assertSame('game-1', $response->data['games'][0]['external_id']);

        Http::assertSent(function (Request $request): bool {
            return $request->url() === 'https://baseball.example.test/v1/games?date=2026-03-27'
                && $request->hasHeader('Accept', 'application/json')
                && $request->hasHeader('User-Agent', 'Ballpark Log')
                && $request->hasHeader('X-Test-Api-Key', 'secret-api-key');
        });
    }

    public function test_http_client_wraps_failed_responses_in_common_exception(): void
    {
        config()->set('baseball-api.base_url', 'https://baseball.example.test/v1');

        Http::fake([
            'https://baseball.example.test/v1/teams' => Http::response(['message' => 'Server error'], 500),
        ]);

        $this->expectException(BaseballApiException::class);
        $this->expectExceptionMessage('Baseball API request to [/teams] failed with HTTP status [500].');

        (new BaseballApiClient)->getTeams();
    }

    public function test_di_resolves_http_client_by_default(): void
    {
        config()->set('baseball-api.driver', 'http');

        $this->assertInstanceOf(BaseballApiClient::class, $this->app->make(BaseballApiInterface::class));
    }

    public function test_di_can_resolve_fake_client(): void
    {
        config()->set('baseball-api.driver', 'fake');

        $this->assertInstanceOf(FakeBaseballApiClient::class, $this->app->make(BaseballApiInterface::class));
    }
}
