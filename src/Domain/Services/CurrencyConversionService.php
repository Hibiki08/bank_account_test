<?php

namespace App\Domain\Services;

use App\Domain\ValueObjects\ExchangeRate;

final class CurrencyConversionService
{
    public function convert(float $amount, ExchangeRate $exchangeRate): float
    {
        return 0.0;
    }   
}