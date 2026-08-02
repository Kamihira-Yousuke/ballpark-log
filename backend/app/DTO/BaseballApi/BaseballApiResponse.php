<?php

namespace App\DTO\BaseballApi;

final readonly class BaseballApiResponse
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function __construct(
        public array $data,
        public int $status,
    ) {}
}
