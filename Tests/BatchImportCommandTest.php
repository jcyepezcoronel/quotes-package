<?php

use Jyepez\QuotesPackage\Contracts\QuoteRepositoryInterface;
use Jyepez\QuotesPackage\Exceptions\RateLimitExceededException;

it('imports the requested number of unique quotes', function () {

    $mockService = Mockery::mock(QuoteRepositoryInterface::class);

    $mockService->shouldReceive('random')
        ->times(3)
        ->andReturn(
            ['id' => 1, 'quote' => 'Quote 1', 'author' => 'Author 1'],
            ['id' => 2, 'quote' => 'Quote 2', 'author' => 'Author 2'],
            ['id' => 3, 'quote' => 'Quote 3', 'author' => 'Author 3'],
        );

    $this->app->instance(QuoteRepositoryInterface::class, $mockService);

    $this->artisan('quotes:batch-import', ['count' => 3])
        ->expectsOutputToContain('1/3')
        ->expectsOutputToContain('2/3')
        ->expectsOutputToContain('3/3')
        ->assertExitCode(0);
});

it('retries after rate limit exception', function () {
    $mockService = Mockery::mock(QuoteRepositoryInterface::class);

    $mockService->shouldReceive('random')->once()->andThrow(new RateLimitExceededException(1));

    $mockService->shouldReceive('random')
        ->twice()
        ->andReturn(
            ['id' => 1, 'quote' => 'Quote 1', 'author' => 'Author 1'],
            ['id' => 2, 'quote' => 'Quote 2', 'author' => 'Author 2'],
        );

    $this->app->instance(QuoteRepositoryInterface::class, $mockService);

    $this->artisan('quotes:batch-import', ['count' => 2])
        ->expectsOutputToContain('Rate limit')
        ->assertExitCode(0);
});