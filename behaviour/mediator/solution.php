<?php

declare(strict_types=1);


//Написать программу, используя паттерн Mediator
//
//Консьерж сервис
//Можно давать задания на:
//Вызов такси
//Вызов мастера на дом
//Доставку цветов
//и нотифицировать отправителя, не связывая их напрямую

// Нажмите 1 - для вызова такси, 2 - для домашнего мастера, 3 - доставка цветов

abstract class MediatorComponent
{
    private Mediator $mediator;

    public function setMediator(Mediator $mediator): self
    {
        $this->mediator = $mediator;

        return $this;
    }

    protected function call(string $action): self
    {
        $this->mediator->notify($this, $action);

        return $this;
    }
}

class Taxi extends MediatorComponent
{
    public function callTaxi(): self
    {
        $this->call('Call a taxi');

        return $this;
    }
}

class HomeMaster extends MediatorComponent
{
    public function fixTV(): self
    {
        $this->call('Fix TV');

        return $this;
    }

    public function fixPlumbing(): self
    {
        $this->call('Fix plumbing');

        return $this;
    }
}

class FlowerDelivery extends MediatorComponent
{
    public function deliveryFlowerToApartments(): self
    {
        $this->call('Delivery a flowers');

        return $this;
    }

}

interface Mediator
{
    public function notify(MediatorComponent $component, string $action): self;

    public function addComponent(MediatorComponent $component): self;
}

class Concierge implements Mediator
{
    /**
     * @var MediatorComponent[]
     */
    private array $components = [];

    public function notify(MediatorComponent $component, string $action): Mediator
    {
        echo $action . PHP_EOL;

        if ($component instanceof Taxi) {
            $homeMaster = $this->components[HomeMaster::class];
            $homeMaster->fixPlumbing();

            $flowerDelivery = $this->components[FlowerDelivery::class];
            $flowerDelivery->deliveryFlowerToApartments();
        }

        return $this;
    }

    public function addComponent(MediatorComponent $component): Mediator
    {
        $component->setMediator($this);
        $this->components[$component::class] = $component;

        return $this;
    }
}

$taxi = new Taxi();
$homeMaster = new HomeMaster();
$flowerDelivery = new FlowerDelivery();

$concierge = (new Concierge())
    ->addComponent($taxi)
    ->addComponent($homeMaster)
    ->addComponent($flowerDelivery);

$taxi->callTaxi();
