<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\Money;

class Product
{
    public function __construct(
        private string $name,
        private float $price
    ) {}

    public function discountedPrice(float $discount): string
    {
        $newPrice = Money::calculateDiscount(
            $this->price,
            $discount
        );

        return $this->name . ": "
            . Money::format($newPrice);
    }
}