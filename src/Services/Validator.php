<?php

declare(strict_types=1);

namespace App\Services;

class Validator
{
    public function validateName(string $name): bool
    {
        return trim($name) !== '';
    }

    public function validateYear(int $year): bool
    {
        return $year >= 1 && $year <= 4;
    }
}