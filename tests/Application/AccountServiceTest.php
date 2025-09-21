<?php

namespace Tests\Application;

use App\Application\AccountService;
use App\Domain\Repositories\IAccountRepository;
use App\Domain\Repositories\IExchangeRateRepository;
use App\Domain\Services\AccountService as DomainAccountService;
use App\Domain\Services\CurrencyConversionService;
use App\Domain\ValueObjects\CurrencyEnum;
use App\Domain\ValueObjects\ExchangeRate;
use App\Domain\ValueObjects\Money;
use PHPUnit\Framework\TestCase;
use Tests\Repositories\InMemoryAccountRepository;
use Tests\Repositories\InMemoryExchangeRateRepository;

class AccountServiceTest extends TestCase
{
    private AccountService $accountService;
    private CurrencyConversionService $currencyConversionService;

    protected function setUp(): void
    {
        $exchangeRateRepository = new InMemoryExchangeRateRepository();

        $this->accountService = new AccountService(
            new DomainAccountService($exchangeRateRepository),
            new InMemoryAccountRepository()
        );

        $this->currencyConversionService = new CurrencyConversionService(
            $exchangeRateRepository
        );
    }

    public function testScenario(): void
    {
        // 1. Создание счета и базовые операции
        // Открыть новый счет
        $account = $this->accountService->createAccount(uniqid());
        $accountId = $account->getId();

        // Добавить валюты
        $this->accountService->addCurrency($accountId, CurrencyEnum::RUB);
        $this->accountService->addCurrency($accountId, CurrencyEnum::EUR);
        $this->accountService->addCurrency($accountId, CurrencyEnum::USD);

        // Установить основную валюту RUB
        $this->accountService->setBaseCurrency($accountId, CurrencyEnum::RUB);

        // Проверка, что основная валюта установлены верно
        $this->assertEquals(CurrencyEnum::RUB->value, $this->accountService->getBaseCurrency($accountId)->value);
        // Список поддерживаемых валют
        $this->assertEqualsCanonicalizing(CurrencyEnum::cases(), $this->accountService->getSupportedCurrencies($accountId));

        // Пополнение
        $this->accountService->deposit($accountId, new Money(CurrencyEnum::RUB, 1000));
        $this->accountService->deposit($accountId, new Money(CurrencyEnum::EUR, 50));
        $this->accountService->deposit($accountId, new Money(CurrencyEnum::USD, 40));

        // 2. Получение балансов
        $rubBalance = $this->accountService->getBalance($accountId);
        $usdBalance = $this->accountService->getBalance($accountId, CurrencyEnum::USD);
        $eurBalance = $this->accountService->getBalance($accountId, CurrencyEnum::EUR);

        // Проверка балансов
        $this->assertEquals(CurrencyEnum::RUB, $rubBalance->currency);
        $this->assertEquals(CurrencyEnum::USD, $usdBalance->currency);
        $this->assertEquals(CurrencyEnum::EUR, $eurBalance->currency);

        // 3. Пополнение/списание
        $this->accountService->deposit($accountId, new Money(CurrencyEnum::RUB, 1000));
        $this->accountService->deposit($accountId, new Money(CurrencyEnum::EUR, 50));
        $this->accountService->withdraw($accountId, new Money(CurrencyEnum::USD, 10));

        // Проверка балансов после операций
        $this->assertEquals(2000.00, $this->accountService->getBalance($accountId, CurrencyEnum::RUB)->amount);
        $this->assertEquals(100.00, $this->accountService->getBalance($accountId, CurrencyEnum::EUR)->amount);
        $this->assertEquals(30.00, $this->accountService->getBalance($accountId, CurrencyEnum::USD)->amount);

        // 4. Установка курсов валют
        $this->currencyConversionService->setRate(new ExchangeRate(CurrencyEnum::EUR, CurrencyEnum::RUB, 150));
        $this->currencyConversionService->setRate(new ExchangeRate(CurrencyEnum::USD, CurrencyEnum::RUB, 100));

        // Проверка курсов
        $this->assertEquals(150, $this->currencyConversionService->getRate(CurrencyEnum::EUR, CurrencyEnum::RUB)->rate);
        $this->assertEquals(100, $this->currencyConversionService->getRate(CurrencyEnum::USD, CurrencyEnum::RUB)->rate);

        // 5. Баланс в рублях после изменения курса
        $balanceInRub = $this->accountService->getBalance($accountId);
        $this->assertEquals(20000.00, $balanceInRub->amount);

        // 6. Смена основной валюты на EUR
        $this->accountService->setBaseCurrency($accountId, CurrencyEnum::EUR);
        $balanceInEur = $this->accountService->getBalance($accountId);
        $this->assertEquals(143.33, $balanceInEur->amount);

        // 7. Конвертация RUB → EUR
        $this->accountService->withdraw($accountId, new Money(CurrencyEnum::RUB, 1000));
        $this->accountService->deposit($accountId, new Money(CurrencyEnum::RUB, 1000));
        $this->assertEquals(143.33, $this->accountService->getBalance($accountId)->amount);

        // 8. Смена курса EUR к RUB
        $this->currencyConversionService->setRate(new ExchangeRate(CurrencyEnum::EUR, CurrencyEnum::RUB, 120));

        // 9. Проверка, что баланс в EUR не изменился
        $balanceAfterRateChange = $this->accountService->getBalance($accountId, CurrencyEnum::EUR);
        $this->assertEquals(100, $balanceAfterRateChange->amount);

        // 10. Отключение валют EUR и USD с переводом на RUB
        $this->accountService->setBaseCurrency($accountId, CurrencyEnum::RUB);
        $this->accountService->disableCurrency($accountId, CurrencyEnum::EUR);
        $this->accountService->disableCurrency($accountId, CurrencyEnum::USD);

        // Список поддерживаемых валют
        $this->assertEqualsCanonicalizing([CurrencyEnum::RUB], $this->accountService->getSupportedCurrencies($accountId));

        $finalBalance = $this->accountService->getBalance($accountId);
        $this->assertEquals(17000, $finalBalance->amount);
    }
}