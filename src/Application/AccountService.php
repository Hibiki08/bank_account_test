<?php

namespace App\Application;

use App\Domain\Entities\Account;
use App\Domain\Repositories\IAccountRepository;
use App\Domain\Services\AccountService as DomainAccountService;
use App\Domain\ValueObjects\CurrencyEnum;
use App\Domain\ValueObjects\Money;

final class AccountService
{
    public function __construct(
        private DomainAccountService $accountService,
        private IAccountRepository $accountRepository
    ) {}

    public function createAccount(string $ownerId): Account
    {
        $account = $this->accountService->createAccount($ownerId);
        $this->accountRepository->save($account);
        return $account;
    }

    public function addCurrency(string $accountId, CurrencyEnum $currency): void
    {
        $account = $this->accountRepository->getById($accountId);
        $account->addCurrency($currency);
        $this->accountRepository->save($account);
    }

    public function disableCurrency(string $accountId, CurrencyEnum $currency): void
    {
        $account = $this->accountRepository->getById($accountId);
        $this->accountService->disableCurrency($account, $currency);
        $this->accountRepository->save($account);
    }

    public function setBaseCurrency(string $accountId, CurrencyEnum $currency): void
    {
        $account = $this->accountRepository->getById($accountId);
        $account->setBaseCurrency($currency);
        $this->accountRepository->save($account);
    }

    public function getBaseCurrency(string $accountId): ?CurrencyEnum
    {
        $account = $this->accountRepository->getById($accountId);
        return $account->getBaseCurrency();
    }

    public function getSupportedCurrencies(string $accountId): array
    {
        $account = $this->accountRepository->getById($accountId);
        return $account->getSupportedCurrencies();
    }

    public function getBalance(string $accountId, ?CurrencyEnum $currency = null): Money
    {
        $account = $this->accountRepository->getById($accountId);
        return $this->accountService->getBalance($account, $currency);
    }

    public function deposit(string $accountId, Money $money): void
    {
        $account = $this->accountRepository->getById($accountId);
        $account->deposit($money);
        $this->accountRepository->save($account);
    }

    public function withdraw(string $accountId, Money $money): void
    {
        $account = $this->accountRepository->getById($accountId);
        $account->withdraw($money);
        $this->accountRepository->save($account);
    }
}