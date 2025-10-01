<?php

declare(strict_types=1);

class Effects
{
    protected string $sound;
    protected string $color;

    private static array $instances = [];

    private function __construct(string $sound, string $color)
    {
        $this->sound = $sound;
        $this->color = $color;
    }

    public static function initialize(string $sound, string $color): static
    {
        $key = md5($sound.$color);

        if (in_array($key, array_keys(self::$instances))) {
            return self::$instances[$key];
        }

        self::$instances[$key] = new self($sound, $color);

        return self::initialize($sound, $color);
    }
}


abstract class Unit
{
    protected int $coordinateX;
    protected int $coordinateY;

    public function __construct(int $coordinateX, int $coordinateY, Effects $effects)
    {
    }

    public function move(int $coordinateX, int $coordinateY): static
    {
        $this->coordinateX = $coordinateX;
        $this->coordinateY = $coordinateY;

        return $this;
    }
}

class Tank extends Unit
{
}

class Soldier extends Unit
{
}

class Cavalry extends Unit
{
}

class Army
{
    /**
     * @var Unit[]
     */
    private array $units;

    public function __construct(Unit ...$unit)
    {
        $this->units = $unit;
    }

    public function move(int $x, int $y): self
    {
        foreach ($this->units as $unit) {
            $unit->move($x, $y);
        }

        return $this;
    }
}

$tankEffect = Effects::initialize('Bbbbrrrr...', 'green');
$soldierEffect = Effects::initialize('For the King...', 'white');
$cavalryEffect = Effects::initialize('Igogo...', 'brown');

$units = [
    new Tank(0, 0, $tankEffect),
    new Tank(0, 0, $tankEffect),
    new Cavalry(0, 0, $cavalryEffect),
    new Cavalry(0, 0, $cavalryEffect),
];

$armyA = new Army(...$units);

$units = [
    new Soldier(0, 0, $soldierEffect),
    new Soldier(0, 0, $soldierEffect),
    new Cavalry(0, 0, $cavalryEffect),
    new Cavalry(0, 0, $cavalryEffect),
];

$armyB = new Army(...$units);

$armyA->move(1, 1);
$armyA->move(2, 2);

$armyB->move(1, 1);
$armyB->move(1, 2);

# NOTES
# Синглтоном храним тяжелые данные
# Инстанциируем используя фабричный метод ???
# Перемещаем используя композит
