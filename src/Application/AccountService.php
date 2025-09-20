<?php

namespace App\Application;

use App\Domain\ValueObjects\CurrencyEnum;
use App\Domain\ValueObjects\Money;

final class AccountService
{
    public function createAccount(string $ownerId, CurrencyEnum $currency): void
    {
    }

    public function addCurrency(string $accountId, CurrencyEnum $currency): void
    {
    }

    public function disableCurrency(string $accountId, CurrencyEnum $currency): void
    {
    }

    public function setBaseCurrency(string $accountId, CurrencyEnum $currency): void
    {
    }

    public function getSupportedCurrencies(string $accountId): array
    {
        return [];
    }

    public function getBalance(string $accountId, CurrencyEnum $currency): Money
    {
        return new Money($currency, 0);
    }

    public function deposit(string $accountId, Money $money): void
    {
    }

    public function withdraw(string $accountId, Money $money): void
    {
    }
}