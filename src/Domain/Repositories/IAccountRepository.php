<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\Account;

interface IAccountRepository
{
    public function getById(string $accountId): Account;
    public function save(Account $account): void;
}