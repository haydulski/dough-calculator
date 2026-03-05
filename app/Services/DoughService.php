<?php

declare(strict_types=1);

namespace App\Services;

use App\Services\DTO\Ingredient;

enum DoughType: string
{
    case Yeast = 'yeast';
    case Sourdough = 'sourdough';
}

class DoughService
{
    // Constants
    private const DEFAULT_HYDRATION = 0.6;
    private const DEFAULT_WEIGHT = 250;
    private const DEFAULT_PIZZAS = 2;
    private const DEFAULT_DRY_YEAST = 0.0005;
    private const DEFAULT_SALT = 0.02;
    private const DEFAULT_SOURDOUGH = 0.05;
    private const FRESH_YEAST_MODIFIER = 3;
    private const BASIL_LEAVES_PER_POT_DEFAULT = 80;

    // Toppings scaling anchors (weight in grams → amount per pizza)
    private const MOZZ_ANCHOR = [[250.0, 80.0], [280.0, 100.0]];
    private const SAUCE_ANCHOR = [[250.0, 60.0], [280.0, 80.0]];
    private const OIL_ANCHOR = [[250.0, 6.0], [280.0, 8.0]];
    private const BASIL_ANCHOR = [[250.0, 16.0], [280.0, 20.0]];

    public function __construct(
        private float $hydration,
        private int $pizzas,
        private float $weight,
        private DoughType $doughType,
        private float $salt,
        private float $yeast,
        private float $sourdough,
    ) {}

    /**
     * Create DoughService from query parameters
     */
    public static function fromParams(array $params): self
    {
        $params = self::mapLegacyParams($params);

        $hydration = (float)($params['hydration'] ?? self::DEFAULT_HYDRATION);
        $pizzas = (int)($params['pizzas'] ?? self::DEFAULT_PIZZAS);
        $weight = (float)($params['weight_per_pizza'] ?? self::DEFAULT_WEIGHT);
        $doughType = $params['dough_type'] ?? 'yeast';
        $yeast = (float)($params['yeast'] ?? self::DEFAULT_DRY_YEAST);
        $sourdough = (float)($params['sourdough'] ?? self::DEFAULT_SOURDOUGH);
        $salt = (float)($params['salt'] ?? self::DEFAULT_SALT);

        // Normalize hydration
        if ($hydration > 1) {
            $hydration /= 100;
        }

        return new self(
            hydration: $hydration,
            pizzas: $pizzas,
            weight: $weight,
            doughType: DoughType::from($doughType),
            salt: $salt,
            yeast: $yeast,
            sourdough: $sourdough,
        );
    }

    /**
     * Map legacy parameter names to current format
     */
    private static function mapLegacyParams(array $params): array
    {
        $isYeast = isset($params['yeast']) ? 'yeast' : null;
        $isSourdough = isset($params['sourdough']) ? 'sourdough' : null;

        $legacy = [
            'dough_type' => $params['dough_type'] ?? $isYeast ?? $isSourdough,
            'pizzas' => $params['count'] ?? null,
            'hydration' => $params['water'] ?? null,
            'weight_per_pizza' => $params['weight'] ?? null,
            'sourdough' => $params['sourdoughPercent'] ?? null,
            'yeast' => $params['dryYeastPercent'] ?? null,
        ];

        // Filter out null values and merge with original params
        $legacy = array_filter($legacy, fn($v) => $v !== null);
        return array_merge($params, $legacy);
    }

    /**
     * Get list of ingredients for the dough
     * @return Ingredient[]
     */
    public function ingredients(): array
    {
        return $this->isYeast() ? $this->ingredientsYeast() : $this->ingredientsSourdough();
    }

    /**
     * @return Ingredient[]
     */
    private function ingredientsYeast(): array
    {
        return [
            $this->calculateFlour(),
            $this->calculateWater(),
            $this->calculateSalt(),
            $this->calculateYeast(),
            $this->calculateFreshYeast(),
        ];
    }

    /**
     * @return Ingredient[]
     */
    private function ingredientsSourdough(): array
    {
        return [
            $this->calculateFlour(),
            $this->calculateWater(),
            $this->calculateSourdough(),
            $this->calculateSalt(),
        ];
    }

    private function calculateFlour(): Ingredient
    {
        return new Ingredient(
            name: 'Flour',
            quantityGrams: $this->flourQuantity(),
            percentage: 1,
        );
    }

    /**
     * Calculate flour quantity using Baker's Math
     * WEIGHT = 1X + percent_water*x + percent_salt*x + percent_yeast*x
     */
    private function flourQuantity(): float
    {
        return ($this->weight / (1 + $this->percentagesExceptFlour())) * $this->pizzas;
    }

    private function percentagesExceptFlour(): float
    {
        if ($this->isYeast()) {
            return $this->hydration + $this->salt + $this->yeast;
        }

        return $this->hydration + $this->salt + $this->sourdough;
    }

    private function calculateWater(): Ingredient
    {
        return new Ingredient(
            name: 'Water',
            quantityGrams: $this->flourQuantity() * $this->hydration,
            percentage: $this->hydration,
        );
    }

    private function calculateSalt(): Ingredient
    {
        return new Ingredient(
            name: 'Salt',
            quantityGrams: $this->flourQuantity() * $this->salt,
            percentage: $this->salt,
        );
    }

    private function calculateYeast(): Ingredient
    {
        return new Ingredient(
            name: 'Dry yeast',
            quantityGrams: $this->flourQuantity() * $this->yeast,
            percentage: $this->yeast,
            precision: 2,
            description: 'This amount is good if your room temperature is around 22°C (70°F). If it is warmer use slightly less. If it is colder use more. The fermentation process should be slow to create a superb dough. By adjusting the amount of yeast or the ambient temperature you can adjust the speed.',
        );
    }

