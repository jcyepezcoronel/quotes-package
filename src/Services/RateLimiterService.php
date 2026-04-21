<?php

namespace Jyepez\QuotesPackage\Services;
use Illuminate\Contracts\Cache\Repository as Cache;
use Jyepez\QuotesPackage\Exceptions\RateLimitExceededException;

class RateLimiterService
{
    public function __construct(
        private readonly Cache $cache,
        private readonly int $maxRequests,
        private readonly int $windowSeconds
    ) {}

    public function attempt(): void
    {
        $key = 'quotes_rate_limit';
        $current = $this->cache->get($key, 0);

        if ($current >= $this->maxRequests) {
            $ttl = $this->cache->getStore()->ttl ?? $this->windowSeconds;
            throw new RateLimitExceededException($this->windowSeconds);
        }

        $this->cache->put($key, $current + 1, $this->windowSeconds);
    }

    public function remainingRequests(): int
    {
        $current = $this->cache->get('quotes_rate_limit', 0);
        return max(0, $this->maxRequests - $current);
    }
}