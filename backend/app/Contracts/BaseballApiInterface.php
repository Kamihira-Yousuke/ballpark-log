<?php

namespace App\Contracts;

use App\DTO\BaseballApi\BaseballApiResponse;

interface BaseballApiInterface
{
    /**
     * @param  array<string, mixed>  $query
     */
    public function getGames(array $query = []): BaseballApiResponse;

    public function getGame(string $externalId): BaseballApiResponse;

    public function getTeams(): BaseballApiResponse;

    /**
     * @param  array<string, mixed>  $query
     */
    public function getStandings(array $query = []): BaseballApiResponse;
}
