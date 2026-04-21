<?php

namespace Jyepez\QuotesPackage\Facades;

use Illuminate\Support\Facades\Facade;

class Quotes extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'quotes';
    }
}