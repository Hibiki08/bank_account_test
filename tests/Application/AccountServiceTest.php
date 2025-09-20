<?php

namespace Tests\Application;

use App\Application\AccountService;
use App\Domain\Repositories\IAccountRepository;
use App\Domain\Services\AccountService as DomainAccountService;
use App\Domain\ValueObjects\CurrencyEnum;
use App\Domain\ValueObjects\Money;
use PHPUnit\Framework\TestCase;
use Tests\Repositories\InMemoryAccountRepository;

class AccountServiceTest extends TestCase
{
    private AccountService $accountService;
    private DomainAccountService $domainAccountService;
    private IAccountRepository $accountRepository;

    protected function setUp(): void
    {
        $this->accountRepository = new InMemoryAccountRepository();
        $this->domainAccountService = new DomainAccountService();

        $this->accountService = new AccountService(
            $this->domainAccountService,
            $this->accountRepository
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
        $this->assertEquals(CurrencyEnum::RUB, $rubBalance->currency);
        $this->assertEquals(1000, $rubBalance->amount);

        // Проверка балансов
        $this->assertEquals(50, $this->accountService->getBalance($accountId, CurrencyEnum::EUR)->amount);
        $this->assertEquals(40, $this->accountService->getBalance($accountId, CurrencyEnum::USD)->amount);

        // 3. Пополнение/списание
        $this->accountService->deposit($accountId, new Money(CurrencyEnum::RUB, 1000));
        $this->accountService->deposit($accountId, new Money(CurrencyEnum::EUR, 50));
        $this->accountService->withdraw($accountId, new Money(CurrencyEnum::USD, 10));

        // Проверка балансов после операций
        $this->assertEquals(2000, $this->accountService->getBalance($accountId, CurrencyEnum::RUB)->amount);
        $this->assertEquals(100, $this->accountService->getBalance($accountId, CurrencyEnum::EUR)->amount);
        $this->assertEquals(30, $this->accountService->getBalance($accountId, CurrencyEnum::USD)->amount);
    }
}