<?php

namespace App\Domain\ValueObjects;

final readonly class Money
{
    public function __construct(
        public CurrencyEnum $currency,
        public float $amount
    ) {}

    public function add(Money $money): self
    {
        return new self($this->currency, $this->amount + $money->amount);
    }

    public function subtract(Money $money): self
    {
        return new self($this->currency, $this->amount - $money->amount);
    }
}
