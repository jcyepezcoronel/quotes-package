<?php

namespace Jyepez\QuotesPackage;
use Illuminate\Support\ServiceProvider;
use Illuminate\Http\Client\Factory as HttpClient;
use Jyepez\QuotesPackage\Services\RateLimiterService;
use Jyepez\QuotesPackage\Services\QuoteApiService;
use Jyepez\QuotesPackage\Services\QuoteService;
use Jyepez\QuotesPackage\Contracts\QuoteRepositoryInterface;
use Jyepez\QuotesPackage\Services\CacheService;

class QuotesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/quotes.php','quotes');

        $this->app->singleton(RateLimiterService::class, function ($app) {
            return new RateLimiterService(
                cache: $app->make('cache.store'),
                maxRequests: config('quotes.rateLimit.maxRequests'),
                windowSeconds: config('quotes.rateLimit.windowSeconds')
            );
        });

        $this->app->singleton(QuoteApiService::class, function ($app) {
            return new QuoteApiService(
                http: $app->make(HttpClient::class),
                baseUrl: config('quotes.apiUrl')
            );
        });

        $this->app->singleton(CacheService::class, function ($app) {
            return new CacheService(
                cache: $app->make('cache.store'),
                cacheKey: config('quotes.cache.key'),
                cacheTtl: config('quotes.cache.ttl')
            );
        });

        $this->app->singleton(QuoteRepositoryInterface::class, function ($app) {
            return new QuoteService(
                api: $app->make(QuoteApiService::class),
                rateLimiter: $app->make(RateLimiterService::class),
                cache: $app->make(CacheService::class)
            );
        });
    }

    public function boot(): void
    {
        $this->app->alias(QuoteRepositoryInterface::class, 'quotes');
        
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'quotes');
        $this->loadRoutesFrom(__DIR__.'/Http/routes.php');

        if ($this->app->runningInConsole()) {
            $this->publishes([__DIR__.'/../config/quotes.php' => config_path('quotes.php')], 'quotes-config');
            $this->publishes([__DIR__.'/../resources/dist' => public_path('vendor/quotes')], 'quotes-assets');
            $this->commands([Console\Commands\BatchImportQuotesCommand::class]);
        }
    }
}