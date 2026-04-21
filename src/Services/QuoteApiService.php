<?php

namespace Jyepez\QuotesPackage\Services;
use Illuminate\Http\Client\Factory as HttpClient;
use Illuminate\Http\Client\RequestException;
use RuntimeException;

class QuoteApiService
{
    public function __construct(private HttpClient $http, private string $baseUrl)
    {}

    public function fetchById(int $id): array
    {
        $response = $this->http->get("{$this->baseUrl}/quotes/{$id}");

        if ($response->failed()) {
            throw new RuntimeException("Failed to fetch quote");
        }

        return $response->json();
    }

    public function fetchRandom(): array
    {
        $response = $this->http->get("{$this->baseUrl}/quotes/random");

        if ($response->failed()) {
            throw new RuntimeException("Failed to fetch random quote");
        }

        return $response->json();
    }

    public function fetchPaginated(int $page, int $limit): array
    {
        $skip = ($page - 1) * $limit;

        $response = $this->http->get("{$this->baseUrl}/quotes", [
            'limit' => $limit,
            'skip'  => $skip,
        ]);

        if ($response->failed()) {
            throw new RuntimeException("Failed to fetch quotes");
        }

        return $response->json();
    }
}