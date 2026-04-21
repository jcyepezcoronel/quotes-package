<?php

namespace Jyepez\QuotesPackage\Contracts;

interface QuoteRepositoryInterface
{
    public function findById(int $id): ?array;
    public function random(): array;
    public function paginate(int $page, int $limit): array;
}