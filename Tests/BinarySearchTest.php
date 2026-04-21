<?php

use Jyepez\QuotesPackage\Services\CacheService;
use Illuminate\Contracts\Cache\Repository as Cache;

beforeEach(function () {
    $this->cacheMock = Mockery::mock(Cache::class);
    $this->cacheService = new CacheService(
        cache: $this->cacheMock,
        cacheKey: 'test_key',
        cacheTtl: 60
    );
});

it('finds a quote by id using binary search', function () {
    $quotes = [
        ['id' => 1, 'quote' => 'Quote 1', 'author' => 'Author 1'],
        ['id' => 3, 'quote' => 'Quote 3', 'author' => 'Author 3'],
        ['id' => 7, 'quote' => 'Quote 7', 'author' => 'Author 7'],
        ['id' => 12, 'quote' => 'Quote 12', 'author' => 'Author 12'],
        ['id' => 20, 'quote' => 'Quote 20', 'author' => 'Author 20'],
    ];

    $result = $this->cacheService->binarySearch($quotes, 7);

    expect($result)->toBe(['id' => 7, 'quote' => 'Quote 7', 'author' => 'Author 7']);
});

it('returns null when quote id does not exist', function () {
    $quotes = [
        ['id' => 1, 'quote' => 'Quote 1', 'author' => 'Author 1'],
        ['id' => 5, 'quote' => 'Quote 5', 'author' => 'Author 5'],
        ['id' => 10, 'quote' => 'Quote 10', 'author' => 'Author 10'],
    ];

    $result = $this->cacheService->binarySearch($quotes, 99);

    expect($result)->toBeNull();
});

it('finds the first element in the array', function () {
    $quotes = [
        ['id' => 1, 'quote' => 'Quote 1', 'author' => 'Author 1'],
        ['id' => 5, 'quote' => 'Quote 5', 'author' => 'Author 5'],
        ['id' => 10, 'quote' => 'Quote 10', 'author' => 'Author 10'],
    ];

    $result = $this->cacheService->binarySearch($quotes, 1);

    expect($result['id'])->toBe(1);
});

it('finds the last element in the array', function () {
    $quotes = [
        ['id' => 1, 'quote' => 'Quote 1', 'author' => 'Author 1'],
        ['id' => 5, 'quote' => 'Quote 5', 'author' => 'Author 5'],
        ['id' => 10, 'quote' => 'Quote 10', 'author' => 'Author 10'],
    ];

    $result = $this->cacheService->binarySearch($quotes, 10);

    expect($result['id'])->toBe(10);
});

it('returns null when array is empty', function () {
    $result = $this->cacheService->binarySearch([], 1);

    expect($result)->toBeNull();
});

it('inserts a new quote maintaining sorted order', function () {
    $quotes = [
        ['id' => 1, 'quote' => 'Quote 1', 'author' => 'Author 1'],
        ['id' => 10, 'quote' => 'Quote 10', 'author' => 'Author 10'],
        ['id' => 20, 'quote' => 'Quote 20', 'author' => 'Author 20'],
    ];

    $newQuote = ['id' => 5, 'quote' => 'Quote 5', 'author' => 'Author 5'];

    $result = $this->cacheService->insertSorted($quotes, $newQuote);

    expect($result[0]['id'])->toBe(1);
    expect($result[1]['id'])->toBe(5);
    expect($result[2]['id'])->toBe(10);
    expect($result[3]['id'])->toBe(20);
});