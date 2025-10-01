<?php

declare(strict_types=1);

interface VisitorInterface
{
    public function visit(Pizza $visitee): self;
}

abstract class AbstractVisitor implements VisitorInterface
{
    protected string $ingredient;

    public function visit(Pizza $visitee): self
    {
        $visitee->addIngredients($this->ingredient);

        return $this;
    }
}

class CheeseVisitor extends AbstractVisitor
{
    protected string $ingredient = 'cheese';
}

class BeaconVisitor extends AbstractVisitor
{
    protected string $ingredient = 'beacon';
}

class Pizza
{
    public array $ingredients = [];

    public function addIngredients(string $ingredient): self
    {
        $this->ingredients[] = $ingredient;

        return $this;
    }

    public function accept(VisitorInterface $visitor): self
    {
        $visitor->visit($this);

        return $this;
    }

    public function show(): void
    {
        echo 'I`m a pizza' . PHP_EOL;
        echo 'Ingredients:' . PHP_EOL;

        foreach ($this->ingredients as $ingredient) {
            echo '- ' . $ingredient . PHP_EOL;
        }
    }
}

$pizza = new Pizza();
$pizza->accept(new CheeseVisitor());
$pizza->accept(new CheeseVisitor());

$pizza->show();

