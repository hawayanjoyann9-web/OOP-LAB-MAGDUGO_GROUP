<?php

declare(strict_types=1);

namespace App\Support;

class Validator
{
    public function checkEmail(string $email): string
    {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Valid email address.";
        }

        return "Invalid email address.";
    }
}
