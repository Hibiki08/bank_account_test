<?php

namespace App\Domain\Services;

use App\Domain\Repositories\IExchangeRateRepository;
use App\Domain\ValueObjects\CurrencyEnum;
use App\Domain\ValueObjects\ExchangeRate;

final class CurrencyConversionService
{
    public function __construct(private IExchangeRateRepository $exchangeRateRepository) {}

    public function convert(float $amount, ExchangeRate $exchangeRate): float
    {
        return $amount * $exchangeRate->rate;
    }   

    public function setRate(ExchangeRate $exchangeRate): void
    {
        $this->exchangeRateRepository->save($exchangeRate);
    }

    public function getRate(CurrencyEnum $fromCurrency, CurrencyEnum $toCurrency): ?ExchangeRate
    {
        return $this->exchangeRateRepository->getRate($fromCurrency, $toCurrency);
    }
}