    private function calculateFreshYeast(): Ingredient
    {
        return new Ingredient(
            name: 'Or: Fresh yeast',
            quantityGrams: $this->flourQuantity() * $this->yeast * self::FRESH_YEAST_MODIFIER,
            percentage: $this->yeast * self::FRESH_YEAST_MODIFIER,
            precision: 2,
        );
    }

    private function calculateSourdough(): Ingredient
    {
        return new Ingredient(
            name: 'Sourdough starter',
            quantityGrams: $this->flourQuantity() * $this->sourdough,
            percentage: $this->sourdough,
            description: 'Ideally use a stiff sourdough starter at a hydration of 60%. This helps to boost yeast fermentation while reducing the bacterial fermentation at the same time. By doing so your dough will become fluffier and less sour. You can read more about the topic of stiff starters in my free book <a href="https://breadco.de/book">"The Sourdough Framework" - section 4.3.</a>',
        );
    }

    /**
     * Toppings per pizza (scaled linearly by weight)
     */
    public function mozzarellaPerPizza(): int
    {
        return (int) round($this->interpolate(
            self::MOZZ_ANCHOR[0][0],
            self::MOZZ_ANCHOR[0][1],
            self::MOZZ_ANCHOR[1][0],
            self::MOZZ_ANCHOR[1][1],
            $this->weight,
        ));
    }

    public function saucePerPizza(): int
    {
        return (int) round($this->interpolate(
            self::SAUCE_ANCHOR[0][0],
            self::SAUCE_ANCHOR[0][1],
            self::SAUCE_ANCHOR[1][0],
            self::SAUCE_ANCHOR[1][1],
            $this->weight,
        ));
    }

    public function oilPerPizza(): int
    {
        return (int) round($this->interpolate(
            self::OIL_ANCHOR[0][0],
            self::OIL_ANCHOR[0][1],
            self::OIL_ANCHOR[1][0],
            self::OIL_ANCHOR[1][1],
            $this->weight,
        ));
    }

    public function basilLeavesPerPizza(): int
    {
        return (int) round($this->interpolate(
            self::BASIL_ANCHOR[0][0],
            self::BASIL_ANCHOR[0][1],
            self::BASIL_ANCHOR[1][0],
            self::BASIL_ANCHOR[1][1],
            $this->weight,
        ));
    }

    /**
     * Toppings totals
     */
    public function mozzarellaTotal(): int
    {
        return $this->mozzarellaPerPizza() * $this->pizzas;
    }

    public function sauceTotal(): int
    {
        return $this->saucePerPizza() * $this->pizzas;
    }

    public function oilTotal(): int
    {
        return $this->oilPerPizza() * $this->pizzas;
    }

    public function basilLeavesTotal(): int
    {
        return $this->basilLeavesPerPizza() * $this->pizzas;
    }

    public function basilPotsEstimate(int $leavesPerPot = self::BASIL_LEAVES_PER_POT_DEFAULT): int
    {
        return (int) ceil($this->basilLeavesTotal() / $leavesPerPot);
    }

    /**
     * Text helpers
     */
    public function buildTitle(): string
    {
        if ($this->isYeast()) {
            return "Yeast Pizza Dough Recipe for {$this->quantityPluralisedSingularised()}";
        }

        return "Sourdough Pizza Dough Recipe for {$this->quantityPluralisedSingularised()}";
    }

    public function buildDescription(): string
    {
        if ($this->isYeast()) {
            return "This is a yeast based pizza dough recipe that yields a total of {$this->quantityPluralisedSingularised()}.";
        }

        return "This is a sourdough based pizza dough recipe that yields a total of {$this->quantityPluralisedSingularised()}.";
    }

    public function doughTypeHuman(): string
    {
        return $this->isYeast() ? 'Yeast' : 'Sourdough';
    }

    public function quantityPluralisedSingularised(): string
    {
        $plural = $this->pizzas === 1 ? 'pizza' : 'pizzas';
        return "{$this->pizzas} {$plural}";
    }

    public function quantityLabel(): string
    {
        return $this->quantityPluralisedSingularised();
    }

    public function totalDoughWeight(): float
    {
        return $this->flourQuantity() * (1 + $this->percentagesExceptFlour());
    }

    /**
     * Convert to query parameters for URL sharing
     */
    public function toQueryParams(): array
    {
        return [
            'pizzas' => $this->pizzas,
            'weight_per_pizza' => $this->weight,
            'hydration' => (int)($this->hydration * 100),
            'dough_type' => $this->doughType->value,
            'yeast' => $this->yeast,
            'sourdough' => $this->sourdough,
            'salt' => $this->salt,
        ];
    }

    public function videoUrl(): string
    {
        return 'https://www.youtube.com/embed/0nOaFJgEO8k';
    }

    /**
     * Linear interpolation between 2 anchor points (x1,y1) and (x2,y2)
     */
    private function interpolate(float $x1, float $y1, float $x2, float $y2, float $x): float
    {
        return $y1 + ($y2 - $y1) * ($x - $x1) / ($x2 - $x1);
    }

    private function isYeast(): bool
    {
        return $this->doughType === DoughType::Yeast;
    }

    // Getters for template access
    public function getHydration(): float
    {
        return $this->hydration;
    }

    public function getPizzas(): int
    {
        return $this->pizzas;
    }

    public function getWeight(): float
    {
        return $this->weight;
    }

    public function getDoughType(): DoughType
    {
        return $this->doughType;
    }

    public function getSalt(): float
    {
        return $this->salt;
    }

    public function getYeast(): float
    {
        return $this->yeast;
    }

    public function getSourdough(): float
    {
        return $this->sourdough;
    }
}
