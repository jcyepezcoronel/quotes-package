<?php

namespace Jyepez\QuotesPackage\Console\Commands;
use Illuminate\Console\Command;
use Jyepez\QuotesPackage\Contracts\QuoteRepositoryInterface;
use Jyepez\QuotesPackage\Exceptions\RateLimitExceededException;

class BatchImportQuotesCommand extends Command
{
    protected $signature = 'quotes:batch-import {count=10}';
    protected $description = 'Batch import quotes';

    public function handle(QuoteRepositoryInterface $service): void
    {

        $count = $this->argument('count');
        $this->info("Starting with {$count} quotes");

        $imported = [];

        while (count($imported) < $count) {
            try {

                $quote = $service->random();

                $alreadyImported = false;
                foreach ($imported as $existingQuote) {
                    if ($existingQuote['id'] === $quote['id']) {
                        $alreadyImported = true;
                        break;
                    }
                }

                if ($alreadyImported) {
                    continue;
                }
                $imported[] = $quote;

                $current = count($imported);
                $this->info("{$current}/{$count} quote: \"{$quote['quote']}\" {$quote['author']}");

            } catch (RateLimitExceededException $e) {

                $seconds = $e->getRetryAfter();
                $this->warn("Rate limit reached. Wait {$seconds} seconds");
                sleep($seconds);
                $this->info("Resuming import");
            }
        }

        $this->info("Successfully imported {$count}");
    }
}