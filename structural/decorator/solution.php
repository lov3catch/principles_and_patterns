<?php

declare(strict_types=1);

interface PizzaInterface
{
    public function prepare(): PizzaInterface;

    public function ingredients(): array;
}

class AbstractPizza implements PizzaInterface
{
    protected array $ingredients = [];

    public function prepare(): PizzaInterface
    {
        return $this;
    }

    public function ingredients(): array
    {
        return $this->ingredients;
    }
}

class Pizza extends AbstractPizza
{
    public function __construct()
    {
    }
}

abstract class PizzaIngredientsDecorator extends AbstractPizza
{
    protected PizzaInterface $pizza;
    protected array $ingredients = [];

    public function __construct(PizzaInterface $pizza)
    {
        $this->pizza = $pizza;
    }

    public function prepare(): PizzaInterface
    {
        $this->pizza->ingredients = array_merge($this->pizza->ingredients, $this->ingredients);

        return $this->pizza->prepare();
    }
}

class CheeseIngredientsDecorator extends PizzaIngredientsDecorator
{
    protected array $ingredients = ['cheese'];
}

class BeaconIngredientsDecorator extends PizzaIngredientsDecorator
{
    protected array $ingredients = ['beacon'];
}

class PineappleIngredientsDecorator extends PizzaIngredientsDecorator
{
    protected array $ingredients = ['pineapple'];
}

class MushroomsIngredientsDecorator extends PizzaIngredientsDecorator
{
    protected array $ingredients = ['mushrooms'];
}

$pizza = new MushroomsIngredientsDecorator(new BeaconIngredientsDecorator(new CheeseIngredientsDecorator(new CheeseIngredientsDecorator(new Pizza()))));
$pizza = $pizza->prepare();

assert($pizza->ingredients() === ['cheese', 'cheese', 'beacon', 'mushrooms']);
