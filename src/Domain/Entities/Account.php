<?php

namespace App\Domain\Entities;

use App\Domain\ValueObjects\CurrencyEnum;

final class Account
{
    private array $supportedCurrencies = [];
    /** @var array<string, Money> */
    private array $balances = [];

    public function __construct(
        private string $accountId, 
        private CurrencyEnum $baseCurrency
    ) {}

    public function addCurrency(CurrencyEnum $currency): void
    {
    }

    public function disableCurrency(CurrencyEnum $currency): void
    {
    }

    public function getSupportedCurrencies(): array
    {
        return $this->supportedCurrencies;
    }

    public function setBaseCurrency(CurrencyEnum $currency): void
    {
        $this->baseCurrency = $currency;
    }

    public function getBaseCurrency(): CurrencyEnum
    {
        return $this->baseCurrency;
    }

    public function deposit(CurrencyEnum $currency, float $amount): void
    {
    }

    public function withdraw(CurrencyEnum $currency, float $amount): void
    {
    }

    public function getBalance(CurrencyEnum $currency): float
    {
        return 0.0;
    }
}
