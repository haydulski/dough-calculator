<?php

declare(strict_types=1);

namespace App\Services\DTO;

class Ingredient
{
    public function __construct(
        public readonly string $name,
        public readonly float $quantityGrams,
        public readonly float $percentage,
        public readonly int $precision = 0,
        public readonly ?string $description = null,
    ) {}

    public function formattedGrams(): string
    {
        return number_format($this->quantityGrams, $this->precision);
    }

    public function formattedPercentage(): string
    {
        return number_format($this->percentage * 100, 2) . '%';
    }
}
