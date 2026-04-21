<?php

namespace Jyepez\QuotesPackage\Exceptions;
use RuntimeException;

class RateLimitExceededException extends RuntimeException
{
    public function __construct(
        private readonly int $retryAfterSeconds
    ) {
        parent::__construct(
            "Limit exceeded. Retry after {$retryAfterSeconds} seconds"
        );
    }

    public function getRetryAfter(): int
    {
        return $this->retryAfterSeconds;
    }
}