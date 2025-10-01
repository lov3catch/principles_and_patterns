<?php

declare(strict_types=1);

class Pizza
{
    public function __construct(array $ingredients)
    {
    }
}

class Cheese
{

}

class Beacon
{

}

class Pineapple
{

}

class Mushrooms
{

}

class Fish
{

}

class PizzaDirector
{
    private PizzaBuilderInterface $builder;

    public function __construct(PizzaBuilderInterface $builder)
    {
        $this->builder = $builder;
    }

    public function make()
    {
        $this->builder->addBeacon();
        $this->builder->addCheese();
        $this->builder->addFish();
        $this->builder->addMushrooms();
        $this->builder->addPineapple();

        return $this->builder->getProduct();
    }
}

interface PizzaBuilderInterface
{
    public function addCheese(): self;

    public function addBeacon(): self;

    public function addPineapple(): self;

    public function addMushrooms(): self;

    public function addFish(): self;

    public function getProduct();
}

class PizzaBuilder implements PizzaBuilderInterface
{
    private array $ingredients = [];
    public function addCheese(): self
    {
        $this->ingredients[] = new Cheese();

        return $this;
    }

    public function addBeacon(): self
    {
        $this->ingredients[] = new Beacon();

        return $this;
    }

    public function addPineapple(): self
    {
        $this->ingredients[] = new Pineapple();

        return $this;
    }

    public function addMushrooms(): self
    {
        $this->ingredients[] = new Mushrooms();

        return $this;
    }

    public function addFish(): self
    {
        $this->ingredients[] = new Fish();

        return $this;
    }

    public function getProduct()
    {
        return new Pizza($this->ingredients);
    }
}

$pizzaBuilder = new PizzaBuilder();
$pizzaDirector = new PizzaDirector($pizzaBuilder);

$pizza = $pizzaDirector->make();

# OR
$pizza = (new PizzaBuilder())
    ->addFish()
    ->addMushrooms()
    ->addPineapple()
    ->getProduct();
