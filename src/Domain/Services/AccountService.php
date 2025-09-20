<?php

namespace App\Domain\Services;

use App\Domain\Entities\Account;

class AccountService
{
    public function createAccount(string $ownerId): Account
    {
        return new Account(uniqid(), $ownerId);
    }
}