<?php

declare(strict_types=1);

namespace App\Support;

final class Money
{
    private function __construct() {}

    // Static Method 1
    public static function format(float $amount): string
    {
        return "PHP " . number_format($amount, 2);
    }

    // Static Method 2
    public static function calculateDiscount(
        float $price,
        float $discount
    ): float {
        return $price - ($price * $discount / 100);
    }

    // Static Method 3
    public static function validateEmail(string $email): bool
    {
        return filter_var(
            $email,
            FILTER_VALIDATE_EMAIL
        ) !== false;
    }
}
