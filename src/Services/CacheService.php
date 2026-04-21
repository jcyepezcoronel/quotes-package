<?php

namespace Jyepez\QuotesPackage\Services;

use Illuminate\Contracts\Cache\Repository as Cache;

class CacheService
{
    private const IS_HYDRATED = 'is_hydrated';

    public function __construct(private Cache $cache, private string $cacheKey, private int $cacheTtl) 
    {}

    public function getQuotes(): array
    {
        $default = [
            'is_hydrated' => false,
            'quotes' => [],
        ];

        $data = $this->cache->get($this->cacheKey, $default);

        if (isset($data['quotes'])) {
            return $data['quotes'];
        }

        return [];
    }

    public function saveQuotes(array $quotes): void
    {
        usort($quotes, function($a, $b) {
            if ($a['id'] === $b['id']) return 0;
            return $a['id'] < $b['id'] ? -1 : 1;
        });

        $dataToStore = [
            'is_hydrated' => true,
            'quotes' => $quotes,
        ];

        $this->cache->put($this->cacheKey, $dataToStore, $this->cacheTtl);
    }

    public function binarySearch(array $quotes, int $targetId): ?array
    {

        $low = 0;
        $high = count($quotes) - 1;

        while ($low <= $high) {
            $mid = intdiv($low + $high, 2);
            $midId = $quotes[$mid]['id'];

            if ($midId === $targetId) {
                return $quotes[$mid];
            }

            if ($midId < $targetId) {
                $low = $mid + 1;
            } else {
                $high = $mid - 1;
            }
        }

        return null;
    }

    public function insertSorted(array $quotes, array $newQuote): array
    {
        $quotes[] = $newQuote;
        usort($quotes, function($a, $b) {
            if ($a['id'] === $b['id']) return 0;
            return $a['id'] < $b['id'] ? -1 : 1;
        });
        return $quotes;
    }
}