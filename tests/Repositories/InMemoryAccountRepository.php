<?php

namespace Tests\Repositories;

use App\Domain\Entities\Account;
use App\Domain\Repositories\IAccountRepository;

class InMemoryAccountRepository implements IAccountRepository
{
    private array $storage = [];

    public function getById(string $id): Account
    {
        if (!isset($this->storage[$id])) {
            throw new \RuntimeException("Account not found: $id");
        }
        return $this->storage[$id];
    }

    public function save(Account $account): void
    {
        $this->storage[$account->getId()] = $account;
    }
}
