<?php

use Jyepez\QuotesPackage\Services\RateLimiterService;
use Jyepez\QuotesPackage\Exceptions\RateLimitExceededException;
use Illuminate\Cache\ArrayStore;
use Illuminate\Cache\Repository;

beforeEach(function () {
    $this->cache = new Repository(new ArrayStore());
});

it('allows requests within the limit', function () {
    $rateLimiter = new RateLimiterService(
        cache: $this->cache,
        maxRequests: 3,
        windowSeconds: 60
    );

    $rateLimiter->attempt();
    $rateLimiter->attempt();
    $rateLimiter->attempt();

    expect($rateLimiter->remainingRequests())->toBe(0);
});

it('throws exception when rate limit is exceeded', function () {
    $rateLimiter = new RateLimiterService(
        cache: $this->cache,
        maxRequests: 2,
        windowSeconds: 60
    );

    $rateLimiter->attempt();
    $rateLimiter->attempt();

    expect(fn() => $rateLimiter->attempt())
        ->toThrow(RateLimitExceededException::class);
});

it('exception contains retry after seconds', function () {
    $rateLimiter = new RateLimiterService(
        cache: $this->cache,
        maxRequests: 1,
        windowSeconds: 30
    );

    $rateLimiter->attempt();

    try {
        $rateLimiter->attempt();
    } catch (RateLimitExceededException $e) {
        expect($e->getRetryAfter())->toBe(30);
    }
});