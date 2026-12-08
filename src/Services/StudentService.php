<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Student;

class StudentService
{
    private Validator $validator;

    public function __construct()
    {
        $this->validator = new Validator();
    }

    public function createStudent(
        string $name,
        int $year
    ): ?Student {

        if (
            !$this->validator->validateName($name) ||
            !$this->validator->validateYear($year)
        ) {
            return null;
        }

        return Student::fromArray([
            'name' => $name,
            'year' => $year
        ]);
    }
}