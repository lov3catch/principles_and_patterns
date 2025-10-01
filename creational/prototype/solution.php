<?php

declare(strict_types=1);

class Car
{
    private string $type;
    private string $number;
    private string $color;

    public function __construct(string $type)
    {
        $this->type = $type;

        # Imagine, this operation is huge! So we can`t unlimited instantiate this class
        sleep(30);
    }

    public function setColor(string $color): self
    {
        $this->color = $color;
        return $this;
    }

    public function setNumber(string $number): self
    {
        $this->number = $number;
        return $this;
    }

    public function __clone(): void
    {
        echo 'Create from prototype' . PHP_EOL;
    }
}

class CarPrototype
{
    private array $prototypes = [];

    public function __construct()
    {
        $this->prototypes[] = new Car('passenger');
        $this->prototypes[] = new Car('truck');
        $this->prototypes[] = new Car('minivan');
    }

    public function fromPrototype(string $type): Car
    {
        $prototype = $this->prototypes[$type];

        return clone $prototype;
    }
}

$prototypes = new CarPrototype();

$passenger = $prototypes->fromPrototype('truck')
    ->setColor('red')
    ->setNumber('DI34563IA');

$truck = $prototypes->fromPrototype('truck')
    ->setColor('blue')
    ->setNumber('DI3345ID');

$minivan = $prototypes->fromPrototype('minivan')
    ->setColor('green')
    ->setNumber('DI3445ID');
