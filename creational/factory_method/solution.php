<?php

declare(strict_types=1);

interface BakeryInterface
{

}

interface BakeInterface
{
    public function make(): BakeryInterface;
}

class Pizza implements BakeryInterface
{
}

class Cake implements BakeryInterface
{
}

abstract class Bakery implements BakeryInterface
{
    public static function makeBake(string $bakery): BakeInterface
    {
        if ($bakery === "pizza") {
            return new PizzaBake();
        }

        if ($bakery === "cake") {
            return new CakeBake();
        }

        throw new Exception('Bake not found');
    }
}

class PizzaBake implements BakeInterface
{

    public function make(): BakeryInterface
    {
        return new Pizza();
    }
}

class CakeBake implements BakeInterface
{

    public function make(): BakeryInterface
    {
        return new Cake();
    }
}

function client(string $bakery): BakeryInterface
{
    $bake = Bakery::makeBake($bakery);

    return $bake->make();
}

$bakery = client('cake');
$bakery = client('pizza');
