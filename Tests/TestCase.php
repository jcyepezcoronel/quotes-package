<?php

namespace Jyepez\QuotesPackage\Tests;
use Orchestra\Testbench\TestCase as BaseTestCase;
use Jyepez\QuotesPackage\QuotesServiceProvider;

class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [QuotesServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('quotes.apiUrl', 'https://dummyjson.com');
        $app['config']->set('quotes.rateLimit.maxRequests', 10);
        $app['config']->set('quotes.rateLimit.windowSeconds', 60);
        $app['config']->set('quotes.cache.key', 'quotes_store');
        $app['config']->set('quotes.cache.ttl', 3600);
    }
}