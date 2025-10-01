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

$pizza = new Pizza([new Cheese(), new Beacon(), new Pineapple(), new Mushrooms(), new Fish()]);
