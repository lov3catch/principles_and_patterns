<?php

declare(strict_types=1);


interface StateInterface
{
    public function transition(StateInterface $stateFrom, StateInterface $stateTo): self;

    public function isReadyToWork(): bool;
}


abstract class State implements StateInterface
{
    protected array $transitionSchema;

    public function __construct()
    {
        $this->transitionSchema = self::transitionSchema();
    }

    abstract public function isReadyToWork(): bool;

    public function transition(StateInterface $stateFrom, StateInterface $stateTo): StateInterface
    {
        if ($this->isAllowed($stateFrom, $stateTo)) {
            return $stateTo;
        }

        throw new Exception('Transition is not allowed');
    }

    protected function isAllowed(StateInterface $stateFrom, StateInterface $stateTo): bool
    {
        $allowedNextStates = $this->transitionSchema[$stateFrom::class] ?? [];

        return in_array($stateTo::class, $allowedNextStates);
    }

    private static function transitionSchema(): array
    {
        return [
            Cold::class  => [Ready::class],
            Ready::class => [Overheat::class],
        ];
    }
}

class Cold extends State
{
    public function isReadyToWork(): bool
    {
        return false;
    }
}

class Ready extends State
{
    public function isReadyToWork(): bool
    {
        return true;
    }
}

class Overheat extends State
{
    public function isReadyToWork(): bool
    {
        return false;
    }
}

class Bake
{
    protected StateInterface $state;

    public function __construct()
    {
        $this->state = new Cold();
    }

    public function setState(StateInterface $state): self
    {
        $this->state = $this->state->transition($this->state, $state);

        return $this;
    }

    public function bake(): void
    {
        if ($this->state->isReadyToWork()) {
            echo 'Working...' . PHP_EOL;
            return;
        }

        throw new Exception('Baking is not ready');
    }
}


# OK
$bake = new Bake();
$bake->setState(new Ready());
$bake->bake();

# Error: Baking is not ready
$bake->setState(new Overheat());
$bake->bake();

# Error: Transition is not allowed
$bake->setState(new Cold());
