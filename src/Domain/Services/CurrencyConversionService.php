<?php

namespace App\Domain\Services;

use App\Domain\ValueObjects\CurrencyEnum;
use App\Domain\ValueObjects\ExchangeRate;

final class CurrencyConversionService
{
    /** @var array<string, ExchangeRate> */
    private array $exchangeRates = [];

    public function convert(float $amount, ExchangeRate $exchangeRate): float
    {
        return 0.0;
    }   

    public function setRate(ExchangeRate $exchangeRate): void
    {
        $key = $exchangeRate->fromCurrency->value . '_' . $exchangeRate->toCurrency->value;
        $this->exchangeRates[$key] = $exchangeRate;
    }

    public function getRate(CurrencyEnum $fromCurrency, CurrencyEnum $toCurrency): ?ExchangeRate
    {
        $key = $fromCurrency->value . '_' . $toCurrency->value;
        return $this->exchangeRates[$key] ?? null;
    }
}