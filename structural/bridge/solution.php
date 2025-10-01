<?php

declare(strict_types=1);

// Реализация
abstract class Kitchen
{
    public function cooking($dish)
    {
        echo 'Cooking ' . $dish::class . " as " . $this::class . "\n";
    }
}

// Реализация
class JapaneseKitchen extends Kitchen
{

}

// Реализация
class AmericanKitchen extends Kitchen
{

}

// Реализация
class UkrainianKitchen extends Kitchen
{

}

// Абстракция
abstract class Dish
{
    protected Kitchen $kitchen;

    public function __construct(Kitchen $kitchen)
    {
        $this->kitchen = $kitchen;
    }

    public function cooking()
    {
        $this->kitchen->cooking($this);
    }
}

// Абстракция
class Soup extends Dish
{

}

class Garnish extends Dish
{

}

class Dessert extends Dish
{

}


$soup = new Soup(new JapaneseKitchen());
$soup->cooking();

$soup = new Soup(new AmericanKitchen());
$soup->cooking();

$soup = new Garnish(new AmericanKitchen());
$soup->cooking();

$soup = new Dessert(new UkrainianKitchen());
$soup->cooking();

//Cooking Soup as JapaneseKitchen
//Cooking Soup as AmericanKitchen
//Cooking Garnish as AmericanKitchen
//Cooking Dessert as UkrainianKitchen


