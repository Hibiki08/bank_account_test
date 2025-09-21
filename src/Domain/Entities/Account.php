<?php

namespace App\Domain\Entities;

use App\Domain\ValueObjects\CurrencyEnum;
use App\Domain\ValueObjects\Money;

class Account
{
    private ?CurrencyEnum $baseCurrency = null;
    private array $supportedCurrencies = [];
    /** @var array<CurrencyEnum, Money> */
    private array $balances = [];

    public function __construct(
        private string $accountId, 
        private string $ownerId
    ) {}

    public function getId(): string
    {
        return $this->accountId;
    }

    public function addCurrency(CurrencyEnum $currency): void
    {
        if (!isset($this->supportedCurrencies[$currency->value])) {
            $this->supportedCurrencies[$currency->value] = $currency;
        }
    }

    public function disableCurrency(CurrencyEnum $currency): void
    {
        if ($this->baseCurrency === $currency) {
            throw new \InvalidArgumentException("Cannot disable the base currency of the account.");
        }
        
        unset($this->supportedCurrencies[$currency->value]);
    }

    public function getSupportedCurrencies(): array
    {
        return $this->supportedCurrencies;
    }

    public function setBaseCurrency(CurrencyEnum $currency): void
    {
        if (!in_array($currency, $this->supportedCurrencies, true)) {
            throw new \InvalidArgumentException("Currency {$currency->value} is not supported by this account.");
        }

        $this->baseCurrency = $currency;
    }

    public function getBaseCurrency(): ?CurrencyEnum
    {
        return $this->baseCurrency;
    }

    public function deposit(Money $money): void
    {
        if (!in_array($money->currency, $this->supportedCurrencies, true)) {
            throw new \InvalidArgumentException("Currency {$money->currency->value} is not supported by this account.");
        }

        if (!isset($this->balances[$money->currency->value])) {
            $this->balances[$money->currency->value] = new Money($money->currency, 0.0);
        }

        $this->balances[$money->currency->value] = new Money(
            $money->currency,
            $money->amount + $this->balances[$money->currency->value]->amount
        );
    }

    public function withdraw(Money $money): void
    {
        if (!in_array($money->currency, $this->supportedCurrencies, true)) {
            throw new \InvalidArgumentException("Currency {$money->currency->value} is not supported by this account.");
        }

        if (!isset($this->balances[$money->currency->value]) || $this->balances[$money->currency->value]->amount < $money->amount) {
            throw new \RuntimeException("Insufficient funds in currency {$money->currency->value}.");
        }

        $this->balances[$money->currency->value] = new Money(
            $money->currency,
            $this->balances[$money->currency->value]->amount - $money->amount
        );
    }

    public function getBalance(CurrencyEnum $currency): Money
    {
        if (!in_array($currency, $this->supportedCurrencies, true)) {
            throw new \InvalidArgumentException("Currency {$currency->value} is not supported by this account.");
        }

        return $this->balances[$currency->value] ?? new Money($currency, 0.0);
    }

    public static function createNew(string $ownerId): self
    {
        $account = new self(uniqid(), $ownerId);
        $account->addCurrency(CurrencyEnum::RUB);
        $account->setBaseCurrency(CurrencyEnum::RUB);
        return $account;
    }
}
