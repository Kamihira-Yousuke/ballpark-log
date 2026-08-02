<?php

namespace App\Exceptions;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use RuntimeException;

class BaseballApiException extends RuntimeException
{
    public static function fromResponse(Response $response, string $path): self
    {
        return new self(sprintf(
            'Baseball API request to [%s] failed with HTTP status [%d].',
            $path,
            $response->status(),
        ));
    }

    public static function fromConnectionException(ConnectionException $exception, string $path): self
    {
        return new self(
            sprintf('Baseball API request to [%s] failed before receiving a response.', $path),
            previous: $exception,
        );
    }
}
