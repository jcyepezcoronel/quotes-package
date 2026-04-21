<?php

namespace Jyepez\QuotesPackage\Services;
use Jyepez\QuotesPackage\Contracts\QuoteRepositoryInterface;

class QuoteService implements QuoteRepositoryInterface
{
    public function __construct(private QuoteApiService $api, private RateLimiterService $rateLimiter, private CacheService $cache)
    {}

    public function findById(int $id): ?array
    {
        $quotes = $this->cache->getQuotes();
        $found = $this->cache->binarySearch($quotes, $id);

        if ($found !== null) {
            return $found;
        }

        $this->rateLimiter->attempt();
        $quote = $this->api->fetchById($id);

        $quotes = $this->cache->insertSorted($quotes, $quote);
        $this->cache->saveQuotes($quotes);

        return $quote;
    }

    public function random(): array
    {
        $this->rateLimiter->attempt();
        return $this->api->fetchRandom();
    }

    public function paginate(int $page = 1, int $limit = 10): array
    {
        $this->rateLimiter->attempt();
        return $this->api->fetchPaginated($page, $limit);
    }
}