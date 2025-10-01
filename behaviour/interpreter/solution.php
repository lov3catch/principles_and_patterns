<?php

declare(strict_types=1);

interface PizzaExpression
{
    public function interpret(PizzaContext $context): void;
}

class PizzaContext
{
    public Pizza $pizza;

    public function __construct()
    {
        $this->pizza = new Pizza();
    }

    public function addIngredient(string $ingredient): void
    {
        $this->pizza->addIngredient($ingredient);
    }

    public function removeIngredient(string $ingredient): void
    {
        $this->pizza->removeIngredient($ingredient);
    }

    public function view(): void
    {
        $this->pizza->view();
    }
}

class Invoker
{
    private array $do = [];
    private array $undo = [];

    public function addCommands(PizzaExpression ...$cmds): self
    {
        $this->do = array_merge($this->do, $cmds);
        return $this;
    }

    public function execute(PizzaContext $context): self
    {
        while ([] !== $this->do) {
            $cmd = array_pop($this->do);
            $cmd->interpret($context);
            $this->undo[] = $cmd;
        }

        return $this;
    }

    public function undo(PizzaContext $context): self
    {
        if ([] === $this->undo) {
            return $this;
        }

        $undo = array_pop($this->undo);
        $undo->interpret($context);
        $this->do[] = $undo;

        return $this;
    }
}

class Pizza
{
    public array $ingredients = [];

    public function addIngredient(string $ingredient): self
    {
        $this->ingredients[] = $ingredient;

        return $this;
    }

    public function removeIngredient(string $ingredient): self
    {
        $this->ingredients = array_diff($this->ingredients, [$ingredient]);

        return $this;
    }

    public function view(): self
    {
        echo 'I`m a pizza' . PHP_EOL;
        echo 'Ingredients:' . PHP_EOL;

        foreach ($this->ingredients as $ingredient) {
            echo '- ' . $ingredient . PHP_EOL;
        }

        return $this;
    }
}

class AddIngredientCommand implements PizzaExpression
{
    private string $ingredient;

    public function __construct(string $message)
    {
        $this->ingredient = $message;
    }

    public function interpret(PizzaContext $context): void
    {
        $context->addIngredient($this->ingredient);
    }
}

class RemoveIngredientCommand implements PizzaExpression
{
    private string $ingredient;

    public function __construct(string $message)
    {
        $this->ingredient = $message;
    }

    public function interpret(PizzaContext $context): void
    {
        $context->removeIngredient($this->ingredient);
    }
}


class IngredientInterpreter
{
    private string $input;

    public function __construct(string $input)
    {
        $this->input = $input;
    }

    public function interpret(): array
    {
        $commandType = explode(':', $this->input)[0];
        $ingredients = implode(',', array_slice(explode(':', $this->input), 1));

        if ('add' === $commandType) {
            return $this->add($ingredients);
        }

        if ('remove' === $commandType) {
            return $this->remove($ingredients);
        }

        throw new Exception('Unsupported type');
    }

    protected function add(string $ingredients): array
    {
        $fn = static function (string $ingredient) {
            return new AddIngredientCommand(ucfirst(trim($ingredient)));
        };

        $ingredients = explode(',', $ingredients);

        return array_map($fn, $ingredients);
    }

    protected function remove(string $ingredients): array
    {
        $fn = static function (string $ingredient) {
            return new RemoveIngredientCommand(ucfirst(trim($ingredient)));
        };

        $ingredients = explode(',', $ingredients);

        return array_map($fn, $ingredients);
    }
}

$context = new PizzaContext();
$invoker = new Invoker();
$interpreter = new IngredientInterpreter('add:beacon, cheese, fish');

$commands = $interpreter->interpret();
$invoker->addCommands(...$commands);
$invoker->execute($context);

$interpreter = new IngredientInterpreter('remove:fish');
$commands = $interpreter->interpret();
$invoker->addCommands(...$commands);
$invoker->execute($context);

$context->view();
