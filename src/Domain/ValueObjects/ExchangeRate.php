<?php

namespace App\Domain\ValueObjects;

final class ExchangeRate
{
    public function __construct(
        public CurrencyEnum $fromCurrency,
        public CurrencyEnum $toCurrency,
        public float $rate
    ) {}
}