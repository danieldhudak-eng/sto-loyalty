<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

class InsufficientBalanceException extends RuntimeException
{
    public function __construct(
        public readonly int $balance,
        public readonly int $required,
    ) {
        parent::__construct(
            __('checkout.insufficient_balance', ['balance' => number_format($balance)])
        );
    }
}
