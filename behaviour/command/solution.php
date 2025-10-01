<?php

declare(strict_types=1);


class Invoker
{
    /**
     * @var AddIngredientCommand[]
     */
    public array $do = [];

    /**
     * @var AddIngredientCommand[]
     */
    public array $undo = [];

    public function addCommands(AddIngredientCommand ...$cmds): self
    {
        $this->do = array_merge($this->do, $cmds);

        return $this;
    }

    public function execute(): self
    {
        while ([] !== $this->do) {
            $cmd = array_pop($this->do);
            $cmd->execute();
            $this->undo[] = $cmd;
        }

        return $this;
    }

    public function undo(): self
    {
        if ([] === $this->undo) {
            return $this;
        }

        $undo = array_pop($this->undo);
        $undo->cancel();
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
//        var_dump(array_diff($this->ingredients, [$ingredient]));die;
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

class AddIngredientCommand
{
    private string $ingredient;
    private Pizza $receiver;

    public function __construct(Pizza $receiver, string $message)
    {
        $this->receiver = $receiver;
        $this->ingredient = $message;
    }

    public function execute()
    {
        $this->receiver->addIngredient($this->ingredient);
    }

    public function cancel()
    {
        $this->receiver->removeIngredient($this->ingredient);
    }
}

$invoker = new Invoker();
$receiver = new Pizza();

$cmds = [
    new AddIngredientCommand($receiver, 'Beacon'),
    new AddIngredientCommand($receiver, 'Cheese'),
    new AddIngredientCommand($receiver, 'Fish'),
];

$invoker->addCommands(...$cmds);
$invoker->execute();

$invoker->undo();

//  I`m a pizza
//  Ingredients:
//      - Fish
//      - Cheese
$receiver->view();
