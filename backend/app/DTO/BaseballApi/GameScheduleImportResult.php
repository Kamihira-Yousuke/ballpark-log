<?php

namespace App\DTO\BaseballApi;

final readonly class GameScheduleImportResult
{
    public function __construct(
        public int $created,
        public int $updated,
        public int $skipped,
        public int $errors,
    ) {}

    public function totalProcessed(): int
    {
        return $this->created + $this->updated + $this->skipped + $this->errors;
    }
}
