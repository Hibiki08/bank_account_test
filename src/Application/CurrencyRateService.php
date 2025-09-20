<?php

namespace App\Application;

use App\Domain\ValueObjects\CurrencyEnum;

final class CurrencyRateService
{
    public function setRate(CurrencyEnum $fromCurrency, CurrencyEnum $toCurrency, float $rate): void
    {
    }

    public function getRate(CurrencyEnum $fromCurrency, CurrencyEnum $toCurrency): float
    {
        return 1.0;
    }
}