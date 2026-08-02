<?php

namespace App\Services\BaseballApi;

use App\Contracts\BaseballApiInterface;
use App\DTO\BaseballApi\BaseballApiResponse;
use App\Exceptions\BaseballApiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class BaseballApiClient implements BaseballApiInterface
{
    public function getGames(array $query = []): BaseballApiResponse
    {
        return $this->get('/games', $query);
    }

    public function getGame(string $externalId): BaseballApiResponse
    {
        return $this->get('/games/'.rawurlencode($externalId));
    }

    public function getTeams(): BaseballApiResponse
    {
        return $this->get('/teams');
    }

    public function getStandings(array $query = []): BaseballApiResponse
    {
        return $this->get('/standings', $query);
    }

    /**
     * @param  array<string, mixed>  $query
     */
    private function get(string $path, array $query = []): BaseballApiResponse
    {
        try {
            $response = Http::baseUrl((string) config('baseball-api.base_url'))
                ->acceptJson()
                ->withHeaders($this->headers())
                ->timeout((int) config('baseball-api.timeout'))
                ->retry(
                    (int) config('baseball-api.retry.times'),
                    (int) config('baseball-api.retry.sleep_milliseconds'),
                    throw: false,
                )
                ->get($path, $query);
        } catch (ConnectionException $exception) {
            throw BaseballApiException::fromConnectionException($exception, $path);
        }

        if ($response->failed()) {
            throw BaseballApiException::fromResponse($response, $path);
        }

        $data = $response->json();

        return new BaseballApiResponse(
            data: is_array($data) ? $data : [],
            status: $response->status(),
        );
    }

    /**
     * @return array<string, string>
     */
    private function headers(): array
    {
        $headers = [
            'User-Agent' => 'Ballpark Log',
        ];

        $apiKey = config('baseball-api.api_key');
        $apiKeyHeader = config('baseball-api.api_key_header');

        if (is_string($apiKey) && $apiKey !== '' && is_string($apiKeyHeader) && $apiKeyHeader !== '') {
            $headers[$apiKeyHeader] = $apiKey;
        }

        return $headers;
    }
}
