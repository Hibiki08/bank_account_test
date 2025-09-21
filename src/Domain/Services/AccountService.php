<?php

namespace App\Domain\Services;

use App\Domain\Entities\Account;
use App\Domain\Repositories\IExchangeRateRepository;
use App\Domain\ValueObjects\CurrencyEnum;
use App\Domain\ValueObjects\Money;

class AccountService
{
    private CurrencyConversionService $currencyConversionService;

    public function __construct(IExchangeRateRepository $exchangeRateRepository) 
    {
        $this->currencyConversionService = new CurrencyConversionService($exchangeRateRepository);
    }

    public function createAccount(string $ownerId): Account
    {
        return Account::createNew($ownerId);
    }

    public function getBalance(Account $account, ?CurrencyEnum $currency = null): Money
    {
        if ($currency !== null) {
            return $account->getBalance($currency);
        }

        $baseCurrency = $account->getBaseCurrency();

        if ($baseCurrency === null) {
            throw new \RuntimeException("Base currency is not set for this account.");
        }

        $supportedCurrencies = $account->getSupportedCurrencies();

        if (empty($supportedCurrencies)) {
            throw new \RuntimeException("No supported currencies in this account.");
        }

        $sum = 0.0;
        foreach ($supportedCurrencies as $acCurrency) {
            if ($acCurrency === $account->getBaseCurrency()) {
                $sum += (float)$account->getBalance($acCurrency)->amount;
            } else {
                $rate = $this->currencyConversionService->getRate($acCurrency, $account->getBaseCurrency());
                if ($rate === null) {
                    throw new \RuntimeException("No exchange rate from {$acCurrency->value} to {$account->getBaseCurrency()->value}.");
                }
                $convertedAmount = $this->currencyConversionService->convert($account->getBalance($acCurrency)->amount, $rate);
                $sum += (float)$convertedAmount;
            }
        }

        return new Money($baseCurrency, number_format($sum, 2, '.', ''));
    }

    public function deposit(Account $account, Money $money): void
    {
        if ($money->currency === $account->getBaseCurrency()) {
            $account->deposit($money);
            return;
        }

        $amount = $this->currencyConversionService->convert(
            $money->amount,
            $this->currencyConversionService->getRate($money->currency, $account->getBaseCurrency())
        );

        $newMoney = new Money($money->currency, $amount);
        $account->deposit($newMoney);
    }

    public function withdraw(Account $account, Money $money): void
    {
        if ($money->currency === $account->getBaseCurrency()) {
            $account->withdraw($money);
            return;
        }

        $amount = $this->currencyConversionService->convert(
            $money->amount,
            $this->currencyConversionService->getRate($money->currency, $account->getBaseCurrency())
        );

        $newMoney = new Money($money->currency, $amount);
        $account->withdraw($newMoney);
    }

    public function disableCurrency(Account $account, CurrencyEnum $currency): void
    {
        if ($account->getBaseCurrency() === $currency) {
            throw new \InvalidArgumentException("Cannot disable the base currency of the account.");
        }
        
        $disabledMoney = $account->getBalance($currency);
        $amount = $this->currencyConversionService->convert(
            $disabledMoney->amount,
            $this->currencyConversionService->getRate($currency, $account->getBaseCurrency())
        );
        $account->disableCurrency($currency);
        $this->deposit($account, new Money($account->getBaseCurrency(), $amount));
    }
}