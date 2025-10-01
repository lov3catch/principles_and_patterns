<?php

declare(strict_types=1);

interface WeatherEvent
{

}

class Rain implements WeatherEvent
{
    public string $name = self::class . ' is coming' . PHP_EOL;
}

class Storm implements WeatherEvent
{
    public string $name = self::class . ' is coming' . PHP_EOL;
}

class Tornado implements WeatherEvent
{
    public string $name = self::class . ' is coming' . PHP_EOL;
}


class WeatherPublisher
{
    /**
     * @var SubscriberInterface[]
     */
    private array $subscribers = [];

    public function addSubscriber(SubscriberInterface $subscriber): self
    {
        $this->subscribers[] = $subscriber;

        return $this;
    }

    public function notify(WeatherEvent $event): self
    {
        foreach ($this->subscribers as $subscriber) {
            $subscriber->on($event);
        }

        return $this;
    }
}

interface SubscriberInterface
{
    public function on(WeatherEvent $event): static;
}

abstract class Subscriber implements SubscriberInterface
{
    protected array $events = [];

    public function on(WeatherEvent $event): static
    {
        if (in_array($event::class, $this->events, true)) {
            echo 'Notification from ' . static::class . ' ' . $event->name;
        }

        return $this;
    }
}

class SchoolSubscriber extends Subscriber
{
    protected array $events = [Storm::class, Tornado::class];
}

class AirportSubscriber extends Subscriber
{
    protected array $events = [Storm::class, Tornado::class];
}

class RoadServiceSubscriber extends Subscriber
{
    protected array $events = [Rain::class, Storm::class, Tornado::class];
}

$weatherPublisher = new WeatherPublisher();
$weatherPublisher->addSubscriber(new SchoolSubscriber());
$weatherPublisher->addSubscriber(new AirportSubscriber());
$weatherPublisher->addSubscriber(new RoadServiceSubscriber());

$weatherPublisher->notify(new Rain());
$weatherPublisher->notify(new Storm());
$weatherPublisher->notify(new Tornado());

//Notification from RoadServiceSubscriber Rain is coming
//Notification from SchoolSubscriber Storm is coming
//Notification from AirportSubscriber Storm is coming
//Notification from RoadServiceSubscriber Storm is coming
//Notification from SchoolSubscriber Tornado is coming
//Notification from AirportSubscriber Tornado is coming
//Notification from RoadServiceSubscriber Tornado is coming

