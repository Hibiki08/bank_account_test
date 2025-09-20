<?php

namespace App\Domain\ValueObjects;

enum CurrencyEnum: string
{
    case RUB = 'RUB';
    case USD = 'USD';
    case EUR = 'EUR';
}
