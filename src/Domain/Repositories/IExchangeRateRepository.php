<?php

namespace App\Domain\Repositories;

use App\Domain\ValueObjects\CurrencyEnum;
use App\Domain\ValueObjects\ExchangeRate;

interface IExchangeRateRepository
{
    public function getRate(CurrencyEnum $fromCurrency, CurrencyEnum $toCurrency): ?ExchangeRate;
    public function save(ExchangeRate $exchangeRate): void;
}