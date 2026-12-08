<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\Money;

class Invoice
{
    public function __construct(
        private float $total
    ) {}

    public function receipt(): string
    {
        return Money::format($this->total);
    }
}