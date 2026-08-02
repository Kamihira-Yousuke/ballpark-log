<?php

namespace App\DTO\BaseballApi;

use App\Enums\GameStatus;
use Carbon\CarbonImmutable;

final readonly class ExternalGameData
{
    public function __construct(
        public string $externalId,
        public ?string $homeTeamExternalId,
        public ?string $homeTeamName,
        public ?string $awayTeamExternalId,
        public ?string $awayTeamName,
        public ?string $stadiumExternalId,
        public ?string $stadiumName,
        public CarbonImmutable $scheduledAt,
        public GameStatus $status,
        public ?int $homeScore = null,
        public ?int $awayScore = null,
        public ?CarbonImmutable $resultUpdatedAt = null,
    ) {}
}
