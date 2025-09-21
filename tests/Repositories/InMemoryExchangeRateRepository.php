<?php

namespace Tests\Repositories;

use App\Domain\Repositories\IExchangeRateRepository;
use App\Domain\ValueObjects\CurrencyEnum;
use App\Domain\ValueObjects\ExchangeRate;

class InMemoryExchangeRateRepository implements IExchangeRateRepository
{
    /** @var array<string, ExchangeRate> */
    private array $storage = [];

    public function __construct()
    {
        $this->setDefaultRates();
    }

    public function getRate(CurrencyEnum $fromCurrency, CurrencyEnum $toCurrency): ?ExchangeRate
    {
        $key = $fromCurrency->value . '_' . $toCurrency->value;
        return $this->storage[$key] ?? null;
    }

    public function save(ExchangeRate $exchangeRate): void
    {
        if ($exchangeRate->rate <= 0) {
            throw new \InvalidArgumentException("Exchange rate must be positive.");
        }

        $key = $exchangeRate->fromCurrency->value . '_' . $exchangeRate->toCurrency->value;
        $this->storage[$key] = $exchangeRate;

        $revertedKey = $exchangeRate->toCurrency->value . '_' . $exchangeRate->fromCurrency->value;
        $this->storage[$revertedKey] = new ExchangeRate(
            $exchangeRate->toCurrency,
            $exchangeRate->fromCurrency,
            1 / $exchangeRate->rate
        );
    }
    
    private function setDefaultRates(): void
    {
        $this->save(new ExchangeRate(CurrencyEnum::EUR, CurrencyEnum::RUB, 80));
        $this->save(new ExchangeRate(CurrencyEnum::USD, CurrencyEnum::RUB, 70));
        $this->save(new ExchangeRate(CurrencyEnum::EUR, CurrencyEnum::USD, 1));
    }
}