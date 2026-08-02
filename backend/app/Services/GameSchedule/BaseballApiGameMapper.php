<?php

namespace App\Services\GameSchedule;

use App\DTO\BaseballApi\ExternalGameData;
use App\Enums\GameStatus;
use Carbon\CarbonImmutable;
use InvalidArgumentException;

class BaseballApiGameMapper
{
    /**
     * @param  array<string, mixed>  $payload
     */
    public function fromArray(array $payload): ExternalGameData
    {
        return new ExternalGameData(
            externalId: $this->requiredString($payload, ['external_id', 'id'], 'external_id'),
            homeTeamExternalId: $this->optionalString($payload, ['home_team.external_id', 'home_team.id', 'home_team_external_id']),
            homeTeamName: $this->optionalString($payload, ['home_team.name', 'home_team_name']),
            awayTeamExternalId: $this->optionalString($payload, ['away_team.external_id', 'away_team.id', 'away_team_external_id']),
            awayTeamName: $this->optionalString($payload, ['away_team.name', 'away_team_name']),
            stadiumExternalId: $this->optionalString($payload, ['stadium.external_id', 'stadium.id', 'stadium_external_id']),
            stadiumName: $this->optionalString($payload, ['stadium.name', 'stadium_name']),
            scheduledAt: $this->dateTime($this->requiredString($payload, ['scheduled_at', 'start_time'], 'scheduled_at')),
            status: $this->status($this->requiredString($payload, ['status'], 'status')),
            homeScore: $this->optionalInt($payload, ['home_score', 'score.home']),
            awayScore: $this->optionalInt($payload, ['away_score', 'score.away']),
            resultUpdatedAt: $this->optionalDateTime($payload, ['result_updated_at', 'updated_at']),
        );
    }

    private function status(string $status): GameStatus
    {
        return match (strtolower($status)) {
            'scheduled', 'pre_game', 'upcoming' => GameStatus::Scheduled,
            'live', 'in_progress' => GameStatus::Live,
            'finished', 'final', 'completed' => GameStatus::Finished,
            'postponed' => GameStatus::Postponed,
            'cancelled', 'canceled' => GameStatus::Cancelled,
            default => throw new InvalidArgumentException("Unsupported game status [{$status}]."),
        };
    }

    private function dateTime(string $value): CarbonImmutable
    {
        return CarbonImmutable::parse($value)->setTimezone((string) config('app.timezone'));
    }

    /**
     * @param  array<string, mixed>  $payload
     * @param  list<string>  $keys
     */
    private function optionalDateTime(array $payload, array $keys): ?CarbonImmutable
    {
        $value = $this->optionalString($payload, $keys);

        return $value === null ? null : $this->dateTime($value);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @param  list<string>  $keys
     */
    private function requiredString(array $payload, array $keys, string $label): string
    {
        $value = $this->optionalString($payload, $keys);

        if ($value === null) {
            throw new InvalidArgumentException("Missing required game field [{$label}].");
        }

        return $value;
    }

    /**
     * @param  array<string, mixed>  $payload
     * @param  list<string>  $keys
     */
    private function optionalString(array $payload, array $keys): ?string
    {
        foreach ($keys as $key) {
            $value = data_get($payload, $key);

            if (is_string($value) && $value !== '') {
                return $value;
            }

            if (is_int($value)) {
                return (string) $value;
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $payload
     * @param  list<string>  $keys
     */
    private function optionalInt(array $payload, array $keys): ?int
    {
        foreach ($keys as $key) {
            $value = data_get($payload, $key);

            if (is_int($value)) {
                return $value;
            }

            if (is_string($value) && $value !== '') {
                return (int) $value;
            }
        }

        return null;
    }
}
