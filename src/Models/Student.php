<?php

declare(strict_types=1);

namespace App\Models;

class Student
{
    private function __construct(
        private string $name,
        private int $year,
        private \DateTime $createdAt
    ) {}

    // Factory Method 1
    public static function fromArray(array $data): self
    {
        if (!isset($data['name'], $data['year'])) {
            throw new \InvalidArgumentException(
                "Incomplete student data."
            );
        }

        return new self(
            trim($data['name']),
            (int) $data['year'],
            new \DateTime()
        );
    }

    // Factory Method 2
    public static function freshman(string $name): self
    {
        return new self(
            $name,
            1,
            new \DateTime()
        );
    }

    public function describe(): string
    {
        return $this->name . " - Year " . $this->year;
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt->format('Y-m-d H:i:s');
    }
}