<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Services\DoughService;
use Livewire\Component;

class DoughCalculatorForm extends Component
{
    public int $pizzas = 2;
    public float $weightPerPizza = 250;
    public float $hydration = 60;
    public string $doughType = 'yeast';
    public float $yeast = 0.05;

    public function mount(DoughService $dough)
    {
        $this->pizzas = $dough->getPizzas();
        $this->weightPerPizza = $dough->getWeight();
        $this->hydration = $dough->getHydration() * 100;
        $this->doughType = $dough->getDoughType()->value;
        $this->yeast = $dough->getYeast() * 100;
    }

    public function render()
    {
        return view('livewire.dough-calculator-form');
    }
}
